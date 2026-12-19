#!/usr/bin/env bash
# Installs the plugin's PHP libraries and moves them under the TKJournal\Vendor
# namespace in plugin/vendor-prefixed (Strauss), so another plugin bundling
# the same libraries cannot clash. Run after changing plugin/composer.json.
#
#   bin/prefix-vendor.sh           install from plugin/composer.lock
#   bin/prefix-vendor.sh --update  update the libraries first (within composer.json)
#
# Composer and Strauss run inside the WP-CLI image used by bin/dev-site.sh, so
# nothing has to be installed on this machine. Both tools are cached in
# ~/.cache/tkjournal-tools; Composer is checked against its published SHA-256.

set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PLUGIN="$ROOT/plugin"
TOOLS="${HOME}/.cache/tkjournal-tools"
STRAUSS_VERSION="0.31.1"
IMAGE="wordpress:cli-php8.3"

mkdir -p "$TOOLS"
if [ ! -f "$TOOLS/composer.phar" ]; then
	curl -fsSL -o "$TOOLS/composer.phar" "https://getcomposer.org/download/latest-stable/composer.phar"
	curl -fsSL -o "$TOOLS/composer.sha" "https://getcomposer.org/download/latest-stable/composer.phar.sha256sum"
	( cd "$TOOLS" && echo "$(cut -d' ' -f1 composer.sha)  composer.phar" | sha256sum -c --quiet - )
fi
if [ ! -f "$TOOLS/strauss-$STRAUSS_VERSION.phar" ]; then
	curl -fsSL -o "$TOOLS/strauss-$STRAUSS_VERSION.phar" "https://github.com/BrianHenryIE/strauss/releases/download/${STRAUSS_VERSION}/strauss.phar"
fi

run() {
	docker run --rm --label moriyama.test=takumi-private-journal \
		--user "$(id -u):$(id -g)" -e HOME=/tmp -e COMPOSER_HOME=/tmp/composer \
		--cap-drop ALL --security-opt no-new-privileges --pids-limit 256 --memory 2g \
		-v "$PLUGIN":/app -v "$TOOLS":/tools:ro -w /app --entrypoint php "$IMAGE" "$@"
}

rm -rf "$PLUGIN/vendor" "$PLUGIN/vendor-prefixed"
if [ "${1:-}" = "--update" ]; then
	run /tools/composer.phar update --no-dev --no-interaction -W
	rm -rf "$PLUGIN/vendor"
fi
run /tools/composer.phar install --no-dev --no-interaction --quiet
# Strauss needs more than PHP's default 128 MB to scan the libraries.
run -d memory_limit=1536M "/tools/strauss-$STRAUSS_VERSION.phar"
run /tools/composer.phar audit --locked
echo "Prefixed libraries are in plugin/vendor-prefixed."
