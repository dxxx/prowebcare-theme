<?php
/**
 * One site's settings: business details, colours, fonts and switches.
 *
 * The values live in site.php of the child theme. The code that uses them lives here in
 * the parent, so an update of the parent reaches every site. Without an accent colour
 * nothing here changes the site.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * The site's settings, with every key present.
 *
 * @return array
 */
function prowebcare_site() {
	static $site = null;

	if ( null !== $site ) {
		return $site;
	}

	$defaults = array(
		'name'          => get_bloginfo( 'name' ),
		'name_accent'   => '',
		'tagline'       => '',
		'address'       => '',
		'phone'         => '',
		'phone_text'    => '',
		'whatsapp'      => '',
		'email_note'    => '',
		'booking_url'   => '',
		'booking_text'  => __( 'Book', 'prowebcare' ),
		'colors'        => array(),
		'font_head'     => '',
		'font_body'     => '',
		'preload_fonts' => array(),
		'features'      => array(),
	);

	$file = get_stylesheet_directory() . '/site.php';
	$own  = is_child_theme() && is_readable( $file ) ? require $file : array();

	/**
	 * Change the site's settings in code.
	 *
	 * @param array $own What the child theme's site.php returned.
	 */
	$own = (array) apply_filters( 'prowebcare_site', is_array( $own ) ? $own : array() );

	// An empty value means "use the default", so a half filled file is safe.
	$site             = array_merge( $defaults, array_filter( $own, 'prowebcare_is_filled' ) );
	$site['colors']   = prowebcare_site_colors( (array) $site['colors'] );
	$site['features'] = array_merge(
		array(
			'login'          => true,
			'email'          => true,
			'forms'          => true,
			'article'        => true,
			'loading'        => true,
			'call_bar'       => false,
			'external_links' => false,
			'lead_event'     => false,
		),
		(array) $site['features']
	);

	return $site;
}

/**
 * Whether a setting was filled in.
 *
 * @param mixed $value Setting.
 * @return bool
 */
function prowebcare_is_filled( $value ) {
	return ! in_array( $value, array( '', null, array() ), true );
}

/**
 * Whether a feature is on. Features need an accent colour, so a fresh child theme changes nothing.
 *
 * @param string $feature Key in the features list.
 * @return bool
 */
function prowebcare_feature( $feature ) {
	$site = prowebcare_site();

	return '' !== $site['colors']['accent'] && ! empty( $site['features'][ $feature ] );
}

/**
 * Fill in every colour from the ones the site gave. Values that are not hex colours are ignored,
 * because email programs do not understand anything else.
 *
 * @param array $own The site's colours.
 * @return array
 */
function prowebcare_site_colors( $own ) {
	$own    = array_filter( array_map( 'sanitize_hex_color', array_filter( $own, 'is_string' ) ) );
	$accent = isset( $own['accent'] ) ? $own['accent'] : '';
	$hover  = $accent ? prowebcare_darken( $accent ) : '';
	$hover  = isset( $own['accent_dark'] ) ? $own['accent_dark'] : $hover;
	$dark   = isset( $own['dark'] ) ? $own['dark'] : '#1d2327';

	return array_merge(
		array(
			'accent'         => '',
			'accent_dark'    => $hover,
			'on_accent'      => $accent ? prowebcare_text_on( $accent ) : '',
			'on_accent_dark' => $hover ? prowebcare_text_on( $hover ) : '',
			'link'           => $accent ? prowebcare_readable( $accent ) : '',
			'text'           => '#1d2327',
			'muted'          => '#50575e',
			'surface'        => '#f6f7f7',
			'card'           => '#ffffff',
			'border'         => '#dcdcde',
			'input_border'   => '#8c8f94',
			'dark'           => $dark,
			'on_dark'        => prowebcare_text_on( $dark ),
		),
		$own
	);
}

/**
 * Red, green and blue of a hex colour, 0 to 255.
 *
 * @param string $hex Colour, 3 or 6 digits.
 * @return int[]
 */
function prowebcare_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	return array_map( 'hexdec', str_split( $hex, 2 ) );
}

/**
 * A darker version of a colour, for hover and focus.
 *
 * @param string $hex Colour.
 * @return string
 */
function prowebcare_darken( $hex ) {
	$rgb = prowebcare_rgb( $hex );

	return sprintf( '#%02x%02x%02x', (int) ( $rgb[0] * .8 ), (int) ( $rgb[1] * .8 ), (int) ( $rgb[2] * .8 ) );
}

/**
 * How bright a colour looks, 0 for black to 1 for white (WCAG relative luminance).
 *
 * @param string $hex Colour.
 * @return float
 */
function prowebcare_brightness( $hex ) {
	$light = array();

	foreach ( prowebcare_rgb( $hex ) as $value ) {
		$value  /= 255;
		$light[] = $value <= .04045 ? $value / 12.92 : pow( ( $value + .055 ) / 1.055, 2.4 );
	}

	return .2126 * $light[0] + .7152 * $light[1] + .0722 * $light[2];
}

/**
 * Black or white, whichever is easier to read on a colour.
 *
 * @param string $hex Background colour.
 * @return string
 */
function prowebcare_text_on( $hex ) {
	// At this brightness black and white have the same contrast.
	return prowebcare_brightness( $hex ) > .179 ? '#000000' : '#ffffff';
}

/**
 * The accent colour, darkened if needed until it is readable as text on white.
 *
 * @param string $hex Colour.
 * @return string
 */
function prowebcare_readable( $hex ) {
	// Contrast 4.5 to 1 on white, with a little room for light grey backgrounds.
	while ( prowebcare_brightness( $hex ) > .165 ) {
		$hex = prowebcare_darken( $hex );
	}

	return $hex;
}

/**
 * The settings as CSS variables, for pages and the login screen. Empty without an accent colour.
 *
 * @return string
 */
function prowebcare_site_css() {
	$site = prowebcare_site();

	if ( '' === $site['colors']['accent'] ) {
		return '';
	}

	$css = '';
	foreach ( $site['colors'] as $name => $value ) {
		$css .= '--brand-' . str_replace( '_', '-', sanitize_key( $name ) ) . ':' . $value . ';';
	}
	foreach ( array( 'font_head', 'font_body' ) as $name ) {
		if ( $site[ $name ] ) {
			$css .= '--brand-' . str_replace( '_', '-', $name ) . ':' . prowebcare_font_stack( $site[ $name ] ) . ';';
		}
	}

	return ':root{' . $css . '}';
}

/**
 * A font list that is safe to print inside CSS.
 *
 * @param string $stack CSS font-family value.
 * @return string
 */
function prowebcare_font_stack( $stack ) {
	return preg_replace( '/[^\w\s,\'"-]/u', '', $stack );
}

/**
 * Names of the fonts the theme ships, as declared in theme.json with font files.
 *
 * WordPress prints their @font-face rules itself.
 *
 * @return string[]
 */
function prowebcare_own_fonts() {
	$names    = array();
	$families = wp_get_global_settings( array( 'typography', 'fontFamilies', 'theme' ) );

	foreach ( is_array( $families ) ? $families : array() as $family ) {
		if ( ! empty( $family['fontFace'] ) && ! empty( $family['fontFamily'] ) ) {
			$names[] = trim( strtok( $family['fontFamily'], ',' ), " \"'" );
		}
	}

	return $names;
}
