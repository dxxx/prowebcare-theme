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

/**
 * Start collecting what Elementor draws in the main area.
 *
 * These areas can be nested, so only the outermost one counts.
 */
function prowebcare_elementor_main_open() {
	if ( 1 === prowebcare_elementor_main_depth( 1 ) ) {
		ob_start();
	}
}

/**
 * Print the main area inside <main>, for screen readers and AI agents. If the page was
 * already built with a <main> of its own, it is printed as it is.
 */
function prowebcare_elementor_main_close() {
	if ( 0 !== prowebcare_elementor_main_depth( -1 ) ) {
		return;
	}

	$html = ob_get_clean();

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor's own output.
	echo preg_match( '/<main\b|role=["\']main["\']/i', $html ) ? $html : '<main class="prowebcare-main">' . $html . '</main>';
}

/**
 * Count how many main areas are open.
 *
 * @param int $change 1 to open, -1 to close.
 * @return int
 */
function prowebcare_elementor_main_depth( $change ) {
	static $depth = 0;

	$depth += $change;

	return $depth;
}

foreach ( array( 'elementor/theme/%s_do_single', 'elementor/theme/%s_do_archive', 'elementor/page_templates/header-footer/%s_content', 'elementor/page_templates/canvas/%s_content' ) as $prowebcare_hook ) {
	add_action( sprintf( $prowebcare_hook, 'before' ), 'prowebcare_elementor_main_open', 1 );
	add_action( sprintf( $prowebcare_hook, 'after' ), 'prowebcare_elementor_main_close', 99 );
}
unset( $prowebcare_hook );

/**
 * Add a "Site fonts" group to Elementor's font list.
 *
 * @param array $groups Font groups.
 * @return array
 */
function prowebcare_elementor_font_group( $groups ) {
	return prowebcare_own_fonts() ? array( 'prowebcare' => __( 'Site fonts', 'prowebcare' ) ) + $groups : $groups;
}
add_filter( 'elementor/fonts/groups', 'prowebcare_elementor_font_group' );

/**
 * Put the fonts the theme ships in that group.
 *
 * @param array $fonts Font name => group.
 * @return array
 */
function prowebcare_elementor_fonts( $fonts ) {
	return array_merge( $fonts, array_fill_keys( prowebcare_own_fonts(), 'prowebcare' ) );
}
add_filter( 'elementor/fonts/additional_fonts', 'prowebcare_elementor_fonts' );

/**
 * A site with its own fonts does not contact Google for others.
 *
 * @param bool $enabled Whether Elementor may load Google Fonts.
 * @return bool
 */
function prowebcare_elementor_google_fonts( $enabled ) {
	return $enabled && ! prowebcare_own_fonts();
}
add_filter( 'elementor/frontend/print_google_fonts', 'prowebcare_elementor_google_fonts' );

/**
 * Give pictures inside Elementor's text widget their size and their smaller phone versions, as
 * WordPress does in normal posts. Elementor skips that step. It does handle lazy loading itself.
 *
 * @param string                 $html   Widget output.
 * @param \Elementor\Widget_Base $widget Widget.
 * @return string
 */
function prowebcare_elementor_text_images( $html, $widget ) {
	if ( 'text-editor' !== $widget->get_name() || false === strpos( $html, 'wp-image-' ) ) {
		return $html;
	}

	return preg_replace_callback(
		'/<img\b[^>]*\bwp-image-(\d+)[^>]*>/i',
		static function ( $img ) {
			$tag = $img[0];

			// A size set in the editor stays.
			if ( ! preg_match( '/\s(?:width|height)=/i', $tag ) ) {
				$tag = wp_img_tag_add_width_and_height_attr( $tag, 'prowebcare_text_editor', (int) $img[1] );
			}

			return false === strpos( $tag, ' srcset=' ) ? wp_img_tag_add_srcset_and_sizes_attr( $tag, 'prowebcare_text_editor', (int) $img[1] ) : $tag;
		},
		$html
	);
}
add_filter( 'elementor/widget/render_content', 'prowebcare_elementor_text_images', 10, 2 );

/**
 * Copy the site's colours, fonts and width into Elementor's Site Settings.
 *
 * Writes the four system colours, their fonts and the content width. Colours left empty in
 * site.php get the theme's defaults; the width is wideSize in theme.json. The rest of the kit stays.
 *
 * @param bool $apply Whether to write. False only reports.
 * @return string[]|WP_Error One line per change.
 */
function prowebcare_elementor_kit( $apply ) {
	$site = prowebcare_site();
	$kit  = \Elementor\Plugin::$instance->kits_manager->get_active_kit();

	if ( ! $kit || ! $kit->get_main_id() ) {
		return new WP_Error( 'no_kit', 'Elementor has no active kit.' );
	}

	if ( '' === $site['colors']['accent'] ) {
		return new WP_Error( 'no_brand', 'Set colors.accent in site.php first.' );
	}

	$old     = get_post_meta( $kit->get_main_id(), '_elementor_page_settings', true );
	$old     = is_array( $old ) ? $old : array();
	$new     = $old;
	$changes = array();

	// A kit that was never saved has no list yet: start from Elementor's defaults.
	foreach ( array( 'system_colors', 'system_typography' ) as $list ) {
		if ( empty( $new[ $list ] ) ) {
			$new[ $list ] = (array) $kit->get_settings( $list );
		}
	}

	$colors = array(
		'primary'   => $site['colors']['dark'],
		'secondary' => $site['colors']['muted'],
		'text'      => $site['colors']['text'],
		'accent'    => $site['colors']['accent'],
	);
	foreach ( $new['system_colors'] as $i => $item ) {
		$id = isset( $item['_id'] ) ? $item['_id'] : '';
		if ( isset( $colors[ $id ] ) && strtolower( isset( $item['color'] ) ? $item['color'] : '' ) !== strtolower( $colors[ $id ] ) ) {
			$changes[] = sprintf( 'color %s: %s -> %s', $id, isset( $item['color'] ) ? $item['color'] : 'none', $colors[ $id ] );

			$new['system_colors'][ $i ]['color'] = $colors[ $id ];
		}
	}

	$fonts = array(
		'primary'   => $site['font_head'],
		'secondary' => $site['font_head'],
		'text'      => $site['font_body'],
		'accent'    => $site['font_body'],
	);
	foreach ( $new['system_typography'] as $i => $item ) {
		$id   = isset( $item['_id'] ) ? $item['_id'] : '';
		$font = isset( $fonts[ $id ] ) ? trim( (string) strtok( $fonts[ $id ], ',' ), " \"'" ) : '';
		$was  = isset( $item['typography_font_family'] ) ? $item['typography_font_family'] : 'none';
		if ( $font && $was !== $font ) {
			$changes[] = sprintf( 'font %s: %s -> %s', $id, $was, $font );

			// Elementor ignores the font family unless typography is marked as custom.
			$new['system_typography'][ $i ]['typography_typography']  = 'custom';
			$new['system_typography'][ $i ]['typography_font_family'] = $font;
		}
	}

	$width = wp_get_global_settings( array( 'layout', 'wideSize' ) );
	$width = is_string( $width ) && preg_match( '/^\d+px$/', $width ) ? (int) $width : 0; // Elementor's setting is in pixels.
	$was   = isset( $old['container_width']['size'] ) ? (int) $old['container_width']['size'] : 1140;
	if ( $width && $width !== $was ) {
		$changes[] = sprintf( 'content width: %d -> %d', $was, $width );

		$new['container_width'] = array(
			'unit'  => 'px',
			'size'  => $width,
			'sizes' => array(),
		);
	}

	if ( ! $changes ) {
		return array( 'Already the same.' );
	}

	if ( $apply ) {
		// Slashed, because update_post_meta() strips slashes. Only the first backup is the original.
		add_post_meta( $kit->get_main_id(), '_prowebcare_kit_backup', wp_slash( $old ), true );
		update_post_meta( $kit->get_main_id(), '_elementor_page_settings', wp_slash( $new ) );
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	return $changes;
}
