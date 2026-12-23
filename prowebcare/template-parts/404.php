<?php
/**
 * Page not found.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;
?>
<main class="site-main">
	<h1 class="page-title"><?php esc_html_e( 'This page does not exist', 'prowebcare' ); ?></h1>
	<p><?php esc_html_e( 'The link may be old or mistyped. Search the site, or go back to the home page.', 'prowebcare' ); ?></p>
	<?php get_search_form(); ?>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home page', 'prowebcare' ); ?></a></p>
</main>
