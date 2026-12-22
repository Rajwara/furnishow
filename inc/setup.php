<?php
/**
 * Theme supports, menus and widget areas.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menu locations.
 */
function furnishow_setup() {
	load_theme_textdomain( 'furnishow', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'furnishow' ),
		)
	);
}
add_action( 'after_setup_theme', 'furnishow_setup' );

/**
 * Set the maximum width of embedded content.
 */
function furnishow_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'furnishow_content_width', 0 );

/**
 * Register the blog sidebar.
 */
function furnishow_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog sidebar', 'furnishow' ),
			'id'            => 'blog',
			'description'   => __( 'Shown next to blog posts. While empty, the theme shows search, recent posts, categories and tags.', 'furnishow' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'furnishow_widgets_init' );

/**
 * Show the main pages when no menu is assigned to the Primary location.
 */
function furnishow_default_menu() {
	echo '<ul class="menu">';
	foreach ( array( '', 'about-us', 'shop', 'contact' ) as $slug ) {
		$page = $slug ? get_page_by_path( $slug ) : null;
		if ( ! $slug || ( $page && 'publish' === $page->post_status ) ) {
			printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $page ? get_permalink( $page ) : home_url( '/' ) ), esc_html( $page ? $page->post_title : __( 'Home', 'furnishow' ) ) );
		}
	}
	echo '</ul>';
}

/**
 * Keep blog excerpts short.
 *
 * @return int
 */
function furnishow_excerpt_length() {
	return 25;
}
add_filter( 'excerpt_length', 'furnishow_excerpt_length' );

/**
 * End excerpts with an ellipsis. The cards have their own Read More link.
 *
 * @return string
 */
function furnishow_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'furnishow_excerpt_more' );
