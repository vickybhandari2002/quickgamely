/* global wp, jQuery */
/**
 * Theme Customizer live-preview handlers.
 * Changes are reflected in the preview frame without a full page reload.
 */
( function ( $ ) {

	// ── Core WordPress settings ───────────────────────────────────────────────
	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );

	wp.customize( 'blogdescription', function ( value ) {
		value.bind( function ( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	wp.customize( 'header_textcolor', function ( value ) {
		value.bind( function ( to ) {
			if ( 'blank' === to ) {
				$( '.site-title, .site-description' ).css( {
					clip: 'rect(1px, 1px, 1px, 1px)',
					position: 'absolute',
				} );
			} else {
				$( '.site-title, .site-description' ).css( {
					clip: 'auto',
					position: 'relative',
				} );
				$( '.site-title a, .site-description' ).css( { color: to } );
			}
		} );
	} );

	// ── Accent color ──────────────────────────────────────────────────────────
	wp.customize( 'quickgamely_accent_color', function ( value ) {
		value.bind( function ( to ) {
			document.documentElement.style.setProperty( '--qg-accent', to );
		} );
	} );

	// ── Header background ─────────────────────────────────────────────────────
	wp.customize( 'quickgamely_header_bg_color', function ( value ) {
		value.bind( function ( to ) {
			document.documentElement.style.setProperty( '--qg-header-bg', to );
		} );
	} );

	// ── Body background ───────────────────────────────────────────────────────
	wp.customize( 'quickgamely_body_bg_color', function ( value ) {
		value.bind( function ( to ) {
			document.documentElement.style.setProperty( '--qg-body-bg', to );
		} );
	} );

	// ── Base font size ────────────────────────────────────────────────────────
	wp.customize( 'quickgamely_font_size', function ( value ) {
		value.bind( function ( to ) {
			document.documentElement.style.setProperty( '--qg-font-size', to + 'px' );
		} );
	} );

	// ── Heading font ──────────────────────────────────────────────────────────
	wp.customize( 'quickgamely_heading_font', function ( value ) {
		var fontMap = {
			inter:    "'Inter', sans-serif",
			orbitron: "'Orbitron', sans-serif",
			rajdhani: "'Rajdhani', sans-serif",
			oswald:   "'Oswald', sans-serif",
		};
		value.bind( function ( to ) {
			var family = fontMap[ to ] || fontMap.inter;
			document.documentElement.style.setProperty( '--qg-heading-font', family );
		} );
	} );

	// ── Footer copyright text ─────────────────────────────────────────────────
	wp.customize( 'quickgamely_copyright_text', function ( value ) {
		value.bind( function ( to ) {
			$( '.footer-copyright-text' ).html( to );
		} );
	} );

	// ── Featured badge label ──────────────────────────────────────────────────
	wp.customize( 'quickgamely_featured_label', function ( value ) {
		value.bind( function ( to ) {
			$( '.featured-badge' ).text( to );
		} );
	} );

} ( jQuery ) );
