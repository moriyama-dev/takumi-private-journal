<?php
/**
 * Shown for anything that is neither the app (served by the Takumi Private Journal
 * plugin) nor a single post or page.
 *
 * @package TakumiPrivateJournal
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'tkjournal-content' ); ?>>
<?php wp_body_open(); ?>
<main class="tkjournal-page">
	<?php if ( ! class_exists( 'TKJournal_App' ) ) : ?>
		<p><?php esc_html_e( 'Please activate the Takumi Private Journal plugin.', 'takumi-private-journal-theme' ); ?></p>
	<?php else : ?>
		<h1><?php esc_html_e( 'Page not found', 'takumi-private-journal-theme' ); ?></h1>
		<p><a href="<?php echo esc_url( TKJournal_App::url() ); ?>"><?php esc_html_e( 'Back to the journal', 'takumi-private-journal-theme' ); ?></a></p>
	<?php endif; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
