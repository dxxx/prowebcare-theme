<?php
/**
 * The two questions the templates ask a page builder.
 *
 * 1. Do you draw this area of the page?   filter: prowebcare_render_location
 * 2. Did you build this post's content?   filter: prowebcare_is_builder_content
 *
 * An adapter in inc/builders/ answers them. No adapter means plain WordPress output.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Draw one area of the page: a builder template if there is one, our own part if not.
 *
 * @param string $location Area name: header, footer, single or archive.
 * @param string $part     File in template-parts/ to use when no builder draws the area.
 */
function prowebcare_location( $location, $part ) {
	/**
	 * Let a builder print the area and return true.
	 *
	 * @param bool   $rendered Whether the area has already been printed.
	 * @param string $location Area name.
	 */
	if ( ! apply_filters( 'prowebcare_render_location', false, $location ) ) {
		get_template_part( 'template-parts/' . $part );
	}
}

/**
 * Whether a builder made this post's content.
 *
 * Such content brings its own H1 and its own width, so the theme adds neither.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function prowebcare_is_builder_content( $post_id ) {
	/**
	 * Let a builder claim a post.
	 *
	 * @param bool $is_builder Whether a builder made the content.
	 * @param int  $post_id    Post ID.
	 */
	return (bool) apply_filters( 'prowebcare_is_builder_content', false, $post_id );
}

/**
 * Heading for list pages: blog, archives and search.
 *
 * @return string Safe HTML.
 */
function prowebcare_list_title() {
	if ( is_search() ) {
		/* translators: %s: what the visitor searched for. */
		return sprintf( esc_html__( 'Search results for "%s"', 'prowebcare' ), get_search_query() );
	}

	if ( is_home() ) {
		return is_front_page() ? esc_html( get_bloginfo( 'name' ) ) : wp_kses_post( single_post_title( '', false ) );
	}

	return wp_kses_post( get_the_archive_title() );
}
