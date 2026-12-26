English | [日本語](README.ja.md)

# Takumi Private Journal

A WordPress plugin that adds an app for one thing only: writing a private journal. Open it and today's page is ready to type. An optional theme makes the app the front page of the site.

Published on WordPress.org: <https://wordpress.org/plugins/takumi-private-journal/>

Found a bug or have an idea? Open an issue on [GitHub Issues](https://github.com/moriyama-dev/takumi-private-journal/issues), or use "Report a problem" and "Request a feature" on the app's settings screen.

- **Plugin `takumi-private-journal`**: works on its own. With any theme, the journal app opens at `/journal/`. It holds the data, the REST API (`tkjournal/v1`), the app screens (PWA), photos, search, notifications, and export and import.
- **Theme `takumi-private-journal-theme`** (optional): makes the app the site's front page and puts its screens at the top level, such as `/calendar/`.

![Today's page](theme/screenshot.png)

## Features

- One page per day. The day starts at 4:00, so writing after midnight still belongs to the day you lived (configurable).
- Ready to type the moment it opens. There is no save button: text is saved 1.5 seconds after you stop typing, and never in the middle of an IME composition.
- Text written offline is kept on the device (IndexedDB) and sent when the connection is back.
- If another device changed the same day, nothing is overwritten: you choose this device's text, the other one, or both.
- Mood (five steps), tags, the day's weather (Open-Meteo) and photos.
- Calendar (dot colour shows mood, size shows length), a yearly heatmap, a timeline, full-text search and "on this day".
- A daily reminder notification (Web Push), only on days you have not written yet.
- Export everything as a ZIP (JSON, Markdown per day, photos) and import it again.
- Translatable interface (English is the base). The app follows each user's language setting.

## Privacy

- Entries are always stored as private posts. Other users never see them.
- Photos live in a folder the web server does not serve. They are returned only after checking the login and the owner. Every photo is re-encoded, which removes location (GPS) data.
- To require a login for the whole site, use a separate plugin such as [Takumi Private Gate](https://github.com/moriyama-dev/takumi-private-gate).
- Entries are not encrypted.

## Requirements

- WordPress 6.6 or later, PHP 8.2 or later
- HTTPS (needed for the service worker, notifications and location)
- PHP extensions: `openssl`, `gmp` or `bcmath` (notifications), `zip` (export and import), `imagick` (HEIC photos; JPEG, PNG and WebP work without it)
- A server cron job that runs `wp takumi-journal send-reminders` every five minutes (reminders)

## Installation

This is a WordPress plugin, so it installs the same way on every operating system (macOS, Ubuntu, Windows).

- **From WordPress.org (easiest, with automatic updates)**: in the admin screen, go to Plugins → Add New Plugin, search for `Takumi Private Journal`, install and activate it. Updates arrive through WordPress's normal updates, including automatic updates.
- **From this repository** (to try changes that are not released yet): run `bin/build.sh` in this repository and upload `dist-zip/takumi-private-journal-<version>.zip` from Plugins → Add New Plugin → Upload Plugin. Installed this way, it does not update automatically.
- The optional theme is `dist-zip/takumi-private-journal-theme-<version>.zip`, uploaded from Appearance → Themes → Add New Theme → Upload Theme. The theme is not on WordPress.org.

After activating, open `https://<your site>/journal/` to see today's page.

## Repository layout

```
plugin/          the plugin, takumi-private-journal
  app/src/       app source (TypeScript + Preact + Vite)
  assets/app/    the built app
  vendor-prefixed/  web-push and its dependencies, moved under the TKJournal\Vendor namespace
theme/           the theme, takumi-private-journal-theme (a thin theme that makes the app the front page)
tests/php/       PHPUnit
tests/e2e/       Playwright
bin/             development scripts
docs/            progress notes and deployment steps
```

## Development

You need Docker, Node.js, Composer (for PHPUnit; the `composer` Docker image also works) and Subversion (to fetch the WordPress test library).

```bash
npm install
composer install                 # repository root: PHPUnit
bin/prefix-vendor.sh             # install the plugin's web-push and prefix its namespace (only after changing composer.json)

npm run build                    # plugin/app/src → plugin/assets/app
npm run dev                      # rebuild on change
```

The development site runs in Docker (MySQL 8.0 and WordPress, listening on `127.0.0.1:18083` only).

```bash
bin/dev-site.sh up               # start the site, install and activate the plugin and the theme
bin/dev-site.sh deploy           # copy your changes in again (always before testing)
bin/dev-site.sh wp <command>     # WP-CLI
bin/dev-site.sh down             # remove the containers and volumes
```

### Tests

```bash
bin/dev-site.sh phpunit          # PHPUnit (uses a separate test database)
npx playwright install chromium
bin/dev-site.sh e2e              # end-to-end tests (desktop and phone sizes)
bin/dev-site.sh check            # Plugin Check and debug.log
```

The end-to-end tests run against the development site with the theme `takumi-private-journal-theme` active, as a dedicated user `tkjournal-e2e` that is deleted afterwards together with everything it wrote. Chromium is told to treat the http development site as secure, so the service worker can be tested.

### WP-CLI

```bash
wp takumi-journal seed --days=3000         # write test entries for the user tkjournal-seed
wp takumi-journal seed --clean             # delete that user and its entries
wp takumi-journal export --user=<login>   # ZIP in wp-content/uploads/takumi-private-journal/exports/; copy it off, then delete it
wp takumi-journal import journal.zip --user=<login>
wp takumi-journal send-reminders           # notify users who have not written by their reminder time
```

### Distribution ZIPs

```bash
bin/build.sh                     # build the plugin and theme ZIPs into dist-zip/
```

## License

GPLv2 or later. For the licences of the bundled libraries, see `plugin/vendor-prefixed` and `theme/readme.txt`.
