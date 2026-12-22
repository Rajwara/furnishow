<?php
/**
 * Section: page header.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

furnishow_page_banner( $args['title'] ? $args['title'] : get_the_title( get_queried_object_id() ), $args['image'] );
