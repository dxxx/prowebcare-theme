<?php
/**
 * Document head and site header.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="prowebcare-skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'prowebcare' ); ?></a>
<?php prowebcare_location( 'header', 'header' ); ?>
<?php // An empty target, so the skip link also works when a builder draws the whole page. ?>
<div id="content" tabindex="-1"></div>
