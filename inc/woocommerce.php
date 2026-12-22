<?php
/**
 * WooCommerce integration. Loaded only when WooCommerce is active.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare WooCommerce support.
 */
function furnishow_woocommerce_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'furnishow_woocommerce_setup' );

/**
 * Open the theme's own content wrapper around shop pages.
 */
function furnishow_woocommerce_wrapper_start() {
	echo '<main id="main" class="site-main container">';
}

/**
 * Close the content wrapper.
 */
function furnishow_woocommerce_wrapper_end() {
	echo '</main>';
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_action( 'woocommerce_before_main_content', 'furnishow_woocommerce_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'furnishow_woocommerce_wrapper_end', 10 );
