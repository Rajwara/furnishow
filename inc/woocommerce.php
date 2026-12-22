<?php
/**
 * WooCommerce integration. Loaded only when WooCommerce is active.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare WooCommerce support. Gallery images are stacked, so there is no gallery slider.
 */
function furnishow_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 937,
			'product_grid'          => array(
				'default_columns' => 5,
				'default_rows'    => 3,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-lightbox' );
}
add_action( 'after_setup_theme', 'furnishow_woocommerce_setup' );

/**
 * Show large, uncropped images in the stacked product gallery.
 *
 * @return string
 */
function furnishow_gallery_image_size() {
	return 'woocommerce_single';
}
add_filter( 'woocommerce_gallery_image_size', 'furnishow_gallery_image_size' );

/**
 * Load the shop styles.
 */
function furnishow_enqueue_shop_styles() {
	wp_enqueue_style( 'furnishow-shop', get_template_directory_uri() . '/assets/css/shop.css', array( 'furnishow-main' ), furnishow_asset_version( 'assets/css/shop.css' ) );
	// Keeps the header cart up to date on cached pages.
	wp_enqueue_script( 'wc-cart-fragments' );
}
add_action( 'wp_enqueue_scripts', 'furnishow_enqueue_shop_styles', 20 );

/*
 * Page wrapper and shop header.
 */

/**
 * Open the shop page wrapper, with the banner on product lists.
 */
function furnishow_shop_wrapper_start() {
	echo '<main id="main" class="site-main site-main--shop">';
	if ( ! is_product() ) {
		furnishow_page_banner( woocommerce_page_title( false ), furnishow_setting( 'shop_image' ) );
	}
	echo '<div class="container">';
}

/**
 * Close the shop page wrapper.
 */
function furnishow_shop_wrapper_end() {
	echo '</div></main>';
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_action( 'woocommerce_before_main_content', 'furnishow_shop_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'furnishow_shop_wrapper_end', 10 );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Show the breadcrumb only on product pages. Other pages have it in the banner.
 */
function furnishow_move_breadcrumb() {
	if ( ! is_product() ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	}
}
add_action( 'wp', 'furnishow_move_breadcrumb' );

/*
 * Shop toolbar.
 */

/**
 * Open the toolbar with the current category and the number of products.
 */
function furnishow_shop_toolbar_start() {
	global $wp_query;

	printf(
		'<div class="shop-toolbar"><a class="shop-toolbar__title" href="%1$s">%2$s</a><p class="shop-toolbar__count">%3$s</p>',
		esc_url( is_product_category() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' ) ),
		esc_html( is_shop() && ! is_search() ? __( 'All Products', 'furnishow' ) : woocommerce_page_title( false ) ),
		/* translators: %d: number of products. */
		esc_html( sprintf( _n( '%d product', '%d products', $wp_query->found_posts, 'furnishow' ), $wp_query->found_posts ) )
	);

	echo '<div class="shop-toolbar__grid" data-shop-grid role="group" aria-label="' . esc_attr__( 'Products per row', 'furnishow' ) . '">';
	foreach ( array( 6, 5, 4 ) as $columns ) {
		printf( '<button type="button" value="%1$d" aria-pressed="%2$s" aria-label="%1$d">%3$s</button>', (int) $columns, wc_get_loop_prop( 'columns' ) === $columns ? 'true' : 'false', str_repeat( '<i></i>', $columns - 2 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup.
	}
	echo '</div>';
}

/**
 * Close the toolbar.
 */
function furnishow_shop_toolbar_end() {
	echo '</div>';
}

remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
add_action( 'woocommerce_before_shop_loop', 'furnishow_shop_toolbar_start', 20 );
add_action( 'woocommerce_before_shop_loop', 'furnishow_shop_toolbar_end', 40 );

/*
 * Product cards.
 */

/**
 * Print the product image, its hover image and the discount badge.
 */
function furnishow_loop_thumbnail() {
	global $product;

	echo '<span class="product-media">';
	echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'product-media__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image HTML from WooCommerce.

	$gallery = $product->get_gallery_image_ids();
	if ( $gallery ) {
		echo wp_get_attachment_image(
			$gallery[0],
			'woocommerce_thumbnail',
			false,
			array(
				'class'   => 'product-media__hover',
				'alt'     => '',
				'loading' => 'lazy',
			)
		);
	}
	echo '</span>';
}

remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'furnishow_loop_thumbnail', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );

/**
 * Show the discount as a percentage on the sale badge.
 *
 * @param string     $html    Badge HTML.
 * @param WP_Post    $post    Product post.
 * @param WC_Product $product Product.
 * @return string
 */
function furnishow_sale_badge( $html, $post, $product ) {
	$percent = 0;

	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices();
		foreach ( $prices['regular_price'] as $id => $regular ) {
			if ( $regular > 0 ) {
				$percent = max( $percent, round( ( 1 - $prices['sale_price'][ $id ] / $regular ) * 100 ) );
			}
		}
	} elseif ( (float) $product->get_regular_price() > 0 && '' !== $product->get_sale_price() ) {
		$percent = round( ( 1 - $product->get_sale_price() / $product->get_regular_price() ) * 100 );
	}

	/* translators: %d: discount percentage. */
	return $percent > 0 ? '<span class="onsale">' . esc_html( sprintf( __( '%d%%', 'furnishow' ), $percent ) ) . '</span>' : $html;
}
add_filter( 'woocommerce_sale_flash', 'furnishow_sale_badge', 10, 3 );

/**
 * Show five related products.
 *
 * @param array $args Query arguments.
 * @return array
 */
function furnishow_related_products( $args ) {
	$args['posts_per_page'] = 5;
	$args['columns']        = 5;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'furnishow_related_products' );

/*
 * Product page.
 */

// Text before price, as in the design.
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 7 );

/**
 * Print the WhatsApp enquiry button.
 */
function furnishow_product_enquire() {
	global $product;

	/* translators: 1: product name, 2: SKU, 3: link. */
	$message = sprintf( __( 'Hi, I\'m interested in the %1$s (SKU: %2$s). %3$s', 'furnishow' ), $product->get_name(), $product->get_sku() ? $product->get_sku() : '-', $product->get_permalink() );
	$url     = furnishow_setting( 'enquire' ) ? furnishow_whatsapp_url( $message ) : '';

	if ( $url ) {
		printf( '<p class="product-enquire"><a class="button button--outline" href="%1$s" target="_blank" rel="noopener">%2$s</a></p>', esc_url( $url ), esc_html__( 'Enquire on WhatsApp', 'furnishow' ) );
	}
}
add_action( 'woocommerce_single_product_summary', 'furnishow_product_enquire', 39 );

/**
 * Print the share links.
 */
function furnishow_product_share() {
	$url   = rawurlencode( get_permalink() );
	$links = array(
		'facebook'  => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'pinterest' => array( 'Pinterest', 'https://pinterest.com/pin/create/button?url=' . $url . '&media=' . rawurlencode( (string) get_the_post_thumbnail_url( null, 'large' ) ) . '&description=' . rawurlencode( get_the_title() ) ),
		'whatsapp'  => array( 'WhatsApp', 'https://wa.me/?text=' . $url ),
	);

	echo '<ul class="product-share">';
	foreach ( $links as $icon => $link ) {
		printf( '<li><a href="%s" target="_blank" rel="noopener">', esc_url( $link[1] ) );
		furnishow_icon( $icon );
		echo esc_html( $link[0] ) . '</a></li>';
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'furnishow_product_share', 50 );

/**
 * Print the benefits from the settings.
 */
function furnishow_product_benefits() {
	$benefits = furnishow_setting( 'benefits' );
	if ( ! $benefits ) {
		return;
	}

	echo '<ul class="product-benefits">';
	foreach ( $benefits as $benefit ) {
		echo '<li>';
		furnishow_icon( $benefit['icon'] );
		printf( '<div><h2>%1$s</h2><p>%2$s</p></div></li>', esc_html( $benefit['title'] ), esc_html( $benefit['text'] ) );
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'furnishow_product_benefits', 60 );

/**
 * Use the same separator as in the page banners.
 *
 * @param array $args Breadcrumb arguments.
 * @return array
 */
function furnishow_breadcrumb_separator( $args ) {
	$args['delimiter'] = ' &rsaquo; ';
	return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'furnishow_breadcrumb_separator' );

/**
 * Get the tabs shown above the cart, wishlist, order tracking and account pages.
 *
 * @return array Page ID => label.
 */
function furnishow_shop_tabs() {
	$tabs  = array( wc_get_page_id( 'cart' ) => __( 'Shopping Cart', 'furnishow' ) );
	$pages = array(
		url_to_postid( furnishow_url( furnishow_setting( 'wishlist_url' ) ) ) => __( 'Wishlist', 'furnishow' ),
		get_page_by_path( 'order-tracking' )->ID ?? 0 => __( 'Order Tracking', 'furnishow' ),
	);
	unset( $pages[0] );
	return $tabs + $pages + array( wc_get_page_id( 'myaccount' ) => is_user_logged_in() ? __( 'My Account', 'furnishow' ) : __( 'Login', 'furnishow' ) );
}

/**
 * Print those tabs, if the current page is one of them.
 *
 * @return bool Whether they were printed.
 */
function furnishow_print_shop_tabs() {
	$tabs = furnishow_shop_tabs();
	if ( ! isset( $tabs[ get_the_ID() ] ) ) {
		return false;
	}

	echo '<nav class="shop-tabs" aria-label="' . esc_attr__( 'Shop pages', 'furnishow' ) . '"><ul>';
	foreach ( $tabs as $id => $label ) {
		printf( '<li><a href="%1$s"%2$s>%3$s</a></li>', esc_url( get_permalink( $id ) ), get_the_ID() === $id ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</ul></nav>';
	return true;
}

/*
 * Header: cart, wishlist and categories.
 */

/**
 * Print the cart count.
 */
function furnishow_cart_count() {
	printf( '<span class="count" data-cart-count>%d</span>', WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0 );
}

/**
 * Print the cart and wishlist buttons in the header.
 */
function furnishow_header_shop_tools() {
	?>
	<li>
		<a class="icon-button" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-dialog="cart-dialog" aria-label="<?php esc_attr_e( 'Cart', 'furnishow' ); ?>"><?php furnishow_icon( 'cart' ); ?><?php furnishow_cart_count(); ?></a>
	</li>
	<?php if ( class_exists( '\WCBoost\Wishlist\Helper' ) && furnishow_setting( 'wishlist_url' ) ) : ?>
		<li class="header-tools__wishlist">
			<a class="icon-button" href="<?php echo esc_url( furnishow_url( furnishow_setting( 'wishlist_url' ) ) ); ?>" aria-label="<?php esc_attr_e( 'Wishlist', 'furnishow' ); ?>"><?php furnishow_icon( 'heart' ); ?></a>
		</li>
		<?php
	endif;
}

/**
 * Print the cart dialog.
 */
function furnishow_cart_dialog() {
	if ( is_cart() || is_checkout() ) {
		return;
	}
	?>
	<dialog id="cart-dialog" class="panel" aria-labelledby="cart-dialog-title">
		<div class="panel__head">
			<h2 id="cart-dialog-title"><?php esc_html_e( 'Cart', 'furnishow' ); ?></h2>
			<button class="icon-button" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'furnishow' ); ?>"><?php furnishow_icon( 'close' ); ?></button>
		</div>
		<div class="panel__body"><div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div></div>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'furnishow_cart_dialog' );

/**
 * Update the header count after adding to the cart.
 *
 * @param array $fragments Selector => HTML.
 * @return array
 */
function furnishow_cart_fragments( $fragments ) {
	ob_start();
	furnishow_cart_count();
	$fragments['[data-cart-count]'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'furnishow_cart_fragments' );

/**
 * Print links to all product categories.
 */
function furnishow_category_links() {
	$categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
		)
	);
	if ( ! $categories || is_wp_error( $categories ) ) {
		return;
	}

	echo '<ul class="category-links">';
	foreach ( $categories as $category ) {
		printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_term_link( $category ) ), esc_html( $category->name ) );
	}
	echo '</ul>';
}

/**
 * Get the picture of a product category: its own image, or that of a product in it.
 *
 * @param int $term_id Category ID.
 * @return string
 */
function furnishow_category_image_url( $term_id ) {
	$cache_key = 'furnishow_cat_image_' . $term_id;
	$url       = get_transient( $cache_key );

	if ( false === $url ) {
		$image_id = (int) get_term_meta( $term_id, 'thumbnail_id', true );
		if ( ! $image_id ) {
			$ids      = get_posts(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'order'          => 'ASC',
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Cached below.
						array(
							'taxonomy' => 'product_cat',
							'terms'    => $term_id,
						),
					),
				)
			);
			$image_id = $ids ? (int) get_post_thumbnail_id( $ids[0] ) : 0;
		}
		$url = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium_large' ) : '';
		set_transient( $cache_key, $url, DAY_IN_SECONDS );
	}

	return $url;
}

/**
 * Forget the stored picture when a category changes.
 *
 * @param int $term_id Category ID.
 */
function furnishow_forget_category_image( $term_id ) {
	delete_transient( 'furnishow_cat_image_' . $term_id );
}
add_action( 'edited_product_cat', 'furnishow_forget_category_image' );

/**
 * Forget the stored pictures of a product's categories when the product changes.
 *
 * @param int $product_id Product ID.
 */
function furnishow_forget_product_category_images( $product_id ) {
	array_map( 'furnishow_forget_category_image', wc_get_product_term_ids( $product_id, 'product_cat' ) );
}
add_action( 'woocommerce_update_product', 'furnishow_forget_product_category_images' );
add_action( 'woocommerce_new_product', 'furnishow_forget_product_category_images' );

/**
 * Give category links in the main menu a picture for the dropdown preview.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu arguments.
 * @return array
 */
function furnishow_menu_category_image( $atts, $item, $args ) {
	if ( 'product_cat' === $item->object && 'primary' === $args->theme_location && $item->menu_item_parent ) {
		$atts['data-image'] = furnishow_category_image_url( (int) $item->object_id );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'furnishow_menu_category_image', 10, 3 );
