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
 * Whether a page needs the wide width, like a cart or an account page.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function prowebcare_is_wide_content( $post_id ) {
	/**
	 * Give a page the wide width.
	 *
	 * @param bool $is_wide Whether the page is wide.
	 * @param int  $post_id Post ID.
	 */
	return (bool) apply_filters( 'prowebcare_is_wide_content', false, $post_id );
}

/**
 * Who wrote a post, when, and in which category. The update date shows only if it is a later day.
 */
function prowebcare_post_meta() {
	$items = array(
		/* translators: %s: author name. */
		sprintf( esc_html__( 'By %s', 'prowebcare' ), esc_html( get_the_author() ) ),
		sprintf( '<time datetime="%s">%s</time>', esc_attr( get_the_date( 'c' ) ), esc_html( get_the_date() ) ),
	);

	if ( get_the_modified_date( 'Ymd' ) > get_the_date( 'Ymd' ) ) {
		$items[] = sprintf(
			/* translators: %s: date. */
			esc_html__( 'Updated %s', 'prowebcare' ),
			sprintf( '<time datetime="%s">%s</time>', esc_attr( get_the_modified_date( 'c' ) ), esc_html( get_the_modified_date() ) )
		);
	}

	$items[] = get_the_category_list( ', ' );

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above; wp_kses_post() would drop <time> before WordPress 7.
	echo '<p class="entry-meta">' . implode( ' &middot; ', array_filter( $items ) ) . '</p>';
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
