<?php
/**
 * PHPUnit bootstrap. Run the suite with bin/dev-site.sh phpunit.
 *
 * @package TakumiPrivateJournal
 */

$tkjournal_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $tkjournal_tests_dir || ! file_exists( $tkjournal_tests_dir . '/includes/functions.php' ) ) {
	fwrite( STDERR, "The WordPress test library was not found. Run the tests with: bin/dev-site.sh phpunit\n" );
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', dirname( __DIR__, 2 ) . '/vendor/yoast/phpunit-polyfills' );

require_once $tkjournal_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () {
		update_option( 'timezone_string', 'America/Toronto' );
		require dirname( __DIR__, 2 ) . '/plugin/takumi-private-journal.php';
	}
);

require $tkjournal_tests_dir . '/includes/bootstrap.php';
