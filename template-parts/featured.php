<?php
/**
 * Featured hero area — shown on the homepage above the post grid.
 * Hero = sticky post (or latest post). Secondary = next N posts.
 *
 * @package quickgamely
 */

if ( ! get_theme_mod( 'quickgamely_show_featured', true ) ) {
	return;
}

$badge_label     = get_theme_mod( 'quickgamely_featured_label', 'Featured' );
$secondary_count = absint( get_theme_mod( 'quickgamely_featured_count', 4 ) );
$secondary_count = max( 2, min( 6, $secondary_count ) );

// Prefer a sticky post, fall back to the latest post.
$sticky  = get_option( 'sticky_posts' );
$hero_id = 0;

if ( ! empty( $sticky ) ) {
	$hero_id = (int) $sticky[0];
} else {
	$latest = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
	if ( $latest ) {
		$hero_id = (int) $latest[0]->ID;
	}
}

if ( ! $hero_id ) {
	return;
}

$hero_thumb   = get_the_post_thumbnail_url( $hero_id, 'large' );
$hero_link    = get_permalink( $hero_id );
$hero_title   = get_the_title( $hero_id );
$hero_excerpt = get_the_excerpt( $hero_id );
$hero_date    = get_the_date( 'M j, Y', $hero_id );
$hero_cats    = get_the_category( $hero_id );
$hero_cat_name = $hero_cats ? esc_html( $hero_cats[0]->name ) : '';
$hero_cat_link = $hero_cats ? esc_url( get_category_link( $hero_cats[0]->term_id ) ) : '';

$secondary_posts = get_posts( array(
	'numberposts' => $secondary_count,
	'post_status' => 'publish',
	'exclude'     => array( $hero_id ),
) );
?>

<section class="featured-area" aria-label="<?php esc_attr_e( 'Featured posts', 'quickgamely' ); ?>">
	<div class="container">
		<div class="featured-grid">

			<!-- ── Hero Post ── -->
			<article class="featured-hero"
				<?php if ( $hero_thumb ) : ?>
					style="background-image: url('<?php echo esc_url( $hero_thumb ); ?>')"
				<?php endif; ?>
			>
				<div class="featured-hero-overlay">

					<div class="featured-badges">
						<span class="featured-badge"><?php echo esc_html( $badge_label ); ?></span>
						<?php if ( $hero_cat_name ) : ?>
							<a href="<?php echo esc_url( $hero_cat_link ); ?>" class="featured-cat-badge">
								<?php echo esc_html( $hero_cat_name ); ?>
							</a>
						<?php endif; ?>
					</div>

					<h2 class="featured-hero-title">
						<a href="<?php echo esc_url( $hero_link ); ?>">
							<?php echo esc_html( $hero_title ); ?>
						</a>
					</h2>

					<?php if ( $hero_excerpt ) : ?>
						<p class="featured-hero-excerpt">
							<?php echo esc_html( wp_trim_words( $hero_excerpt, 22, '…' ) ); ?>
						</p>
					<?php endif; ?>

					<div class="featured-meta">
						<span class="featured-date"><?php echo esc_html( $hero_date ); ?></span>
						<a href="<?php echo esc_url( $hero_link ); ?>" class="featured-read-btn" aria-label="<?php echo esc_attr( sprintf( __( 'Read "%s"', 'quickgamely' ), $hero_title ) ); ?>">
							<?php esc_html_e( 'Read Now', 'quickgamely' ); ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
								<line x1="5" y1="12" x2="19" y2="12"/>
								<polyline points="12 5 19 12 12 19"/>
							</svg>
						</a>
					</div>

				</div><!-- .featured-hero-overlay -->
			</article><!-- .featured-hero -->

			<!-- ── Secondary Posts ── -->
			<?php if ( $secondary_posts ) : ?>
			<div class="featured-secondary">
				<?php foreach ( $secondary_posts as $s_post ) :
					$s_id        = (int) $s_post->ID;
					$s_thumb     = get_the_post_thumbnail_url( $s_id, 'medium' );
					$s_link      = get_permalink( $s_id );
					$s_title     = get_the_title( $s_id );
					$s_date      = get_the_date( 'M j, Y', $s_id );
					$s_cats      = get_the_category( $s_id );
					$s_cat_name  = $s_cats ? esc_html( $s_cats[0]->name ) : '';
					$s_cat_link  = $s_cats ? esc_url( get_category_link( $s_cats[0]->term_id ) ) : '';
				?>
				<article class="featured-secondary-item">

					<?php if ( $s_thumb ) : ?>
					<a href="<?php echo esc_url( $s_link ); ?>" class="featured-secondary-thumb" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( $s_thumb ); ?>"
							alt="<?php echo esc_attr( $s_title ); ?>"
							loading="lazy" width="90" height="70">
					</a>
					<?php endif; ?>

					<div class="featured-secondary-body">
						<?php if ( $s_cat_name ) : ?>
							<a href="<?php echo esc_url( $s_cat_link ); ?>" class="featured-secondary-cat">
								<?php echo esc_html( $s_cat_name ); ?>
							</a>
						<?php endif; ?>
						<h3 class="featured-secondary-title">
							<a href="<?php echo esc_url( $s_link ); ?>">
								<?php echo esc_html( $s_title ); ?>
							</a>
						</h3>
						<span class="featured-secondary-date"><?php echo esc_html( $s_date ); ?></span>
					</div>

				</article>
				<?php endforeach; ?>
			</div><!-- .featured-secondary -->
			<?php endif; ?>

		</div><!-- .featured-grid -->
	</div><!-- .container -->
</section><!-- .featured-area -->
