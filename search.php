<?php
/**
 * The template for displaying search results pages
 *
 * @package quickgamely
 */

get_header();
?>

<div class="container my-5">
    <div class="row">
        <main id="primary" class="site-main col-lg-8">

            <?php if ( have_posts() ) : ?>

                <header class="page-header mb-5">
                    <h1 class="page-title border-bottom pb-3">
                        <?php
                        /* translators: %s: search query. */
                        printf( esc_html__( 'Search Results for: %s', 'quickgamely' ), '<span class="gold-text" style="color:#d4af37;">' . get_search_query() . '</span>' );
                        ?>
                    </h1>
                </header><div class="search-results-list">
                    <?php
                    /* Start the Loop */
                    while ( have_posts() ) :
                        the_post();

                        /**
                         * We wrap search results in a full-width column (col-12)
                         * to make excerpts easy to read.
                         */
                        echo '<div class="search-result-item mb-4 pb-4 border-bottom">';
                            get_template_part( 'template-parts/content', 'search' );
                        echo '</div>';

                    endwhile;
                    ?>
                </div>

                <div class="mt-5">
                    <?php the_posts_navigation(); ?>
                </div>

            <?php else : ?>
                
                <div class="no-results-found">
                    <?php get_template_part( 'template-parts/content', 'none' ); ?>
                </div>

            <?php endif; ?>

        </main><aside class="sidebar-outer col-lg-4">
            <?php get_sidebar(); ?>
        </aside>
    </div>
</div>

<?php
get_footer();