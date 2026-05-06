<?php
/**
 * The main template file
 *
 * @package quickgamely
 */

get_header();

// Featured hero area — only on the true homepage (blog front page).
if ( is_home() && is_front_page() ) {
	get_template_part( 'template-parts/featured' );
}
?>

<div class="container my-5">
	<div class="row g-4">
		<main id="primary" class="site-main col-lg-8">

			<?php if ( have_posts() ) : ?>

				<?php if ( is_home() && ! is_front_page() ) : ?>
					<header class="mb-4">
						<h1 class="page-title"><?php single_post_title(); ?></h1>
					</header>
				<?php endif; ?>

				<!-- Section label above the post grid -->
				<?php if ( is_home() && is_front_page() ) : ?>
				<div class="section-divider">
					<span class="section-divider-title"><?php esc_html_e( 'Latest Posts', 'quickgamely' ); ?></span>
					<span class="section-divider-line"></span>
				</div>
				<?php endif; ?>

				<div class="row g-4">
					<?php while ( have_posts() ) : the_post(); ?>
						<div class="col-md-6">
							<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
						</div>
					<?php endwhile; ?>
				</div>

				<div class="mt-5">
					<?php the_posts_navigation(); ?>
				</div>

			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>

		</main><!-- #primary -->

		<aside class="sidebar-outer col-lg-4">
			<?php get_sidebar(); ?>
		</aside>
	</div>
</div>

<?php get_footer();
