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

	wp_enqueue_style( 'furnishow-main', $uri . '/assets/css/main.css', array(), furnishow_asset_version( 'assets/css/main.css' ) );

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

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'furnishow_enqueue_assets' );
