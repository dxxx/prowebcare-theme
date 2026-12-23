<?php
/**
 * The only page template: picks the area, then a builder or a template part draws it.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_singular() ) {
	prowebcare_location( 'single', 'singular' );
} elseif ( is_404() ) {
	prowebcare_location( 'single', '404' );
} else {
	prowebcare_location( 'archive', 'list' );
}

get_footer();
