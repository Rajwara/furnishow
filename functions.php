<?php
/**
 * Theme bootstrap. Keep logic in inc/, not here.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/template-tags.php';

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}
