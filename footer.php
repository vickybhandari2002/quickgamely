<?php
/**
 * The footer template
 *
 * @package quickgamely
 */

$copyright_text = get_theme_mod( 'quickgamely_copyright_text', '' );
?>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="site-info">
				<span class="footer-copyright-text">
					<?php
					if ( $copyright_text ) {
						echo wp_kses_post( $copyright_text );
					} else {
						echo '&copy; ' . esc_html( date( 'Y' ) ) . ' ' . esc_html( get_bloginfo( 'name' ) );
					}
					?>
				</span>
				<span class="sep"> | </span>
				<span class="footer-credit">
					<?php
					printf(
						/* translators: %s: theme author link */
						esc_html__( 'Designed by %s.', 'quickgamely' ),
						'<a rel="nofollow" href="https://quickgamely.com/">QuickGamely.com</a>'
					);
					?>
				</span>
			</div><!-- .site-info -->
		</div>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
