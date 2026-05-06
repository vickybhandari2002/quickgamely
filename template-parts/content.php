<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package quickgamely
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('card border-0'); ?>>
	<?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
		<a href="<?php the_permalink(); ?>" class="text-decoration-none" aria-hidden="true" tabindex="-1">
			<?php quickgamely_post_thumbnail(); ?>
		</a>
	<?php elseif ( is_singular() ) : ?>
		<?php quickgamely_post_thumbnail(); ?>
	<?php endif; ?>

	<div class="card-body d-flex flex-column p-4">
		<header class="entry-header mb-3">
			<?php
			if ( is_singular() ) :
				the_title( '<h1 class="entry-title card-title fs-1 fw-bold mb-3">', '</h1>' );
			else :
				the_title( '<h2 class="entry-title card-title fs-4 fw-bold mb-2"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-decoration-none">', '</a></h2>' );
			endif;

			if ( 'post' === get_post_type() ) :
				?>
				<div class="entry-meta text-muted small text-uppercase tracking-wider">
					<?php
					quickgamely_posted_on();
					quickgamely_posted_by();
					?>
				</div><!-- .entry-meta -->
			<?php endif; ?>
		</header><!-- .entry-header -->

		<div class="entry-content card-text text-secondary mb-4 flex-grow-1">
			<?php
			if ( is_singular() ) {
				the_content(
					sprintf(
						wp_kses(
							/* translators: %s: Name of current post. Only visible to screen readers */
							__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'quickgamely' ),
							array(
								'span' => array(
									'class' => array(),
								),
							)
						),
						wp_kses_post( get_the_title() )
					)
				);
			} else {
				the_excerpt();
			}

			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'quickgamely' ),
					'after'  => '</div>',
				)
			);
			?>
		</div><!-- .entry-content -->

		<?php if ( ! is_singular() ) : ?>
			<div class="entry-read-more mt-auto">
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="read-more-link text-uppercase small fw-bold text-decoration-none border-bottom border-2 pb-1"><?php esc_html_e( 'Read More', 'quickgamely' ); ?></a>
			</div>
		<?php endif; ?>

		<?php if ( is_singular() ) : ?>
			<footer class="entry-footer mt-4 pt-3 border-top">
				<?php quickgamely_entry_footer(); ?>
			</footer><!-- .entry-footer -->
		<?php endif; ?>
	</div><!-- .card-body -->
</article><!-- #post-<?php the_ID(); ?> -->
