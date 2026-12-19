#!/usr/bin/env bash
#
# Throwaway WordPress site in Docker for developing and testing the plugin
# and the theme.
#
#   bin/dev-site.sh up        start MySQL + WordPress, install WordPress, deploy and activate
#                             the plugin and the theme
#   bin/dev-site.sh deploy    copy plugin/ and theme/ into the site again
#   bin/dev-site.sh phpunit   run the PHP unit tests (WordPress test library, separate database)
#   bin/dev-site.sh e2e [..]  run the browser tests (Playwright); extra arguments go to Playwright
#   bin/dev-site.sh check     Plugin Check and debug.log
#   bin/dev-site.sh wp ...    run a WP-CLI command against the site
#   bin/dev-site.sh status    show the containers, volumes and network this script created
#   bin/dev-site.sh down      remove the containers, volumes and network (images are kept)
#   bin/dev-site.sh clean     down, then also remove the local state directory
#
# The site listens on 127.0.0.1 only. Everything created is labelled so that
# "down" removes exactly what "up" made and nothing else.
#
set -euo pipefail

SLUG="takumi-private-journal"
THEME="takumi-private-journal-theme"
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
STATE="${XDG_STATE_HOME:-${HOME}/.local/state}/${SLUG}-dev-site"
PORT="${TKJOURNAL_DEV_PORT:-18083}"
URL="http://127.0.0.1:${PORT}"

LABEL="moriyama.test=${SLUG}"
NET="tkj-dev-net"
DB="tkj-dev-db"
WP="tkj-dev-wp"
DB_VOL="tkj-dev-db-data"
WP_VOL="tkj-dev-wp-html"

DB_IMAGE="mysql:8.0"
WP_IMAGE="wordpress:php8.3-apache"
CLI_IMAGE="wordpress:cli-php8.3"

DOCROOT="/var/www/html"
# Japanese translation of the plugin, kept outside the repository
# (translate.wordpress.org provides it once the plugin is listed).
PLUGIN_PO="${TKJOURNAL_PLUGIN_PO:-${ROOT}/../translations/${SLUG}-ja.po}"

log() { printf '==> %s\n' "$*"; }
die() { printf 'error: %s\n' "$*" >&2; exit 1; }

secret() {
	local file="${STATE}/$1"
	if [[ ! -s "${file}" ]]; then
		head -c 24 /dev/urandom | base64 | tr -dc 'A-Za-z0-9' | head -c 24 > "${file}"
		chmod 600 "${file}"
	fi
	cat "${file}"
}

db_env() {
	printf -- '-e\nWORDPRESS_DB_HOST=%s\n-e\nWORDPRESS_DB_NAME=wordpress\n-e\nWORDPRESS_DB_USER=wp\n-e\nWORDPRESS_DB_PASSWORD=%s\n' \
		"${DB}" "$(secret db-password)"
}

# WP-CLI shares the WordPress container's network namespace, so
# 127.0.0.1:${PORT} is Apache for it too. The tests folder is mounted
# read-only at the same path, so "wp eval-file <host path>" works.
wp_cli() {
	local -a env
	mapfile -t env < <(db_env)
	docker run --rm -i \
		--label "${LABEL}" \
		--network "container:${WP}" \
		--volumes-from "${WP}" \
		-v "${ROOT}/tests:${ROOT}/tests:ro" \
		--user 33:33 \
		--cap-drop ALL \
		--security-opt no-new-privileges \
		--pids-limit 256 \
		--memory 1g \
		-e HOME=/tmp \
		-e WORDPRESS_DEBUG=1 \
		-e WORDPRESS_CONFIG_EXTRA="define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false ); define( 'WP_ENVIRONMENT_TYPE', 'local' );" \
		"${env[@]}" \
		"${CLI_IMAGE}" wp "$@"
}

in_wp() { docker exec "${WP}" "$@"; }

# Copy a host directory into the container, owned by www-data.
push_dir() {
	local src="$1" dest="$2"
	in_wp rm -rf "${dest}"
	in_wp mkdir -p "${dest}"
	tar -C "${src}" -cf - . | docker exec -i "${WP}" tar -C "${dest}" -xf -
	in_wp chown -R www-data:www-data "${dest}"
}

deploy() {
	docker container inspect "${WP}" >/dev/null 2>&1 || die "the site is not running; run: bin/dev-site.sh up"
	local stage="${STATE}/stage"
	rm -rf "${stage}"
	mkdir -p "${stage}/${SLUG}" "${stage}/${THEME}"
	rsync -a --exclude 'vendor/' --exclude 'languages/*.po' --exclude 'languages/*.mo' \
		"${ROOT}/plugin/" "${stage}/${SLUG}/"
	rsync -a "${ROOT}/theme/" "${stage}/${THEME}/"
	push_dir "${stage}/${SLUG}" "${DOCROOT}/wp-content/plugins/${SLUG}"
	push_dir "${stage}/${THEME}" "${DOCROOT}/wp-content/themes/${THEME}"
	deploy_translation
	log "Deployed $(git -C "${ROOT}" rev-parse --short HEAD 2>/dev/null || echo 'working tree') (plus uncommitted changes)"
}

# The interface tests read the Japanese text, so the plugin's .po is
# compiled into the site's languages folder.
deploy_translation() {
	if [[ ! -f "${PLUGIN_PO}" ]]; then
		log "No Japanese translation at ${PLUGIN_PO}; skipped"
		return 0
	fi
	local dir="${DOCROOT}/wp-content/languages/plugins"
	in_wp mkdir -p "${dir}"
	docker cp "${PLUGIN_PO}" "${WP}:${dir}/${SLUG}-ja.po" >/dev/null
	in_wp chown -R www-data:www-data "${DOCROOT}/wp-content/languages"
	wp_cli i18n make-mo "${dir}/${SLUG}-ja.po" "${dir}" >/dev/null
	wp_cli i18n make-php "${dir}/${SLUG}-ja.po" "${dir}" >/dev/null
}

wait_for_db() {
	local i
	for i in $(seq 1 60); do
		if docker exec "${DB}" mysqladmin ping -h 127.0.0.1 -uwp -p"$(secret db-password)" --silent >/dev/null 2>&1; then
			return 0
		fi
		sleep 2
	done
	die "MySQL did not become ready; see: docker logs ${DB}"
}

cmd_up() {
	mkdir -p "${STATE}"
	chmod 700 "${STATE}"

	docker network inspect "${NET}" >/dev/null 2>&1 || docker network create --label "${LABEL}" "${NET}" >/dev/null
	docker volume inspect "${DB_VOL}" >/dev/null 2>&1 || docker volume create --label "${LABEL}" "${DB_VOL}" >/dev/null
	docker volume inspect "${WP_VOL}" >/dev/null 2>&1 || docker volume create --label "${LABEL}" "${WP_VOL}" >/dev/null

	if ! docker container inspect "${DB}" >/dev/null 2>&1; then
		log "Starting MySQL"
		docker run -d --name "${DB}" \
			--label "${LABEL}" \
			--network "${NET}" \
			-v "${DB_VOL}:/var/lib/mysql" \
			--cap-drop ALL \
			--cap-add CHOWN --cap-add SETUID --cap-add SETGID --cap-add DAC_OVERRIDE --cap-add FOWNER \
			--security-opt no-new-privileges \
			--pids-limit 512 \
			--memory 1g \
			-e MYSQL_ROOT_PASSWORD="$(secret db-root-password)" \
			-e MYSQL_DATABASE=wordpress \
			-e MYSQL_USER=wp \
			-e MYSQL_PASSWORD="$(secret db-password)" \
			"${DB_IMAGE}" >/dev/null
	fi
	wait_for_db

	if ! docker container inspect "${WP}" >/dev/null 2>&1; then
		log "Starting WordPress on ${URL}"
		local -a env
		mapfile -t env < <(db_env)
		docker run -d --name "${WP}" \
			--label "${LABEL}" \
			--network "${NET}" \
			-p "127.0.0.1:${PORT}:${PORT}" \
			-v "${WP_VOL}:${DOCROOT}" \
			--cap-drop ALL \
			--cap-add CHOWN --cap-add SETUID --cap-add SETGID --cap-add DAC_OVERRIDE --cap-add FOWNER \
			--cap-add NET_BIND_SERVICE --cap-add KILL \
			--security-opt no-new-privileges \
			--pids-limit 512 \
			--memory 1g \
			"${env[@]}" \
			-e WORDPRESS_DEBUG=1 \
			-e WORDPRESS_CONFIG_EXTRA="define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false ); define( 'WP_ENVIRONMENT_TYPE', 'local' );" \
			--entrypoint bash \
			"${WP_IMAGE}" -c "echo 'Listen ${PORT}' >> /etc/apache2/ports.conf && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:*>/' /etc/apache2/sites-enabled/000-default.conf && exec docker-entrypoint.sh apache2-foreground" >/dev/null
	fi

	local i
	for i in $(seq 1 60); do
		in_wp test -f "${DOCROOT}/wp-config.php" 2>/dev/null && break
		sleep 1
	done

	if ! wp_cli core is-installed >/dev/null 2>&1; then
		log "Installing WordPress"
		wp_cli core install \
			--url="${URL}" \
			--title="Journal dev" \
			--admin_user=admin \
			--admin_password="$(secret admin-password)" \
			--admin_email=admin@example.com \
			--skip-email >/dev/null
		wp_cli rewrite structure '/%postname%/' >/dev/null
		wp_cli option update timezone_string America/Toronto >/dev/null
		wp_cli plugin delete akismet hello >/dev/null 2>&1 || true
		# The tests use the Japanese interface; the core pack needs the internet.
		wp_cli language core install ja >/dev/null 2>&1 || log "Could not install the Japanese core language pack (offline?)"
	fi

	deploy
	wp_cli plugin activate "${SLUG}" >/dev/null
	wp_cli theme activate "${THEME}" >/dev/null
	wp_cli rewrite flush >/dev/null
	log "Ready: ${URL}/  (admin: ${URL}/wp-admin/, user admin, password in ${STATE}/admin-password)"
}

# --- tests ---------------------------------------------------------------------

# The WordPress test library for the site's WordPress version, in the state
# directory: a separate copy of core and the PHPUnit includes.
test_library() {
	local version="$1" base="${STATE}/wp-tests/${version}"
	if [[ ! -f "${base}/wordpress/wp-settings.php" ]]; then
		log "Downloading WordPress ${version} for the unit tests"
		mkdir -p "${base}/wordpress"
		curl -fsSL "https://wordpress.org/wordpress-${version}.tar.gz" | tar -xz -C "${base}/wordpress" --strip-components=1
	fi
	if [[ ! -f "${base}/tests-lib/includes/functions.php" ]]; then
		log "Exporting the test library for ${version}"
		svn export --quiet --force "https://develop.svn.wordpress.org/tags/${version}/tests/phpunit/includes/" "${base}/tests-lib/includes"
		svn export --quiet --force "https://develop.svn.wordpress.org/tags/${version}/tests/phpunit/data/" "${base}/tests-lib/data"
	fi
	umask 077
	cat > "${base}/tests-lib/wp-tests-config.php" <<PHP
<?php
define( 'ABSPATH', '/wp-tests/wordpress/' );
define( 'WP_DEFAULT_THEME', 'default' );
define( 'WP_TESTS_MULTISITE', false );
define( 'WP_DEBUG', true );
define( 'DB_NAME', 'wp_tests' );
define( 'DB_USER', 'wptests' );
define( 'DB_PASSWORD', '$(secret db-test-password)' );
define( 'DB_HOST', '${DB}' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
\$table_prefix = 'wptests_';
define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Blog' );
define( 'WP_PHP_BINARY', 'php' );
define( 'WPLANG', '' );
PHP
	umask 022
	chmod -R a+rX "${base}"
}

cmd_phpunit() {
	docker container inspect "${DB}" >/dev/null 2>&1 || die "the site is not running; run: bin/dev-site.sh up"
	[[ -x "${ROOT}/vendor/bin/phpunit" ]] || die "vendor/bin/phpunit is missing (composer install in the repository root)"
	local version
	version="$(wp_cli core version)"
	test_library "${version}"
	# A separate database and user: the suite drops every table in it.
	docker exec -i "${DB}" mysql -uroot -p"$(secret db-root-password)" 2>/dev/null <<SQL
CREATE DATABASE IF NOT EXISTS wp_tests;
CREATE USER IF NOT EXISTS 'wptests'@'%' IDENTIFIED BY '$(secret db-test-password)';
GRANT ALL ON wp_tests.* TO 'wptests'@'%';
SQL
	# The WordPress image, not the CLI one: the CLI image's Imagick cannot
	# decode JPEG, which the photo tests need.
	log "PHPUnit against WordPress ${version}"
	docker run --rm \
		--label "${LABEL}" \
		--network "${NET}" \
		-v "${ROOT}:/repo:ro" \
		-v "${STATE}/wp-tests/${version}:/wp-tests" \
		--user "$(id -u):$(id -g)" \
		--cap-drop ALL \
		--security-opt no-new-privileges \
		--pids-limit 256 \
		--memory 1g \
		-e HOME=/tmp \
		-e WP_TESTS_DIR=/wp-tests/tests-lib \
		-w /repo \
		--entrypoint php \
		"${WP_IMAGE}" vendor/bin/phpunit --do-not-cache-result "$@"
}

cmd_e2e() {
	docker container inspect "${WP}" >/dev/null 2>&1 || die "the site is not running; run: bin/dev-site.sh up"
	( cd "${ROOT}" && TKJOURNAL_BASE_URL="${URL}" TKJOURNAL_WP="${ROOT}/bin/dev-site.sh" npx playwright test "$@" )
}

cmd_check() {
	if ! wp_cli plugin is-installed plugin-check >/dev/null 2>&1; then
		wp_cli plugin install plugin-check >/dev/null
	fi
	wp_cli plugin activate plugin-check >/dev/null 2>&1 || true
	log "Plugin Check"
	wp_cli plugin check "${SLUG}" --format=table || true
	log "debug.log"
	if in_wp test -s "${DOCROOT}/wp-content/debug.log"; then
		in_wp tail -n 50 "${DOCROOT}/wp-content/debug.log"
	else
		echo "empty"
	fi
}

cmd_status() {
	docker ps -a --filter "label=${LABEL}" --format '{{.Names}}\t{{.Status}}'
	docker volume ls --filter "label=${LABEL}" --format '{{.Name}}'
	docker network ls --filter "label=${LABEL}" --format '{{.Name}}'
}

cmd_down() {
	local ids
	ids="$(docker ps -aq --filter "label=${LABEL}")"
	[[ -n "${ids}" ]] && docker rm -f ${ids} >/dev/null
	ids="$(docker volume ls -q --filter "label=${LABEL}")"
	[[ -n "${ids}" ]] && docker volume rm ${ids} >/dev/null
	ids="$(docker network ls -q --filter "label=${LABEL}")"
	[[ -n "${ids}" ]] && docker network rm ${ids} >/dev/null
	log "Removed the containers, volumes and network labelled ${LABEL}"
}

cmd_clean() {
	cmd_down
	rm -rf "${STATE}"
	log "Removed ${STATE}"
}

case "${1:-}" in
	up) cmd_up ;;
	deploy) deploy ;;
	phpunit) shift; cmd_phpunit "$@" ;;
	e2e) shift; cmd_e2e "$@" ;;
	check) cmd_check ;;
	wp) shift; wp_cli "$@" ;;
	status) cmd_status ;;
	down) cmd_down ;;
	clean) cmd_clean ;;
	*) sed -n '3,16p' "$0" | sed 's/^# \{0,1\}//'; exit 1 ;;
esac
