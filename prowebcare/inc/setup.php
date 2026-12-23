<?php
/**
 * What the theme tells WordPress it supports.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features and menu locations.
 */
function prowebcare_setup() {
	// Upper limit for embeds and editor images. Page layout is set by the builder or theme.json.
	$GLOBALS['content_width'] = (int) apply_filters( 'prowebcare_content_width', 1200 );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'width'       => 320,
			'height'      => 96,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_post_type_support( 'page', 'excerpt' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'prowebcare' ),
			'footer'  => __( 'Footer menu', 'prowebcare' ),
		)
	);
}
add_action( 'after_setup_theme', 'prowebcare_setup' );
