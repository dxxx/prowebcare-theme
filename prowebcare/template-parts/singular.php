<?php
/**
 * One post, page or custom post.
 *
 * @package ProWebCare
 */

defined( 'ABSPATH' ) || exit;

while ( have_posts() ) :
	the_post();

	// Until the password is entered, WordPress shows its own form instead of the builder's content.
	$prowebcare_is_builder = ! post_password_required() && prowebcare_is_builder_content( get_the_ID() );
	?>
	<main class="site-main<?php echo $prowebcare_is_builder ? ' site-main--builder' : ''; ?>">
		<article <?php post_class(); ?>>
			<?php if ( ! $prowebcare_is_builder ) : ?>
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php if ( ! $prowebcare_is_builder ) : ?>
				<?php the_tags( '<p class="entry-tags">' . esc_html__( 'Tags:', 'prowebcare' ) . ' ', ', ', '</p>' ); ?>
			<?php endif; ?>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</main>
	<?php
endwhile;
