<?php
/**
 * Prints a logged-in cookie for the e2e test user as JSON.
 * Run with: wp eval-file tests/e2e/login-cookie.php
 *
 * The user "tkjournal-e2e" is created on first use and marked, so teardown only
 * ever deletes a user this script made.
 *
 * @package TakumiPrivateJournal
 */

defined( 'ABSPATH' ) || exit;

$tkjournal_user = get_user_by( 'login', 'tkjournal-e2e' );
if ( ! $tkjournal_user ) {
	$tkjournal_id = wp_insert_user(
		array(
			'user_login' => 'tkjournal-e2e',
			'user_pass'  => wp_generate_password( 64, true, true ),
			'user_email' => 'tkjournal-e2e@example.invalid',
			'role'       => 'subscriber',
		)
	);
	update_user_meta( $tkjournal_id, '_tkjournal_e2e', 1 );
	// The tests read the Japanese interface.
	update_user_meta( $tkjournal_id, 'locale', 'ja' );
	$tkjournal_user = get_user_by( 'id', $tkjournal_id );
} elseif ( ! get_user_meta( $tkjournal_user->ID, '_tkjournal_e2e', true ) ) {
	fwrite( STDERR, "tkjournal-e2e exists but was not created by the tests.\n" );
	exit( 1 );
}

$tkjournal_expiration = time() + DAY_IN_SECONDS;
$tkjournal_token      = WP_Session_Tokens::get_instance( $tkjournal_user->ID )->create( $tkjournal_expiration );

echo wp_json_encode(
	array(
		'user_id' => $tkjournal_user->ID,
		'name'    => LOGGED_IN_COOKIE,
		'value'   => wp_generate_auth_cookie( $tkjournal_user->ID, $tkjournal_expiration, 'logged_in', $tkjournal_token ),
	)
);
