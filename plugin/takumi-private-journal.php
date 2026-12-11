<?php
/**
 * Plugin Name:       Takumi Private Journal
 * Plugin URI:        https://github.com/moriyama-dev/takumi-private-journal
 * Description:       A private daily journal: open the app at /journal/ and start writing. One page per day, autosave, offline writing, photos, search and a daily reminder.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Yoshiro Moriyama (Takumi Web Services)
 * Author URI:        https://takumi.ca
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       takumi-private-journal
 * Domain Path:       /languages
 *
 * @package TakumiPrivateJournal
 */

defined( 'ABSPATH' ) || exit;

define( 'TKJOURNAL_VERSION', '0.1.0' );
define( 'TKJOURNAL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TKJOURNAL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TKJOURNAL_PLUGIN_FILE', __FILE__ );

require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-settings.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-day.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-entry-type.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-entries.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-stats.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-photos.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-query.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-search.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-weather.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-push.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-export.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-rest.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-strings.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-app.php';
require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-login.php';

TKJournal_Entry_Type::init();
TKJournal_Entries::init();
TKJournal_Photos::init();
TKJournal_Push::init();
TKJournal_Rest::init();
TKJournal_App::init();
TKJournal_Login::init();

register_activation_hook( __FILE__, 'tkjournal_activate' );
register_deactivation_hook( __FILE__, 'tkjournal_deactivate' );

function tkjournal_activate() {
	TKJournal_Push::activate();
	// The app's URLs are added on the next request.
	TKJournal_App::flush_rewrites();
}

function tkjournal_deactivate() {
	TKJournal_Push::deactivate();
	TKJournal_App::flush_rewrites();
	flush_rewrite_rules( false );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once TKJOURNAL_PLUGIN_DIR . 'includes/class-tkjournal-cli.php';
	WP_CLI::add_command( 'takumi-journal', 'TKJournal_CLI' );
}

/**
 * Whether the Takumi Private Journal plugin is loaded. The Takumi Private Journal theme checks this.
 *
 * @return bool
 */
function tkjournal_is_active() {
	return true;
}
