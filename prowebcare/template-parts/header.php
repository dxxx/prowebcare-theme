<?php
/**
 * Plain site header, used when no builder draws one.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a class="site-name" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
	<?php endif; ?>

	<?php
	wp_nav_menu(
		array(
			'theme_location'       => 'primary',
			'container'            => 'nav',
			'container_class'      => 'site-nav',
			'container_aria_label' => __( 'Primary', 'prowebcare' ),
			'depth'                => 1,
			'fallback_cb'          => false,
		)
	);
	?>
</header>
