<?php
/**
 * Page layouts: which sections each page has, with their starting content.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn a list of product slugs into repeater rows.
 *
 * @param string ...$slugs Product slugs.
 * @return array
 */
function furnishow_product_rows( ...$slugs ) {
	$rows = array();
	foreach ( $slugs as $slug ) {
		$rows[] = array( 'product' => $slug );
	}
	return $rows;
}

/**
 * Get all page layouts, keyed by page template name.
 *
 * Each section is section key => ( section type, starting values ).
 * The keys are stored with saved pages, so do not rename them.
 *
 * @return array
 */
function furnishow_page_layouts() {
	static $layouts = null;

	if ( null !== $layouts ) {
		return $layouts;
	}

	$hero = array(
		'hero',
		array(
			'slides' => array(
				array(
					'image'   => 'theme:hero-1.webp',
					'title'   => "Curated for\nModern Living",
					'text'    => 'At Furnishow, thoughtfully designed furniture brings refined comfort, distinctive character, and effortless style to every room.',
					'button'  => 'Explore Furniture',
					'button2' => 'View Collection',
				),
				array(
					'image'   => 'theme:hero-2.webp',
					'title'   => "The Art of\nFurnishing",
					'text'    => 'Furnishow brings statement furniture and sophisticated design together to create interiors that feel personal, elegant, and beautifully considered.',
					'button'  => 'Discover Collection',
					'button2' => 'Shop Now',
				),
				array(
					'image'   => 'theme:hero-3.webp',
					'title'   => "Furniture,\nRefined",
					'text'    => 'At Furnishow, timeless essentials and distinctive statement pieces come together through thoughtful design, comfort, and craftsmanship.',
					'button'  => 'Explore Furnishow',
					'button2' => 'Browse Collection',
				),
			),
		),
	);

	$collections = array(
		'collections',
		array(
			'eyebrow' => 'Style Meets Comfort',
			'title'   => 'Discover Our Collections',
			'button'  => 'View All Products',
			'items'   => array(
				array(
					'image' => 'theme:collection-sofa.webp',
					'title' => 'Sofa Sets',
					'link'  => 'Explore Now',
					'url'   => '/product-category/sofa-sets/',
				),
				array(
					'image' => 'theme:collection-credenza.webp',
					'title' => 'Credenza',
					'url'   => '/product-category/credenza/',
				),
				array(
					'image' => 'theme:collection-bed.webp',
					'title' => 'Beds',
					'url'   => '/product-category/beds/',
				),
				array(
					'image' => 'theme:collection-armchair.webp',
					'title' => 'Arm Chairs',
					'url'   => '/product-category/arm-chairs/',
				),
				array(
					'image' => 'theme:collection-foyer.webp',
					'title' => 'Foyer Tables',
					'url'   => '/product-category/foyer-tables/',
				),
			),
		),
	);

	$picks = furnishow_product_rows( 'axis-contemporary-tv-console', 'luna-geometric-console-table', 'arco-sculptural-dining-table', 'arden-contemporary-sofa', 'vela-sculptural-console-table', 'vela-marble-dining-table' );

	$products = array(
		'products',
		array(
			'title'    => 'Discover Furniture You’ll Love',
			'text'     => 'Timeless Pieces, Thoughtfully Chosen For Your Home',
			'products' => $picks,
			'button'   => 'See All Products',
		),
	);

	$essentials = array(
		'essentials',
		array(
			'image'    => 'theme:wide-living.webp',
			'title'    => "The Modern\nEssentials",
			'text'     => 'A curated collection of our most-loved pieces, designed for contemporary homes and everyday living.',
			'button'   => 'SHOP NEW ARRIVALS',
			'products' => $picks,
		),
	);

	$standard = array(
		'standard',
		array(
			'watermark' => 'FURNISHOW',
			'eyebrow'   => 'The Furnishow Standard',
			'title'     => "Designed With Purpose.\nCrafted to Belong.",
			'text'      => 'From material selection to the final detail, every Furnishow piece is thoughtfully considered to bring lasting beauty, comfort and character into your home.',
			'items'     => array(
				array(
					'icon'  => 'room',
					'title' => 'Room Ready Proportions',
					'text'  => 'Considered dimensions and balanced forms help each piece sit naturally within your space without overwhelming the room.',
				),
				array(
					'icon'  => 'comfort',
					'title' => 'Tactile Comfort',
					'text'  => 'Soft textures, inviting surfaces and thoughtful proportions create furniture that feels as good as it looks.',
				),
				array(
					'icon'  => 'spark',
					'title' => 'Quiet Statement',
					'text'  => 'Distinctive silhouettes bring character to an interior while remaining refined, balanced and effortlessly understated.',
				),
				array(
					'icon'  => 'detail',
					'title' => 'Details Worth Noticing',
					'text'  => 'From edges and joins to textures and finishes, subtle details give every piece its distinctive Furnishow character.',
				),
			),
			'statement' => 'Furniture should feel considered, personal and naturally at home in the spaces where life happens.',
		),
	);

	$testimonials = array(
		'testimonials',
		array(
			'image' => 'theme:plaster.webp',
			'title' => 'What Our Customers Say',
			'items' => array(
				array(
					'title' => 'Beautiful Quality',
					'name'  => 'Ali Raza',
					'text'  => 'I recently purchased furniture from Furnishow and couldn’t be happier. The design looks even better in person and every piece feels premium and beautifully finished.',
				),
				array(
					'title' => 'Elegant & Modern',
					'name'  => 'Ahmed Khan',
					'text'  => 'Furnishow has an incredible collection of modern furniture. The pieces are elegant, distinctive, and work beautifully with my interior.',
				),
				array(
					'title' => 'Exceptional Design',
					'name'  => 'Usman Tariq',
					'text'  => 'I love the products by Furnishow. The attention to detail is excellent and the furniture has a very refined aesthetic without feeling excessive.',
				),
				array(
					'title' => 'Very Impressed',
					'name'  => 'Bilal Ahmed',
					'text'  => 'Furnishow exceeded my expectations. Excellent quality, beautiful contemporary designs and a collection that feels carefully selected.',
				),
				array(
					'title' => 'Timeless Pieces',
					'name'  => 'Alina Khan',
					'text'  => 'The furniture from Furnishow has completely transformed our living room. Everything feels sophisticated, timeless and exceptionally well made.',
				),
				array(
					'title' => 'Perfect For Our Home',
					'name'  => 'Sadiq K',
					'text'  => 'We found exactly what we wanted at Furnishow. The proportions, materials and finishes fit our home perfectly and the quality is excellent.',
				),
				array(
					'title' => 'Premium Finish',
					'name'  => 'Mehak Ali',
					'text'  => 'Every Furnishow piece we ordered feels carefully crafted. The finish is premium and the designs give our space a much more refined look.',
				),
				array(
					'title' => 'Highly Recommended',
					'name'  => 'Haroon Aslam',
					'text'  => 'Furnishow offers a great balance between modern design and everyday comfort. I’m extremely happy with the pieces we selected for our home.',
				),
				array(
					'title' => 'Absolutely Beautiful',
					'name'  => 'Hassan Malik',
					'text'  => 'The furniture from Furnishow looks absolutely beautiful in our home. The quality, finish and attention to detail are excellent, and the pieces feel both modern and timeless.',
				),
			),
		),
	);

	$features = array(
		'features',
		array(
			'items' => array(
				array(
					'image' => 'theme:icon-diamond.png',
					'title' => 'Premium Quality',
					'text'  => 'Premium materials, lasting beauty.',
				),
				array(
					'image' => 'theme:icon-sofa.png',
					'title' => 'Thoughtful Design',
					'text'  => 'Modern pieces designed for real life.',
				),
				array(
					'image' => 'theme:icon-delivery.png',
					'title' => 'White Glove Delivery',
					'text'  => 'A seamless, elevated experience.',
				),
				array(
					'image' => 'theme:icon-support.png',
					'title' => 'Dedicated Support',
					'text'  => 'We’re here to help at every step.',
				),
			),
		),
	);

	$banners = array(
		'banners',
		array(
			'items' => array(
				array(
					'image'   => 'theme:banner-1.webp',
					'eyebrow' => 'New Collection',
					'title'   => "Sculptural\nFurniture",
					'link'    => 'Explore Collection',
					'url'     => '/shop/',
				),
				array(
					'image'   => 'theme:banner-2.webp',
					'eyebrow' => 'Sofa Collection',
					'title'   => "Comfort,\nDesigned",
					'link'    => 'Shop Sofas',
					'url'     => '/product-category/sofa-sets/',
				),
				array(
					'image'   => 'theme:banner-3.webp',
					'eyebrow' => 'Dining Collection',
					'title'   => "Dining In\nStyle",
					'link'    => 'Explore Dining',
					'url'     => '/product-category/dining-tables/',
				),
				array(
					'image'   => 'theme:banner-4.webp',
					'eyebrow' => 'Bed Collection',
					'title'   => "Rest In Refined\nComfort",
					'link'    => 'Shop Beds',
					'url'     => '/product-category/beds/',
				),
			),
		),
	);

	$posts = array( 'posts', array( 'title' => 'Furniture Inspiration & Ideas' ) );

	$enquiry = array(
		'enquiry',
		array(
			'image'     => 'theme:enquiry.webp',
			'tab'       => 'EXPLORE OUR COLLECTION',
			'label'     => 'Speak With Our Team:',
			'showroom'  => 'Visit Our Showroom',
			'call'      => 'Call Our Team',
			'eyebrow'   => 'Connect With Furnishow',
			'title'     => 'Ready to Find the Perfect Piece?',
			'text'      => 'Connect with our team to discover furniture designed around your space, style, and everyday living.',
			'interests' => "Living Room\nDining Room\nBedroom\nCustom Furniture\nGeneral Inquiry",
			'button'    => 'Let’s Connect',
		),
	);

	$wide = array(
		'wide-banner',
		array(
			'image'  => 'theme:wide-dining.webp',
			'title'  => "Spaces That\nFeel Like Home",
			'text'   => 'Discover furniture that transforms everyday spaces into extraordinary living.',
			'button' => 'Explore Inspiration',
		),
	);

	$carousel = array(
		'carousel',
		array(
			'eyebrow'  => 'Curated Collection',
			'title'    => 'Featured This Season',
			'button'   => 'View All Products',
			'products' => furnishow_product_rows( 'nocturne-parquet-dining-table', 'vela-marble-dining-table', 'arco-sculptural-dining-table', 'axis-contemporary-tv-console', 'obsidian-trio-nesting-foyer-tables', 'eclipse-noir-foyer-table', 'obsidian-luxe-foyer-table' ),
		),
	);

	$carousel_promo = array(
		'carousel',
		array(
			'products'     => furnishow_product_rows( 'milano-curved-panel-bed', 'valencia-geometric-bed', 'vento-geometric-wood-credenza', 'aurelia-radiant-wood-credenza', 'aveline-panel-bed', 'elara-contemporary-storage-credenza' ),
			'promo_image'  => 'theme:curated.webp',
			'promo_title'  => 'Curated Collection',
			'promo_text'   => 'Statement Furniture for Your Perfect Space',
			'promo_button' => 'Shop the Collection',
		) + $carousel[1],
	);

	$categories = array(
		'sofa'    => array(
			'image' => 'theme:category-sofa.webp',
			'title' => 'Sofa Sets',
			'url'   => '/product-category/sofa-sets/',
		),
		'dining'  => array(
			'image' => 'theme:category-dining-chair.webp',
			'title' => 'Dining Chairs',
			'url'   => '/product-category/dining-chairs/',
		),
		'console' => array(
			'image' => 'theme:category-console.webp',
			'title' => 'Console Units',
			'url'   => '/product-category/tv-console/',
		),
		'bed'     => array(
			'image' => 'theme:category-bed.webp',
			'title' => 'Beds',
			'url'   => '/product-category/beds/',
		),
		'arm'     => array(
			'image' => 'theme:category-armchair.webp',
			'title' => 'Armchairs',
			'url'   => '/product-category/arm-chairs/',
		),
		'coffee'  => array(
			'image' => 'theme:category-coffee.webp',
			'title' => 'Coffee Tables',
			'url'   => '/product-category/coffee-tables/',
		),
		'table'   => array(
			'image' => 'theme:category-dining-table.webp',
			'title' => 'Dining Tables',
			'url'   => '/product-category/dining-tables/',
		),
	);

	$category_row = array(
		'categories',
		array(
			'title'  => 'Shop by Category',
			'button' => 'View All Categories',
			'items'  => array( $categories['sofa'], $categories['console'], $categories['bed'], $categories['arm'], $categories['coffee'] ),
		),
	);

	$category_side = array(
		'categories',
		array(
			'layout'  => 'side',
			'eyebrow' => 'Featured Collection',
			'title'   => 'Shop by Category',
			'text'    => 'Explore our thoughtfully curated furniture collections, designed to complement your lifestyle and bring a sense of warmth and sophistication to your home.',
			'button'  => 'View All Categories',
			'items'   => array( $categories['sofa'], $categories['dining'], $categories['console'], $categories['bed'], $categories['arm'], $categories['table'] ),
		),
	);

	// The videos are too large to ship with the theme, so they point at the site's own uploads.
	$videos = array(
		'videos',
		array(
			'eyebrow' => 'Explore and Buy',
			'title'   => 'Highly Recommended by Customers',
			'items'   => array(
				array( 'video' => '/wp-content/uploads/2026/10/furnishow-video-1.mp4' ),
				array( 'video' => '/wp-content/uploads/2026/10/furnishow-video-2.mp4' ),
				array( 'video' => '/wp-content/uploads/2026/10/furnishow-video-3.mp4' ),
				array( 'video' => '/wp-content/uploads/2026/10/furnishow-video-4.mp4' ),
			),
		),
	);

	$layouts = array(
		'furnishow-home-1'      => array(
			'label'    => __( 'Furnishow: Home 1', 'furnishow' ),
			'slug'     => 'home',
			'sections' => compact( 'hero', 'collections', 'products', 'standard', 'essentials', 'testimonials', 'features', 'banners', 'posts', 'enquiry' ),
		),
		'furnishow-home-2'      => array(
			'label'    => __( 'Furnishow: Home 2', 'furnishow' ),
			'slug'     => 'home-2',
			'sections' => array(
				'hero'         => $hero,
				'categories'   => $category_row,
				'essentials'   => $essentials,
				'wide'         => $wide,
				'carousel'     => $carousel,
				'features'     => $features,
				'banners'      => $banners,
				'posts'        => $posts,
				'testimonials' => $testimonials,
				'enquiry'      => array( 'enquiry', array( 'tab' => 'VISIT OUR SHOWROOM' ) + $enquiry[1] ),
			),
		),
		'furnishow-home-3'      => array(
			'label'    => __( 'Furnishow: Home 3', 'furnishow' ),
			'slug'     => 'home-3',
			'sections' => array(
				'hero'         => $hero,
				'categories'   => $category_side,
				'products'     => $products,
				'wide'         => $wide,
				'carousel'     => $carousel,
				'testimonials' => $testimonials,
				'videos'       => $videos,
				'features'     => $features,
				'enquiry'      => $enquiry,
			),
		),
		'furnishow-home-4'      => array(
			'label'    => __( 'Furnishow: Home 4', 'furnishow' ),
			'slug'     => 'home-4',
			'sections' => array(
				'hero'         => $hero,
				'collections'  => $collections,
				'products'     => $products,
				'standard'     => $standard,
				'carousel'     => $carousel_promo,
				'testimonials' => $testimonials,
				'features'     => $features,
				'banners'      => $banners,
				'posts'        => $posts,
				'enquiry'      => $enquiry,
			),
		),
		'furnishow-about'       => array(
			'label'    => __( 'Furnishow: About', 'furnishow' ),
			'slug'     => 'about-us',
			'sections' => array(
				'header'    => array( 'page-header', array( 'image' => 'theme:header-about.webp' ) ),
				'story'     => array(
					'story',
					array(
						'eyebrow' => 'OUR STORY',
						'title'   => 'Furniture Crafted With Passion & Precision',
						'text'    => 'Furnishow is dedicated to creating premium furniture that reflects style, quality, and individuality. Every piece is thoughtfully designed and crafted to bring elegance, durability, and comfort into your home.',
						'image'   => 'theme:story-1.webp',
						'image2'  => 'theme:story-2.webp',
						'title2'  => 'Designed For Modern Living',
						'text2'   => 'From luxurious living rooms to elegant bedrooms, Furnishow offers furniture solutions that enhance your lifestyle. Every design is carefully created to deliver the perfect balance of beauty, durability, and comfort.',
						'list'    => "Exceptional Craftsmanship\nPremium Materials\nCustomized Solutions",
					),
				),
				'intro'     => array(
					'intro',
					array(
						'title'    => 'About Furnishow',
						'subtitle' => 'Furniture Designed Around Your Lifestyle',
						'text'     => "At Furnishow, we believe furniture should do more than fill a room. It should bring comfort, character, and style to your everyday spaces.\n\nFrom elegant seating and dining pieces to beautifully crafted tables and bedroom furniture, Furnishow brings together designs that complement modern homes while maintaining a timeless appeal.",
					),
				),
				'video'     => array( 'video', array( 'video' => '/wp-content/uploads/2026/09/Video-1.mp4' ) ),
				'features'  => array( 'features', array( 'title' => 'Why Choose Furnishow' ) + $features[1] ),
				'editorial' => array(
					'editorial',
					array(
						'image'     => 'theme:editorial.webp',
						'title'     => 'Where Design Meets the Way You Live',
						'text'      => 'At Furnishow, we believe furniture should do more than fill a room. It should shape the atmosphere, reflect your style, and make every space feel distinctly yours. From statement pieces to everyday essentials, Furnishow brings character, comfort, and considered design into your home.',
						'signature' => 'Furnishow | Fine Home Furniture',
					),
				),
				'videos'    => $videos,
				'partners'  => array(
					'partners',
					array(
						'title' => 'Partners in Design',
						'items' => array(
							array(
								'image' => 'theme:partner-meerab.webp',
								'name'  => 'Meerab Properties LLC',
							),
							array(
								'image' => 'theme:partner-penaxis.webp',
								'name'  => 'Penaxis',
							),
							array(
								'image' => 'theme:partner-hyatt.webp',
								'name'  => 'Hyatt Regency',
							),
							array(
								'image' => 'theme:partner-architects-world.webp',
								'name'  => 'Architects World',
							),
							array(
								'image' => 'theme:partner-mazhar-munir.webp',
								'name'  => 'Mazhar Munir',
							),
						),
					),
				),
			),
		),
		'furnishow-contact'     => array(
			'label'    => __( 'Furnishow: Contact', 'furnishow' ),
			'slug'     => 'contact',
			'sections' => array(
				'header' => array( 'page-header', array( 'image' => 'theme:header-contact.webp' ) ),
				'form'   => array(
					'contact-form',
					array(
						'map'    => 'Furnishow, CCA 138, DHA Phase 4, Lahore, Pakistan',
						'title'  => 'Get in Touch',
						'button' => 'SEND MESSAGE',
					),
				),
				'info'   => array(
					'contact-info',
					array(
						'image'  => 'theme:contact-info.webp',
						'title'  => 'Get in Touch with Furnishow',
						'text'   => 'Have a question or need help choosing the right furniture? Get in touch with Furnishow. Our team is here to assist you with your inquiries.',
						'title2' => 'Follow Furnishow',
						'text2'  => 'Stay connected with Furnishow for inspiring furniture, new collections, and more.',
					),
				),
			),
		),
		'furnishow-faqs'        => array(
			'label'    => __( 'Furnishow: FAQs', 'furnishow' ),
			'slug'     => 'faqs',
			'sections' => array(
				'header' => array( 'page-header', array( 'image' => 'theme:header-faqs.webp' ) ),
				'intro'  => array(
					'intro',
					array(
						'title' => 'Everything You Need to Know Before You Shop',
						'text'  => 'Have questions about Furnishow? Find quick answers about our furniture collection, showroom, online ordering, furniture selection assistance, and showroom location. Explore the FAQs below to make your Furnishow experience simple and convenient.',
					),
				),
				'faqs'   => array(
					'faqs',
					array(
						'items' => array(
							array(
								'question' => 'What types of furniture does Furnishow offer?',
								'answer'   => 'Furnishow offers a thoughtfully selected range of furniture for modern interiors, including sofas, chairs, tables, storage pieces, and decorative furniture. Our collection focuses on combining comfort, functionality, and contemporary design.',
							),
							array(
								'question' => 'Can I visit the Furnishow showroom?',
								'answer'   => 'Yes. You can visit our showroom at CCA 138, DHA Phase 4, Lahore to explore our furniture collection in person, see the designs and finishes, and discuss your requirements with our team.',
							),
							array(
								'question' => 'Can I order furniture online?',
								'answer'   => 'Yes. You can browse our furniture collection online and contact the Furnishow team for product information, availability, pricing, and ordering assistance.',
							),
							array(
								'question' => 'Can I get help choosing furniture for my space?',
								'answer'   => 'Absolutely. Our team can assist you in selecting furniture according to your space, interior style, functionality, and preferred aesthetic, helping you find pieces that work naturally within your home.',
							),
							array(
								'question' => 'Do you offer furniture for different interior styles?',
								'answer'   => 'Yes. Furnishow offers furniture that can complement a variety of interior styles, making it easier to find pieces that suit your home, personal taste, and overall décor.',
							),
							array(
								'question' => 'Where is Furnishow located?',
								'answer'   => 'Furnishow is located at CCA 138, DHA Phase 4, Lahore, Pakistan. You can visit our showroom to explore our collection and speak with our team directly.',
							),
						),
					),
				),
			),
		),
		'furnishow-coming-soon' => array(
			'label'    => __( 'Furnishow: Coming Soon', 'furnishow' ),
			'slug'     => 'coming-soon',
			'sections' => array(
				'countdown' => array(
					'countdown',
					array(
						'title' => 'Coming Soon',
						'text'  => 'We are preparing something beautiful for your home.',
					),
				),
			),
		),
	);

	return $layouts;
}
