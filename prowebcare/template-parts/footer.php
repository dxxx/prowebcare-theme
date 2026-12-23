<?php
/**
 * Plain site footer, used when no builder draws one.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer">
	<?php
	wp_nav_menu(
		array(
			'theme_location'       => 'footer',
			'container'            => 'nav',
			'container_class'      => 'site-nav',
			'container_aria_label' => __( 'Footer', 'prowebcare' ),
			'depth'                => 1,
			'fallback_cb'          => false,
		)
	);
	?>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
</footer>
