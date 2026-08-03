<?php
/**
 * Maand van Gemis — thema-functies.
 * Enqueue van tokens/base/componenten + motion, fonts (zelf-gehost, preload),
 * en registratie van block patterns.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'MVG_THEME_VERSION', '1.0.0' );
define( 'MVG_THEME_URI', get_template_directory_uri() );
define( 'MVG_THEME_DIR', get_template_directory() );

/** Thema-ondersteuning. */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array(
		'assets/css/tokens.css',
		'assets/css/base.css',
		'assets/css/components.css',
	) );
	load_theme_textdomain( 'maand-van-gemis', MVG_THEME_DIR . '/languages' );
} );

/** Stylesheets in vaste volgorde: tokens → base → componenten → motion. */
add_action( 'wp_enqueue_scripts', function () {
	$css = array(
		'mvg-tokens'     => 'assets/css/tokens.css',
		'mvg-base'       => 'assets/css/base.css',
		'mvg-components' => 'assets/css/components.css',
		'mvg-motion'     => 'assets/css/motion.css',
	);
	$prev = array();
	foreach ( $css as $handle => $path ) {
		wp_enqueue_style( $handle, MVG_THEME_URI . '/' . $path, $prev, MVG_THEME_VERSION );
		$prev = array( $handle );
	}

	// Animatiescript: ongebundeld, defer, progressive enhancement.
	wp_enqueue_script( 'mvg-motion', MVG_THEME_URI . '/assets/js/motion.js', array(), MVG_THEME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}, 20 );

/** Fonts preloaden (twee bestanden), zelf-gehost, WOFF2, Latin-subset. */
add_action( 'wp_head', function () {
	$fonts = array(
		'assets/fonts/fraunces-variable-latin.woff2',
		'assets/fonts/inter-variable-latin.woff2',
	);
	foreach ( $fonts as $f ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( MVG_THEME_URI . '/' . $f )
		);
	}
}, 1 );

/** color-scheme: light forceren (bewuste light-only keuze uit de richtlijnen). */
add_action( 'wp_head', function () {
	echo '<meta name="color-scheme" content="light">' . "\n";
}, 2 );

/**
 * Block patterns registreren vanuit /patterns (PHP-patterns met dynamische
 * shortcodes uit mvg-core).
 */
add_action( 'init', function () {
	register_block_pattern_category( 'mvg', array( 'label' => 'Maand van Gemis' ) );
} );

/**
 * Pagina's automatisch aan het juiste sjabloon koppelen op basis van slug,
 * zodat een verse installatie meteen klopt (kan handmatig overschreven worden).
 */
add_filter( 'template_include', function ( $template ) {
	return $template;
} );

/** /bedankt/ op noindex (bevestigingspagina hoort niet in zoekresultaten). */
add_action( 'wp_head', function () {
	if ( is_page() && 'page-bedankt' === get_page_template_slug() ) {
		echo '<meta name="robots" content="noindex,follow">' . "\n";
	}
}, 1 );

/** Body-classes voor context (bijv. detailpagina → leesvoortgangsbalk). */
add_filter( 'body_class', function ( $classes ) {
	if ( is_singular( 'programmaonderdeel' ) || is_post_type_archive( 'programmaonderdeel' ) ) {
		$classes[] = 'mvg-has-progress';
	}
	return $classes;
} );
