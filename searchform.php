<?php
/**
 * Search form template.
 *
 * @package quickgamely
 */
$quickgamely_is_header = ! empty( $GLOBALS['quickgamely_header_search'] );
?>
<?php if ( $quickgamely_is_header ) : ?>
	<form method="get" class="header-search-form" id="header-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Search for:', 'quickgamely' ); ?></label>
		<div class="header-search-field-wrap">
			<span class="header-search-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="11" cy="11" r="7"></circle>
					<line x1="16.65" y1="16.65" x2="21" y2="21"></line>
				</svg>
			</span>
			<input
				type="search"
				id="header-search-input"
				class="header-search-input"
				placeholder="<?php echo esc_attr_x( 'Search...', 'placeholder', 'quickgamely' ); ?>"
				value="<?php echo esc_attr( get_search_query() ); ?>"
				name="s"
			/>
			<button type="submit" class="header-search-submit" aria-label="<?php esc_attr_e( 'Search', 'quickgamely' ); ?>">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="11" cy="11" r="7"></circle>
					<line x1="16.65" y1="16.65" x2="21" y2="21"></line>
				</svg>
			</button>
		</div>
	</form>
<?php else : ?>
	<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label>
			<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'quickgamely' ); ?></span>
			<input type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search …', 'placeholder', 'quickgamely' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
		</label>
		<button type="submit" class="search-submit"><?php esc_html_e( 'Search', 'quickgamely' ); ?></button>
	</form>
<?php endif; ?>
