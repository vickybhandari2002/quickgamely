<?php
/**
 * quickgamely Theme Customizer
 *
 * @package quickgamely
 */

function quickgamely_customize_register( $wp_customize ) {

	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array(
			'selector'        => '.site-title a',
			'render_callback' => 'quickgamely_customize_partial_blogname',
		) );
		$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
			'selector'        => '.site-description',
			'render_callback' => 'quickgamely_customize_partial_blogdescription',
		) );
	}

	// =========================================================================
	// PANEL: Theme Design
	// =========================================================================
	$wp_customize->add_panel( 'quickgamely_design_panel', array(
		'title'    => __( 'Theme Design', 'quickgamely' ),
		'priority' => 30,
	) );

	// ── SECTION: Colors ───────────────────────────────────────────────────────
	$wp_customize->add_section( 'quickgamely_colors', array(
		'title'    => __( 'Colors', 'quickgamely' ),
		'panel'    => 'quickgamely_design_panel',
		'priority' => 10,
	) );

	$wp_customize->add_setting( 'quickgamely_accent_color', array(
		'default'           => '#b8860b',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'quickgamely_accent_color', array(
		'label'       => __( 'Accent / Highlight Color', 'quickgamely' ),
		'description' => __( 'Used for links, borders, buttons, and glow effects.', 'quickgamely' ),
		'section'     => 'quickgamely_colors',
	) ) );

	$wp_customize->add_setting( 'quickgamely_header_bg_color', array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'quickgamely_header_bg_color', array(
		'label'   => __( 'Header Background Color', 'quickgamely' ),
		'section' => 'quickgamely_colors',
	) ) );

	$wp_customize->add_setting( 'quickgamely_body_bg_color', array(
		'default'           => '#faf9f5',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'quickgamely_body_bg_color', array(
		'label'   => __( 'Body Background Color', 'quickgamely' ),
		'section' => 'quickgamely_colors',
	) ) );

	// ── SECTION: Typography ───────────────────────────────────────────────────
	$wp_customize->add_section( 'quickgamely_typography', array(
		'title'    => __( 'Typography', 'quickgamely' ),
		'panel'    => 'quickgamely_design_panel',
		'priority' => 20,
	) );

	$wp_customize->add_setting( 'quickgamely_font_size', array(
		'default'           => '16',
		'sanitize_callback' => 'absint',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'quickgamely_font_size', array(
		'label'       => __( 'Base Font Size (px)', 'quickgamely' ),
		'description' => __( 'Drag to resize body text (13 – 22 px).', 'quickgamely' ),
		'section'     => 'quickgamely_typography',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 13,
			'max'  => 22,
			'step' => 1,
		),
	) );

	$wp_customize->add_setting( 'quickgamely_heading_font', array(
		'default'           => 'inter',
		'sanitize_callback' => 'quickgamely_sanitize_select',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'quickgamely_heading_font', array(
		'label'   => __( 'Heading Font', 'quickgamely' ),
		'section' => 'quickgamely_typography',
		'type'    => 'select',
		'choices' => array(
			'inter'    => 'Inter (Modern)',
			'orbitron' => 'Orbitron (Gaming)',
			'rajdhani' => 'Rajdhani (Techy)',
			'oswald'   => 'Oswald (Bold)',
		),
	) );

	// ── SECTION: Footer ───────────────────────────────────────────────────────
	$wp_customize->add_section( 'quickgamely_footer_section', array(
		'title'    => __( 'Footer', 'quickgamely' ),
		'panel'    => 'quickgamely_design_panel',
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'quickgamely_copyright_text', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'quickgamely_copyright_text', array(
		'label'       => __( 'Copyright Text', 'quickgamely' ),
		'description' => __( 'Leave blank to auto-generate from site name. HTML allowed.', 'quickgamely' ),
		'section'     => 'quickgamely_footer_section',
		'type'        => 'textarea',
	) );

	// =========================================================================
	// SECTION: Featured Area (top-level, not inside the panel)
	// =========================================================================
	$wp_customize->add_section( 'quickgamely_featured', array(
		'title'    => __( 'Featured Area', 'quickgamely' ),
		'priority' => 35,
	) );

	$wp_customize->add_setting( 'quickgamely_show_featured', array(
		'default'           => true,
		'sanitize_callback' => 'quickgamely_sanitize_checkbox',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'quickgamely_show_featured', array(
		'label'       => __( 'Show Featured Hero on Homepage', 'quickgamely' ),
		'description' => __( 'Displays the latest (or sticky) post as a large hero card.', 'quickgamely' ),
		'section'     => 'quickgamely_featured',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'quickgamely_featured_label', array(
		'default'           => 'Featured',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'quickgamely_featured_label', array(
		'label'   => __( 'Featured Badge Label', 'quickgamely' ),
		'section' => 'quickgamely_featured',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'quickgamely_featured_count', array(
		'default'           => 4,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'quickgamely_featured_count', array(
		'label'       => __( 'Secondary Posts Count', 'quickgamely' ),
		'description' => __( 'Number of smaller posts shown beside the hero (2 – 6).', 'quickgamely' ),
		'section'     => 'quickgamely_featured',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 2,
			'max'  => 6,
			'step' => 1,
		),
	) );
}
add_action( 'customize_register', 'quickgamely_customize_register' );

// ── Sanitize helpers ──────────────────────────────────────────────────────────
function quickgamely_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === $checked ) ? true : false;
}

function quickgamely_sanitize_select( $input, $setting ) {
	$choices = $setting->manager->get_control( $setting->id )->choices;
	return array_key_exists( $input, $choices ) ? $input : $setting->default;
}

// ── Selective refresh render callbacks ───────────────────────────────────────
function quickgamely_customize_partial_blogname() {
	bloginfo( 'name' );
}
function quickgamely_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

// ── Enqueue live-preview JS ───────────────────────────────────────────────────
function quickgamely_customize_preview_js() {
	wp_enqueue_script(
		'quickgamely-customizer',
		get_template_directory_uri() . '/js/customizer.js',
		array( 'customize-preview' ),
		_S_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'quickgamely_customize_preview_js' );
