<?php
/**
 * The header for our theme
 *
 * @package quickgamely
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary">
		<?php esc_html_e( 'Skip to content', 'quickgamely' ); ?>
	</a>

	<header id="masthead" class="site-header">
		<?php if ( get_custom_header()->url ) : ?>
			<div class="header-image container"><?php the_custom_header_markup(); ?></div>
		<?php endif; ?>

		<div class="header-inner container py-3 d-flex justify-content-between align-items-center">

			<div class="site-branding">
				<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<?php if ( is_front_page() && is_home() ) : ?>
						<h1 class="site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php bloginfo( 'name' ); ?>
							</a>
						</h1>
					<?php else : ?>
						<p class="site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php bloginfo( 'name' ); ?>
							</a>
						</p>
					<?php endif; ?>
				<?php endif; ?>

				<?php $quickgamely_description = get_bloginfo( 'description', 'display' ); ?>
				<?php if ( $quickgamely_description || is_customize_preview() ) : ?>
					<p class="site-description"><?php echo esc_html( $quickgamely_description ); ?></p>
				<?php endif; ?>
			</div><!-- .site-branding -->

			<?php if ( has_nav_menu( 'menu-1' ) ) : ?>
			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'quickgamely' ); ?>">

				<button class="menu-toggle d-lg-none border-0 bg-transparent p-0"
					aria-controls="primary-menu" aria-expanded="false">
					<svg class="hamburger-icon" viewBox="0 0 24 24" width="30" height="30"
						stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true">
						<line x1="3" y1="6"  x2="21" y2="6"/>
						<line x1="3" y1="12" x2="21" y2="12"/>
						<line x1="3" y1="18" x2="21" y2="18"/>
					</svg>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'quickgamely' ); ?></span>
				</button>

				<div class="mobile-menu-drawer">
					<div class="drawer-header d-lg-none d-flex justify-content-between align-items-center p-3 border-bottom">
						<span class="fw-bold text-uppercase" style="font-size:13px;letter-spacing:.1em;">
							<?php esc_html_e( 'Navigation', 'quickgamely' ); ?>
						</span>
						<button class="menu-close border-0 bg-transparent fs-4" aria-label="<?php esc_attr_e( 'Close menu', 'quickgamely' ); ?>">
							&#x2715;
						</button>
					</div>

					<?php wp_nav_menu( array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'menu_class'     => 'main-menu-list',
					) ); ?>
				</div><!-- .mobile-menu-drawer -->

				<div class="menu-backdrop d-lg-none"></div>
			</nav><!-- #site-navigation -->
			<?php endif; ?>

			<div class="header-search" data-header-search>
				<button class="header-search-toggle" type="button" aria-expanded="false" aria-controls="header-search-form">
					<span class="search-open-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="11" cy="11" r="7"></circle>
							<line x1="16.65" y1="16.65" x2="21" y2="21"></line>
						</svg>
					</span>
					<span class="search-close-icon" aria-hidden="true">&#x2715;</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Toggle search', 'quickgamely' ); ?></span>
				</button>

				<?php
				$GLOBALS['quickgamely_header_search'] = true;
				get_search_form();
				unset( $GLOBALS['quickgamely_header_search'] );
				?>
			</div>

		</div><!-- .header-inner -->
	</header><!-- #masthead -->
