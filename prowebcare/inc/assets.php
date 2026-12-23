<?php
/**
 * Front-end styles. The theme ships no JavaScript.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load the base stylesheet, always from the parent theme.
 */
function prowebcare_enqueue_assets() {
	wp_enqueue_style(
		'prowebcare-base',
		get_template_directory_uri() . '/assets/css/base.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'prowebcare_enqueue_assets' );
