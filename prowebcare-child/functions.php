<?php
/**
 * Code for this site only.
 *
 * @package ProWebCareChild
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load this child theme's stylesheet after the parent's.
 */
function prowebcare_child_enqueue_assets() {
	wp_enqueue_style(
		'prowebcare-child',
		get_stylesheet_uri(),
		array( 'prowebcare-base' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'prowebcare_child_enqueue_assets', 20 );
