<?php
/**
 * Code for this site only. Names, colours, fonts and switches are in site.php.
 *
 * What must survive a change of theme (business data, custom post types, shortcodes)
 * belongs in a small plugin for the site, not here.
 *
 * @package ProWebCareChild
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load this child theme's stylesheet after the parent's. The file time makes every edit visible at once.
 */
function prowebcare_child_enqueue_assets() {
	wp_enqueue_style(
		'prowebcare-child',
		get_stylesheet_uri(),
		array( 'prowebcare-base' ),
		(string) filemtime( get_stylesheet_directory() . '/style.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'prowebcare_child_enqueue_assets', 20 );
