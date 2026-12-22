<?php
/**
 * Section types: the editable fields of each building block.
 *
 * Every type is drawn by template-parts/sections/{type}.php.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shorthand for a field definition.
 *
 * @param string $type     Field type.
 * @param string $label    Label shown to the editor.
 * @param mixed  $fallback Default value.
 * @param array  $extra    Other settings.
 * @return array
 */
function furnishow_field( $type, $label, $fallback = '', $extra = array() ) {
	return array(
		'type'    => $type,
		'label'   => $label,
		'default' => $fallback,
	) + $extra;
}

/**
 * Get all section types.
 *
 * @return array
 */
function furnishow_section_types() {
	static $types = null;

	if ( null !== $types ) {
		return $types;
	}

	$products = furnishow_field(
		'repeater',
		__( 'Hand-picked products', 'furnishow' ),
		array(),
		array(
			'add'    => __( 'Add product', 'furnishow' ),
			'fields' => array( 'product' => furnishow_field( 'product', __( 'Product', 'furnishow' ) ) ),
		)
	);
	$source   = furnishow_field(
		'select',
		__( 'Which products to show', 'furnishow' ),
		'picked',
		array(
			'choices' => array(
				'picked'   => __( 'Hand-picked (list below)', 'furnishow' ),
				'latest'   => __( 'Newest', 'furnishow' ),
				'featured' => __( 'Featured', 'furnishow' ),
				'sale'     => __( 'On sale', 'furnishow' ),
				'popular'  => __( 'Best selling', 'furnishow' ),
			),
		)
	);
	$limit    = furnishow_field(
		'number',
		__( 'Number of products (when not hand-picked)', 'furnishow' ),
		6,
		array(
			'min' => 1,
			'max' => 24,
		)
	);
	$eyebrow  = furnishow_field( 'text', __( 'Small heading', 'furnishow' ) );
	$title    = furnishow_field( 'textarea', __( 'Title', 'furnishow' ), '', array( 'rows' => 2 ) );
	$text     = furnishow_field( 'textarea', __( 'Text', 'furnishow' ) );
	$image    = furnishow_field( 'image', __( 'Image', 'furnishow' ) );
	$button   = furnishow_field( 'text', __( 'Button text', 'furnishow' ) );
	$url      = furnishow_field( 'url', __( 'Button link', 'furnishow' ), '/shop/' );

	$types = array(
		'hero'          => array(
			'label'  => __( 'Hero slider', 'furnishow' ),
			'fields' => array(
				'autoplay' => furnishow_field( 'number', __( 'Seconds per slide (0 = no autoplay)', 'furnishow' ), 9, array( 'max' => 60 ) ),
				'slides'   => furnishow_field(
					'repeater',
					__( 'Slides', 'furnishow' ),
					array(),
					array(
						'add'    => __( 'Add slide', 'furnishow' ),
						'fields' => array(
							'image'   => $image,
							'title'   => $title,
							'text'    => $text,
							'button'  => $button,
							'url'     => $url,
							'button2' => furnishow_field( 'text', __( 'Second link text', 'furnishow' ) ),
							'url2'    => furnishow_field( 'url', __( 'Second link', 'furnishow' ), '/shop/' ),
						),
					)
				),
			),
		),
		'collections'   => array(
			'label'  => __( 'Collections (5 image tiles)', 'furnishow' ),
			'fields' => array(
				'eyebrow' => $eyebrow,
				'title'   => $title,
				'button'  => $button,
				'url'     => $url,
				'items'   => furnishow_field(
					'repeater',
					__( 'Tiles', 'furnishow' ),
					array(),
					array(
						'fields' => array(
							'image' => $image,
							'title' => furnishow_field( 'text', __( 'Title', 'furnishow' ) ),
							'link'  => furnishow_field( 'text', __( 'Link text', 'furnishow' ), 'Shop Now' ),
							'url'   => furnishow_field( 'url', __( 'Link', 'furnishow' ) ),
						),
					)
				),
			),
		),
		'categories'    => array(
			'label'  => __( 'Shop by category', 'furnishow' ),
			'fields' => array(
				'layout'  => furnishow_field(
					'select',
					__( 'Layout', 'furnishow' ),
					'row',
					array(
						'choices' => array(
							'row'  => __( 'Title on top, one row of cards', 'furnishow' ),
							'side' => __( 'Title at the side, grid of cards', 'furnishow' ),
						),
					)
				),
				'eyebrow' => $eyebrow,
				'title'   => $title,
				'text'    => $text,
				'button'  => $button,
				'url'     => $url,
				'items'   => furnishow_field(
					'repeater',
					__( 'Categories', 'furnishow' ),
					array(),
					array(
						'fields' => array(
							'image' => $image,
							'title' => furnishow_field( 'text', __( 'Title', 'furnishow' ) ),
							'url'   => furnishow_field( 'url', __( 'Link', 'furnishow' ) ),
						),
					)
				),
			),
		),
		'products'      => array(
			'label'  => __( 'Product grid', 'furnishow' ),
			'fields' => array(
				'title'    => $title,
				'text'     => $text,
				'source'   => $source,
				'limit'    => $limit,
				'products' => $products,
				'button'   => $button,
				'url'      => $url,
			),
		),
		'essentials'    => array(
			'label'  => __( 'Image with products', 'furnishow' ),
			'fields' => array(
				'image'    => $image,
				'title'    => $title,
				'text'     => $text,
				'button'   => $button,
				'url'      => $url,
				'source'   => $source,
				'limit'    => $limit,
				'products' => $products,
			),
		),
		'carousel'      => array(
			'label'  => __( 'Product carousel', 'furnishow' ),
			'fields' => array(
				'eyebrow'      => $eyebrow,
				'title'        => $title,
				'button'       => $button,
				'url'          => $url,
				'source'       => $source,
				'limit'        => $limit,
				'products'     => $products,
				'promo_image'  => furnishow_field( 'image', __( 'Side card image (leave empty for no side card)', 'furnishow' ) ),
				'promo_title'  => furnishow_field( 'text', __( 'Side card title', 'furnishow' ) ),
				'promo_text'   => furnishow_field( 'text', __( 'Side card text', 'furnishow' ) ),
				'promo_button' => furnishow_field( 'text', __( 'Side card button text', 'furnishow' ) ),
				'promo_url'    => furnishow_field( 'url', __( 'Side card button link', 'furnishow' ), '/shop/' ),
			),
		),
		'standard'      => array(
			'label'  => __( 'The Furnishow Standard', 'furnishow' ),
			'fields' => array(
				'watermark' => furnishow_field( 'text', __( 'Background word', 'furnishow' ) ),
				'eyebrow'   => $eyebrow,
				'title'     => $title,
				'text'      => $text,
				'items'     => furnishow_field(
					'repeater',
					__( 'Cards', 'furnishow' ),
					array(),
					array(
						'fields' => array(
							'icon'  => furnishow_field(
								'select',
								__( 'Icon', 'furnishow' ),
								'room',
								array(
									'choices' => array(
										'room'    => __( 'Room plan', 'furnishow' ),
										'comfort' => __( 'Sofa', 'furnishow' ),
										'spark'   => __( 'Spark', 'furnishow' ),
										'detail'  => __( 'Magnifier', 'furnishow' ),
									),
								)
							),
							'title' => furnishow_field( 'text', __( 'Title', 'furnishow' ) ),
							'text'  => $text,
						),
					)
				),
				'statement' => furnishow_field( 'textarea', __( 'Closing line', 'furnishow' ) ),
			),
		),
		'wide-banner'   => array(
			'label'  => __( 'Wide banner', 'furnishow' ),
			'fields' => array(
				'image'  => $image,
				'title'  => $title,
				'text'   => $text,
				'button' => $button,
				'url'    => $url,
			),
		),
		'testimonials'  => array(
			'label'  => __( 'Customer reviews', 'furnishow' ),
			'fields' => array(
				'image'    => furnishow_field( 'image', __( 'Background image', 'furnishow' ) ),
				'title'    => $title,
				'autoplay' => furnishow_field( 'number', __( 'Seconds per slide (0 = no autoplay)', 'furnishow' ), 5, array( 'max' => 60 ) ),
				'items'    => furnishow_field(
					'repeater',
					__( 'Reviews', 'furnishow' ),
					array(),
					array(
						'add'    => __( 'Add review', 'furnishow' ),
						'fields' => array(
							'title' => furnishow_field( 'text', __( 'Title', 'furnishow' ) ),
							'name'  => furnishow_field( 'text', __( 'Customer name', 'furnishow' ) ),
							'stars' => furnishow_field(
								'number',
								__( 'Stars', 'furnishow' ),
								5,
								array(
									'min' => 1,
									'max' => 5,
								)
							),
							'text'  => $text,
						),
					)
				),
			),
		),
		'features'      => array(
			'label'  => __( 'Icon features', 'furnishow' ),
			'fields' => array(
				'title' => $title,
				'items' => furnishow_field(
					'repeater',
					__( 'Features', 'furnishow' ),
					array(),
					array(
						'fields' => array(
							'image' => furnishow_field( 'image', __( 'Icon', 'furnishow' ) ),
							'title' => furnishow_field( 'text', __( 'Title', 'furnishow' ) ),
							'text'  => furnishow_field( 'text', __( 'Text', 'furnishow' ) ),
						),
					)
				),
			),
		),
		'banners'       => array(
			'label'  => __( 'Image banners', 'furnishow' ),
			'fields' => array(
				'items' => furnishow_field(
					'repeater',
					__( 'Banners', 'furnishow' ),
					array(),
					array(
						'fields' => array(
							'image'   => $image,
							'eyebrow' => $eyebrow,
							'title'   => $title,
							'link'    => furnishow_field( 'text', __( 'Link text', 'furnishow' ) ),
							'url'     => furnishow_field( 'url', __( 'Link', 'furnishow' ) ),
						),
					)
				),
			),
		),
		'posts'         => array(
			'label'  => __( 'Latest blog posts', 'furnishow' ),
			'fields' => array(
				'title' => $title,
				'limit' => furnishow_field(
					'number',
					__( 'Number of posts', 'furnishow' ),
					3,
					array(
						'min' => 1,
						'max' => 12,
					)
				),
			),
		),
		'videos'        => array(
			'label'  => __( 'Customer videos', 'furnishow' ),
			'fields' => array(
				'eyebrow' => $eyebrow,
				'title'   => $title,
				'items'   => furnishow_field(
					'repeater',
					__( 'Videos', 'furnishow' ),
					array(),
					array(
						'add'    => __( 'Add video', 'furnishow' ),
						'fields' => array( 'video' => furnishow_field( 'video', __( 'Video (MP4)', 'furnishow' ) ) ),
					)
				),
			),
		),
		'enquiry'       => array(
			'label'  => __( 'Enquiry form', 'furnishow' ),
			'fields' => array(
				'image'     => furnishow_field( 'image', __( 'Background image', 'furnishow' ) ),
				'tab'       => furnishow_field( 'text', __( 'Side tab text', 'furnishow' ) ),
				'tab_url'   => furnishow_field( 'url', __( 'Side tab link', 'furnishow' ), '/shop/' ),
				'label'     => furnishow_field( 'text', __( 'Line above the buttons', 'furnishow' ) ),
				'showroom'  => furnishow_field( 'text', __( 'Showroom button text', 'furnishow' ) ),
				'call'      => furnishow_field( 'text', __( 'Call button text', 'furnishow' ) ),
				'eyebrow'   => $eyebrow,
				'title'     => $title,
				'text'      => $text,
				'interests' => furnishow_field( 'textarea', __( 'Interest options (one per line)', 'furnishow' ), '', array( 'rows' => 5 ) ),
				'button'    => $button,
			),
		),
		'page-header'   => array(
			'label'  => __( 'Page header', 'furnishow' ),
			'fields' => array(
				'image' => furnishow_field( 'image', __( 'Background image', 'furnishow' ) ),
				'title' => furnishow_field( 'text', __( 'Title (empty = page title)', 'furnishow' ) ),
			),
		),
		'story'         => array(
			'label'  => __( 'Our story', 'furnishow' ),
			'fields' => array(
				'eyebrow' => $eyebrow,
				'title'   => $title,
				'text'    => $text,
				'image'   => furnishow_field( 'image', __( 'First image', 'furnishow' ) ),
				'image2'  => furnishow_field( 'image', __( 'Second image', 'furnishow' ) ),
				'title2'  => furnishow_field( 'textarea', __( 'Second title', 'furnishow' ), '', array( 'rows' => 2 ) ),
				'text2'   => furnishow_field( 'textarea', __( 'Second text', 'furnishow' ) ),
				'list'    => furnishow_field( 'textarea', __( 'Bullet points (one per line)', 'furnishow' ) ),
			),
		),
		'intro'         => array(
			'label'  => __( 'Text block', 'furnishow' ),
			'fields' => array(
				'title'    => $title,
				'subtitle' => furnishow_field( 'text', __( 'Subtitle', 'furnishow' ) ),
				'text'     => furnishow_field( 'textarea', __( 'Text', 'furnishow' ), '', array( 'rows' => 6 ) ),
			),
		),
		'video'         => array(
			'label'  => __( 'Large video', 'furnishow' ),
			'fields' => array( 'video' => furnishow_field( 'video', __( 'Video (MP4)', 'furnishow' ) ) ),
		),
		'editorial'     => array(
			'label'  => __( 'Text over image', 'furnishow' ),
			'fields' => array(
				'image'     => furnishow_field( 'image', __( 'Background image', 'furnishow' ) ),
				'title'     => $title,
				'text'      => furnishow_field( 'textarea', __( 'Text', 'furnishow' ), '', array( 'rows' => 5 ) ),
				'signature' => furnishow_field( 'text', __( 'Signature line', 'furnishow' ) ),
			),
		),
		'partners'      => array(
			'label'  => __( 'Partner logos', 'furnishow' ),
			'fields' => array(
				'title' => $title,
				'items' => furnishow_field(
					'repeater',
					__( 'Logos', 'furnishow' ),
					array(),
					array(
						'add'    => __( 'Add logo', 'furnishow' ),
						'fields' => array(
							'image' => furnishow_field( 'image', __( 'Logo', 'furnishow' ) ),
							'name'  => furnishow_field( 'text', __( 'Name', 'furnishow' ) ),
						),
					)
				),
			),
		),
		'contact-form'  => array(
			'label'  => __( 'Map and contact form', 'furnishow' ),
			'fields' => array(
				'map'       => furnishow_field( 'text', __( 'Address to show on the map', 'furnishow' ) ),
				'title'     => $title,
				'button'    => $button,
				'shortcode' => furnishow_field( 'text', __( 'Form shortcode (optional)', 'furnishow' ), '', array( 'help' => __( 'Paste a Contact Form 7 shortcode to use it in place of the built-in form.', 'furnishow' ) ) ),
			),
		),
		'contact-info'  => array(
			'label'  => __( 'Contact details', 'furnishow' ),
			'fields' => array(
				'image'  => furnishow_field( 'image', __( 'Background image', 'furnishow' ) ),
				'title'  => $title,
				'text'   => $text,
				'title2' => furnishow_field( 'text', __( 'Social title', 'furnishow' ) ),
				'text2'  => furnishow_field( 'textarea', __( 'Social text', 'furnishow' ) ),
			),
		),
		'faqs'          => array(
			'label'  => __( 'Questions and answers', 'furnishow' ),
			'fields' => array(
				'items' => furnishow_field(
					'repeater',
					__( 'Questions', 'furnishow' ),
					array(),
					array(
						'add'    => __( 'Add question', 'furnishow' ),
						'fields' => array(
							'question' => furnishow_field( 'text', __( 'Question', 'furnishow' ) ),
							'answer'   => furnishow_field( 'textarea', __( 'Answer', 'furnishow' ) ),
						),
					)
				),
			),
		),
		'countdown'     => array(
			'label'  => __( 'Countdown', 'furnishow' ),
			'fields' => array(
				'title' => $title,
				'text'  => $text,
				'date'  => furnishow_field( 'date', __( 'Opening date (empty = no countdown)', 'furnishow' ) ),
			),
		),
	);

	return $types;
}
