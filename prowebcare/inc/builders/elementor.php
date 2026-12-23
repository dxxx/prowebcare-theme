<?php
/**
 * Elementor adapter. Loaded only while Elementor is active.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Offer header, footer, single and archive to the Theme Builder (Elementor Pro).
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Locations manager.
 */
function prowebcare_elementor_register_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'prowebcare_elementor_register_locations' );

/**
 * Print the Theme Builder template for an area, if one applies.
 *
 * @param bool   $rendered Whether the area has already been printed.
 * @param string $location Area name.
 * @return bool
 */
function prowebcare_elementor_render_location( $rendered, $location ) {
	if ( $rendered || ! function_exists( 'elementor_theme_do_location' ) ) {
		return $rendered;
	}

	return elementor_theme_do_location( $location );
}
add_filter( 'prowebcare_render_location', 'prowebcare_elementor_render_location', 10, 2 );

/**
 * Claim posts that were built with Elementor.
 *
 * @param bool $is_builder Whether a builder made the content.
 * @param int  $post_id    Post ID.
 * @return bool
 */
function prowebcare_elementor_is_builder_content( $is_builder, $post_id ) {
	if ( $is_builder ) {
		return true;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );

	return $document && $document->is_built_with_elementor();
}
add_filter( 'prowebcare_is_builder_content', 'prowebcare_elementor_is_builder_content', 10, 2 );
