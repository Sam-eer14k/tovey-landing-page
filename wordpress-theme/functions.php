<?php
/**
 * Tovey Engineering theme functions.
 *
 * Enqueues fonts, icons, the theme stylesheet, and the front-end script,
 * and wires the Tovey favicon into wp_head.
 *
 * @package Tovey
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

if ( ! function_exists( 'tovey_setup' ) ) {
	/**
	 * Basic theme support.
	 */
	function tovey_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'html5',
			array( 'search-form', 'gallery', 'caption', 'style', 'script' )
		);
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 40,
				'width'       => 160,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'tovey' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'tovey_setup' );

/**
 * Enqueue styles and scripts.
 */
function tovey_assets() {
	// Google Fonts: Archivo (display), Inter (body), IBM Plex Mono (spec figures).
	wp_enqueue_style(
		'tovey-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap',
		array(),
		null
	);

	// Font Awesome icons.
	wp_enqueue_style(
		'tovey-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	// Main theme stylesheet (contains all design tokens + layout).
	wp_enqueue_style(
		'tovey-style',
		get_stylesheet_uri(),
		array( 'tovey-fonts', 'tovey-fontawesome' ),
		wp_get_theme()->get( 'Version' )
	);

	// Front-end interactions.
	wp_enqueue_script(
		'tovey-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tovey_assets' );

/**
 * Preconnect to the Google Fonts CDN for faster font loads.
 */
function tovey_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'tovey_resource_hints', 10, 2 );

/**
 * Output the Tovey favicon (generated from Tovey Favicon.png) unless a
 * Site Icon is already set in the Customizer.
 */
function tovey_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$icon = get_template_directory_uri() . '/assets/images/tovey-favicon.png';
	echo '<link rel="icon" type="image/png" href="' . esc_url( $icon ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $icon ) . '">' . "\n";
}
add_action( 'wp_head', 'tovey_favicon' );

/**
 * Helper: URL of a theme image asset.
 *
 * @param string $file File name inside /assets/images/.
 * @return string
 */
function tovey_img( $file ) {
	return get_template_directory_uri() . '/assets/images/' . ltrim( $file, '/' );
}
