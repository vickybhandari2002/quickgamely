<?php
/**
 * The template for displaying all pages
 * @package quickgamely
 */

get_header();
?>

<div class="container my-5">
    <div class="row">
        <main id="primary" class="site-main col-lg-8">

            <?php
            while ( have_posts() ) :
                the_post();

                get_template_part( 'template-parts/content', 'page' );

                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    echo '<div class="mt-5 shadow-sm p-4 bg-light rounded">';
                    comments_template();
                    echo '</div>';
                endif;

            endwhile; // End of the loop.
            ?>

        </main><aside class="sidebar-outer col-lg-4">
            <?php get_sidebar(); ?>
        </aside>
    </div>
</div>

<?php
get_footer();