<?php
/**
 * Theme bootstrap. Keep logic in inc/, not here.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'setup', 'enqueue', 'template-tags', 'fields', 'section-types', 'page-layouts', 'sections', 'shop-page', 'settings', 'page-setup', 'enquiries' ) as $furnishow_file ) {
	require get_template_directory() . '/inc/' . $furnishow_file . '.php';
}

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
	require get_template_directory() . '/inc/product-fields.php';
}
