<?php
/**
 * Takumi Private Journal theme: makes the Takumi Private Journal app the front page of the site.
 *
 * The app itself (screens, offline support, notifications) is part of the
 * Takumi Private Journal plugin. This theme declares "tkjournal-app", which tells the
 * plugin to serve the app at the root of the site instead of /journal/,
 * and shows any other pages in a plain reading layout.
 *
 * @package TakumiPrivateJournal
 */

defined( 'ABSPATH' ) || exit;

define( 'TKJOURNAL_THEME_VERSION', '0.1.0' );

add_action( 'after_setup_theme', 'tkjournal_theme_setup' );
add_action( 'wp_enqueue_scripts', 'tkjournal_theme_assets' );

function tkjournal_theme_setup() {
	load_theme_textdomain( 'takumi-private-journal-theme', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	// The Takumi Private Journal plugin then serves the app on the front page, and
	// keeps the login on for a year and lands there after logging in.
	add_theme_support( 'tkjournal-app' );
}

function tkjournal_theme_assets() {
	wp_enqueue_style( 'tkjournal-content', get_template_directory_uri() . '/assets/content.css', array(), TKJOURNAL_THEME_VERSION );
}
