<?php
/**
 * quickgamely functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package quickgamely
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.4.2' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function quickgamely_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on quickgamely, use a find and replace
		* to change 'quickgamely' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'quickgamely', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'quickgamely' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'quickgamely_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Add theme support for custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 400,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'quickgamely_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function quickgamely_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'quickgamely_content_width', 640 );
}
add_action( 'after_setup_theme', 'quickgamely_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function quickgamely_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'quickgamely' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'quickgamely' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'quickgamely_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function quickgamely_scripts() {
	
	wp_enqueue_style( 'quickgamely-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css', array(), _S_VERSION );
	wp_enqueue_style( 'quickgamely-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), _S_VERSION );
	wp_style_add_data( 'quickgamely-style', 'rtl', 'replace' );

	wp_enqueue_script( 'quickgamely-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'quickgamely_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


function quickgamely_enqueue_assets() {
	wp_enqueue_style(
		'quickgamely-theme',
		get_stylesheet_directory_uri() . '/style.css',
		array(),
		'1.0'
	);

	// Load all heading font options + Inter body font directly from Google Fonts.
	wp_enqueue_style(
		'quickgamely-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Orbitron:wght@400;600;700;900&family=Rajdhani:wght@400;500;600;700&family=Oswald:wght@400;500;600;700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'quickgamely_enqueue_assets' );

/**
 * Output CSS custom properties driven by Customizer settings.
 * These cascade through the entire theme via var(--qg-*).
 */
function quickgamely_dynamic_css() {
	$accent    = get_theme_mod( 'quickgamely_accent_color',    '#d4af37' );
	$header_bg = get_theme_mod( 'quickgamely_header_bg_color', '#ffffff' );
	$body_bg   = get_theme_mod( 'quickgamely_body_bg_color',   '#f5f5f7' );
	$font_size = absint( get_theme_mod( 'quickgamely_font_size', 16 ) );
	$font_key  = get_theme_mod( 'quickgamely_heading_font', 'inter' );

	$font_map = array(
		'inter'    => "'Inter', sans-serif",
		'orbitron' => "'Orbitron', sans-serif",
		'rajdhani' => "'Rajdhani', sans-serif",
		'oswald'   => "'Oswald', sans-serif",
	);
	$font_family = isset( $font_map[ $font_key ] ) ? $font_map[ $font_key ] : "'Inter', sans-serif";

	$font_size = max( 13, min( 22, $font_size ) );

	$accent    = sanitize_hex_color( $accent )    ?: '#00e5ff';
	$header_bg = sanitize_hex_color( $header_bg ) ?: '#0a0a0f';
	$body_bg   = sanitize_hex_color( $body_bg )   ?: '#0d0d14';

	echo "<style id='quickgamely-dynamic-css'>
:root {
	--qg-accent: {$accent};
	--qg-header-bg: {$header_bg};
	--qg-body-bg: {$body_bg};
	--qg-font-size: {$font_size}px;
	--qg-heading-font: {$font_family};
}
</style>\n";
}
add_action( 'wp_head', 'quickgamely_dynamic_css' );

