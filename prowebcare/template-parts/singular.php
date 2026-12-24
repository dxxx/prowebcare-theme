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
	$prowebcare_class      = $prowebcare_is_builder ? ' site-main--builder' : ( prowebcare_is_wide_content( get_the_ID() ) ? ' site-main--wide' : '' );
	?>
	<main class="site-main<?php echo esc_attr( $prowebcare_class ); ?>">
		<article <?php post_class(); ?>>
			<?php if ( ! $prowebcare_is_builder ) : ?>
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				<?php
				if ( 'post' === get_post_type() ) {
					prowebcare_post_meta();
				}
				?>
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
		/*
		 * A page made in a builder gets none: old sites often have comments left open on pages by accident,
		 * and a form nobody placed would appear under the design. Blog posts keep theirs.
		 */
		$prowebcare_comments = ( comments_open() || get_comments_number() ) && ! ( $prowebcare_is_builder && is_page() );
		if ( apply_filters( 'prowebcare_show_comments', $prowebcare_comments, get_the_ID() ) ) {
			comments_template();
		}
		?>
	</main>
	<?php
endwhile;
