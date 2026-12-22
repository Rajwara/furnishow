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
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'furnishow' ),
			'footer'  => __( 'Footer menu', 'furnishow' ),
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
 * Register widget areas.
 */
function furnishow_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'furnishow' ),
			'id'            => 'footer',
			'description'   => __( 'Widgets shown in columns in the footer.', 'furnishow' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'furnishow_widgets_init' );
