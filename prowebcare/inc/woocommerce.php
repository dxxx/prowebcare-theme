<?php
/**
 * WooCommerce support. Loaded only while WooCommerce is active.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare shop support and the product gallery features.
 */
function prowebcare_woocommerce_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'prowebcare_woocommerce_setup' );

/**
 * Use the theme's own page wrapper, and no sidebar: the theme does not have one.
 */
function prowebcare_woocommerce_layout() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	add_action( 'woocommerce_before_main_content', 'prowebcare_woocommerce_wrapper_open', 10 );
	add_action( 'woocommerce_after_main_content', 'prowebcare_woocommerce_wrapper_close', 10 );
}
add_action( 'init', 'prowebcare_woocommerce_layout' );

/**
 * Open the shop wrapper.
 */
function prowebcare_woocommerce_wrapper_open() {
	echo '<main class="site-main site-main--wide">';
}

/**
 * Close the shop wrapper.
 */
function prowebcare_woocommerce_wrapper_close() {
	echo '</main>';
}

/**
 * Give the cart, checkout and account pages the wide width.
 *
 * @param bool $is_wide Whether the page is wide.
 * @return bool
 */
function prowebcare_woocommerce_wide_pages( $is_wide ) {
	return $is_wide || is_cart() || is_checkout() || is_account_page();
}
add_filter( 'prowebcare_is_wide_content', 'prowebcare_woocommerce_wide_pages' );
