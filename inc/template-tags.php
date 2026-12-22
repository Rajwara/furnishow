<?php
/**
 * Reusable output helpers for templates.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the custom logo, or the site name when no logo is set.
 */
function furnishow_site_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	printf(
		'<a class="site-brand" href="%1$s" rel="home">%2$s</a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Print the date and author of the current post.
 */
function furnishow_post_meta() {
	printf(
		'<p class="entry__meta"><time datetime="%1$s">%2$s</time> <span aria-hidden="true">&middot;</span> %3$s</p>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html( get_the_author() )
	);
}
