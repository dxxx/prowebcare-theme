<?php
/**
 * The login screen in the site's own look. Feature: login.
 *
 * WordPress's own login stylesheet stays loaded, ours only changes the look.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hook the login screen, if the feature is on.
 */
function prowebcare_login_setup() {
	if ( ! prowebcare_feature( 'login' ) ) {
		return;
	}

	add_action( 'login_enqueue_scripts', 'prowebcare_login_styles' );
	add_action( 'login_head', 'wp_print_font_faces', 20 );
	add_filter( 'login_headerurl', 'home_url', 10, 0 );
	add_filter( 'login_headertext', 'prowebcare_login_name' );
	add_filter( 'login_display_language_dropdown', '__return_false' );
}
add_action( 'login_init', 'prowebcare_login_setup' );

/**
 * Load the login styles with the site's colours and texts.
 */
function prowebcare_login_styles() {
	$site = prowebcare_site();

	wp_enqueue_style( 'prowebcare-login', get_theme_file_uri( 'assets/css/login.css' ), array( 'login' ), prowebcare_version() );

	$css = prowebcare_site_css();
	if ( $site['name_accent'] ) {
		$css .= '#login > h1 a::after{content:' . prowebcare_css_string( ' ' . $site['name_accent'] ) . '}';
	}
	if ( $site['tagline'] ) {
		$css .= '#login > h1::after{content:' . prowebcare_css_string( $site['tagline'] ) . '}';
	}

	wp_add_inline_style( 'prowebcare-login', $css );
}

/**
 * The site name, in place of "Powered by WordPress".
 *
 * @return string
 */
function prowebcare_login_name() {
	return esc_html( prowebcare_site()['name'] );
}

/**
 * Text as a CSS string. Characters that could end the string or the style tag become CSS escapes.
 *
 * @param string $text Text.
 * @return string
 */
function prowebcare_css_string( $text ) {
	$safe = preg_replace_callback(
		'/[\x00-\x1f"\\\\<>]/',
		static function ( $found ) {
			return sprintf( '\\%06x', ord( $found[0] ) );
		},
		$text
	);

	return '"' . $safe . '"';
}
