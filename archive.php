<?php
/**
 * The template for displaying archive pages
 * @package quickgamely
 */

get_header();
?>

<div class="container my-5">
    <div class="row">
        <main id="primary" class="site-main col-lg-8">

            <?php if ( have_posts() ) : ?>

                <header class="page-header mb-5">
                    <?php
                    the_archive_title( '<h1 class="page-title">', '</h1>' );
                    the_archive_description( '<div class="archive-description text-muted">', '</div>' );
                    ?>
                </header><div class="row g-4">
                    <?php
                    /* Start the Loop */
                    while ( have_posts() ) :
                        the_post();

                        echo '<div class="col-md-6">';
                        get_template_part( 'template-parts/content', get_post_type() );
                        echo '</div>';

                    endwhile;
                    ?>
                </div>

                <div class="mt-5">
                    <?php the_posts_navigation(); ?>
                </div>

            <?php else : ?>
                <?php get_template_part( 'template-parts/content', 'none' ); ?>
            <?php endif; ?>

        </main><aside class="sidebar-outer col-lg-4">
            <?php get_sidebar(); ?>
        </aside>
    </div>
</div>

<?php
get_footer();