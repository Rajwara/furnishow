<?php
/**
 * Front-end styles and scripts.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a version for an asset: its modified time, so that browsers never serve a stale file.
 *
 * @param string $path Path relative to the theme root.
 * @return string
 */
function furnishow_asset_version( $path ) {
	return (string) filemtime( get_template_directory() . '/' . $path );
}

/**
 * Enqueue theme assets.
 */
function furnishow_enqueue_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'furnishow-fonts', $uri . '/assets/css/fonts.css', array(), furnishow_asset_version( 'assets/css/fonts.css' ) );
	wp_enqueue_style( 'furnishow-main', $uri . '/assets/css/main.css', array( 'furnishow-fonts' ), furnishow_asset_version( 'assets/css/main.css' ) );

	if ( furnishow_get_layout( get_queried_object_id() ) && is_page() ) {
		wp_enqueue_style( 'furnishow-sections', $uri . '/assets/css/sections.css', array( 'furnishow-main' ), furnishow_asset_version( 'assets/css/sections.css' ) );
	}

	wp_enqueue_script(
		'furnishow-main',
		$uri . '/assets/js/main.js',
		array(),
		furnishow_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	wp_localize_script(
		'furnishow-main',
		'furnishow',
		array(
			'explore' => __( 'Explore now', 'furnishow' ),
			'error'   => __( 'Your message could not be sent. Please try again.', 'furnishow' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'furnishow_enqueue_assets' );

/**
 * Load the heading font early, because it is used at the top of every page.
 */
function furnishow_preload_font() {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_template_directory_uri() . '/assets/fonts/hatton.woff2' ) );
}
add_action( 'wp_head', 'furnishow_preload_font', 1 );
