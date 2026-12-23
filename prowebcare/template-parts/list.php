<?php
/**
 * Blog, archives and search results.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;
?>
<main class="site-main">
	<h1 class="page-title"><?php echo prowebcare_list_title(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?></h1>
	<?php the_archive_description( '<div class="page-description">', '</div>' ); ?>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'list-item' ); ?>>
				<?php // A post without a title is still linked, by its date. ?>
				<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php echo wp_kses_post( get_the_title() ? get_the_title() : get_the_date() ); ?></a></h2>
				<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'large' ); ?></a>
				<?php endif; ?>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found here. Try a search.', 'prowebcare' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</main>
