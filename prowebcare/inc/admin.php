<?php
/**
 * Dashboard only.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Show screenshot.svg on the Themes screen, for this theme and its child themes.
 *
 * WordPress only looks for bitmap screenshots, so screenshot.png stays as the still
 * version for every place this filter does not reach.
 *
 * @param array $themes Theme data for the Themes screen, keyed by folder name.
 * @return array
 */
function prowebcare_svg_screenshots( $themes ) {
	foreach ( $themes as $slug => $data ) {
		$theme = wp_get_theme( $slug );

		if ( 'prowebcare' === $theme->get_template() && file_exists( $theme->get_stylesheet_directory() . '/screenshot.svg' ) ) {
			$themes[ $slug ]['screenshot'] = array( $theme->get_stylesheet_directory_uri() . '/screenshot.svg' );
		}
	}

	return $themes;
}
add_filter( 'wp_prepare_themes_for_js', 'prowebcare_svg_screenshots' );
