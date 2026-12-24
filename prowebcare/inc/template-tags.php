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
 * Leave out the codes of a page builder the site no longer has, like [et_pb_section ...].
 *
 * After a move from Divi, WPBakery, Avada or Enfold the old text often stays in the database.
 * WordPress only removes codes it knows, so visitors would read the others as text. The
 * database is not changed, and codes that still work on this site are left alone.
 *
 * Only for content that starts with such a code, as every page made in those builders does.
 * An article that shows the codes as an example keeps them.
 *
 * @param string $text Post content.
 * @return string
 */
function prowebcare_strip_old_codes( $text ) {
	$text = (string) $text;

	if ( ! preg_match( '/^(?:\s|<p>)*\[((?:et_pb|vc|fusion|av)_\w+)/', $text, $first ) || shortcode_exists( $first[1] ) ) {
		return $text;
	}

	// The first three hold encoded code, not text.
	$clean = preg_replace( '/\[(vc_raw_html|vc_raw_js|fusion_code)\b[^\]]*\].*?\[\/\1\]/s', ' ', $text );
	$clean = preg_replace_callback(
		'/\[\/?((?:et_pb|vc|fusion|av)_\w+)[^\]]*\]/',
		function ( $found ) {
			return shortcode_exists( $found[1] ) ? $found[0] : ' ';
		},
		null === $clean ? $text : $clean
	);

	return null === $clean ? $text : $clean; // PHP gives null when a text is too much for it.
}
add_filter( 'the_content', 'prowebcare_strip_old_codes', 5 );

/**
 * The same for a post without its own excerpt: WordPress makes one from the raw content.
 *
 * @param string  $excerpt Excerpt written by hand, or empty.
 * @param WP_Post $post    Post.
 * @return string
 */
function prowebcare_clean_excerpt( $excerpt, $post = null ) {
	$post = get_post( $post );

	if ( '' !== trim( (string) $excerpt ) || ! $post || post_password_required( $post ) ) {
		return $excerpt;
	}

	$text = prowebcare_strip_old_codes( $post->post_content );
	if ( $text === $post->post_content ) {
		return $excerpt;
	}

	/** This filter is documented in wp-includes/formatting.php */
	$length = (int) apply_filters( 'excerpt_length', 55 );
	/** This filter is documented in wp-includes/formatting.php */
	$more = apply_filters( 'excerpt_more', ' [&hellip;]' );

	return wp_trim_words( strip_shortcodes( $text ), $length, $more );
}
add_filter( 'get_the_excerpt', 'prowebcare_clean_excerpt', 9, 2 );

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
