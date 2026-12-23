<?php
/**
 * ProWebCare theme bootstrap.
 *
 * Each file in inc/ has one job. A page builder is supported by one adapter in
 * inc/builders/, and the templates never name a builder themselves.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/assets.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/site.php';
require get_template_directory() . '/inc/front.php';
require get_template_directory() . '/inc/login.php';
require get_template_directory() . '/inc/email.php';

if ( is_admin() ) {
	require get_template_directory() . '/inc/admin.php';
}

// Plugins are loaded before the theme, so these checks are already final here.
if ( did_action( 'elementor/loaded' ) ) {
	require get_template_directory() . '/inc/builders/elementor.php';
}

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require get_template_directory() . '/inc/cli.php';
}
