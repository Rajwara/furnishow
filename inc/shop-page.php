<?php
/**
 * Shop page: header, category circles, filters and product cards.
 * Filtering happens in the browser (assets/js/shop-page.js), so all products are printed at once.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the settings of the shop page, shown under Furnishow in the admin.
 *
 * @return array
 */
function furnishow_shop_page_fields() {
	return array(
		'shop_eyebrow'    => furnishow_field( 'text', __( 'Small text above the title', 'furnishow' ), '*All categories' ),
		'shop_title'      => furnishow_field( 'text', __( 'Title', 'furnishow' ), 'Shop All' ),
		'shop_text'       => furnishow_field( 'textarea', __( 'Text', 'furnishow' ), '{products} pieces across {categories} categories, from sofas and beds to dining tables and consoles. Filter by category or price.', array( 'help' => __( '{products} and {categories} are replaced by the real numbers.', 'furnishow' ) ) ),
		'shop_image'      => furnishow_field( 'image', __( 'Header image', 'furnishow' ), 'theme:header-shop.webp' ),
		'shop_circles'    => furnishow_field( 'checkbox', __( 'Show the category circles', 'furnishow' ), 1 ),
		'shop_new_count'  => furnishow_field( 'number', __( 'New arrivals: how many of the newest products (0 = hide)', 'furnishow' ), 8 ),
		'shop_best'       => furnishow_field(
			'repeater',
			__( 'Best sellers', 'furnishow' ),
			furnishow_product_rows( 'arden-contemporary-sofa', 'vela-marble-dining-table', 'arco-sculptural-dining-table', 'axis-contemporary-tv-console', 'orion-frame-arm-chair', 'milano-curved-panel-bed', 'vela-sculptural-console-table', 'eclipse-noir-foyer-table' ),
			array(
				'add'    => __( 'Add product', 'furnishow' ),
				'fields' => array( 'product' => furnishow_field( 'product', __( 'Product', 'furnishow' ) ) ),
			)
		),
	);
}

/**
 * Show all products on one page, because the filters work in the browser.
 *
 * @return int
 */
function furnishow_products_per_page() {
	return 500;
}
add_filter( 'loop_shop_per_page', 'furnishow_products_per_page', 99 );

/**
 * Load the styles and script of the shop page.
 */
function furnishow_enqueue_shop_page() {
	if ( ! function_exists( 'is_shop' ) || ( ! is_shop() && ! is_product_taxonomy() ) ) {
		return;
	}

	$uri = get_template_directory_uri();
	wp_enqueue_style( 'furnishow-shop-page', $uri . '/assets/css/shop-page.css', array( 'furnishow-shop' ), furnishow_asset_version( 'assets/css/shop-page.css' ) );
	wp_enqueue_script(
		'furnishow-shop-page',
		$uri . '/assets/js/shop-page.js',
		array( 'furnishow-main' ),
		furnishow_asset_version( 'assets/js/shop-page.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	wp_localize_script(
		'furnishow-shop-page',
		'furnishowShop',
		array(
			'cartUrl'     => WC_AJAX::get_endpoint( 'add_to_cart' ),
			'whatsapp'    => furnishow_setting( 'enquire' ) ? furnishow_whatsapp_url() : '',
			/* translators: 1: product name, 2: quantity, 3: link. */
			'message'     => __( 'Hello, I would like to order: %1$s x%2$s. %3$s', 'furnishow' ),
			'price'       => furnishow_plain_price( 0 ),
			'one'         => __( '1 product', 'furnishow' ),
			/* translators: %s: number of products. */
			'many'        => __( '%s products', 'furnishow' ),
			/* translators: %s: number of products. */
			'show'        => __( 'Show %s', 'furnishow' ),
			'filters'     => __( 'Filters', 'furnishow' ),
			'add'         => __( 'Add to cart', 'furnishow' ),
			'options'     => __( 'Choose options', 'furnishow' ),
			'unavailable' => __( 'Not available', 'furnishow' ),
			'error'       => __( 'This could not be added. Please try again.', 'furnishow' ),
			'photo'       => __( 'Photo', 'furnishow' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'furnishow_enqueue_shop_page', 30 );

/**
 * Format a whole price as plain text.
 *
 * @param float $price Price.
 * @return string
 */
function furnishow_plain_price( $price ) {
	return str_replace( "\xc2\xa0", ' ', html_entity_decode( wp_strip_all_tags( wc_price( $price, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Collect everything the page needs about the products of the current query.
 *
 * @return array[] One row per product.
 */
function furnishow_shop_items() {
	$count  = furnishow_setting( 'shop_new_count' );
	$new    = $count ? wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => $count,
			'orderby'    => array(
				'date' => 'DESC',
				'ID'   => 'DESC',
			),
			'return'     => 'ids',
		)
	) : array();
	$best   = array_column( furnishow_setting( 'shop_best' ), 'product' );
	$posts  = $GLOBALS['wp_query']->posts;
	$items  = array();
	$images = array();

	foreach ( $posts as $post ) {
		$product = wc_get_product( $post );
		if ( ! $product || ! $product->is_visible() ) {
			continue;
		}

		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		$terms = is_array( $terms ) ? $terms : array();
		$attrs = array();
		foreach ( $product->get_attributes() as $attribute ) {
			if ( $attribute instanceof WC_Product_Attribute && $attribute->get_visible() ) {
				$label           = wc_attribute_label( $attribute->get_name() );
				$attrs[ $label ] = $attribute->is_taxonomy() ? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) ) : $attribute->get_options();
			}
		}

		$images[] = array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() );
		$items[]  = array(
			'product'  => $product,
			'id'       => $product->get_id(),
			'name'     => $product->get_name(),
			'url'      => $product->get_permalink(),
			'price'    => (float) wc_get_price_to_display( $product ),
			'category' => $terms ? $terms[0]->name : '',
			'cats'     => wp_list_pluck( $terms, 'slug' ),
			'attrs'    => $attrs,
			'new'      => in_array( $product->get_id(), $new, true ),
			'best'     => in_array( $product->get_slug(), $best, true ),
			'buy'      => ! $product->is_purchasable() || ! $product->is_in_stock() ? 'no' : ( $product->supports( 'ajax_add_to_cart' ) ? 'add' : 'options' ),
		);
	}

	// Load all pictures in one query.
	_prime_post_caches( array_filter( array_merge( array(), ...$images ) ), false, true );
	return $items;
}

/**
 * Print one product card.
 *
 * @param array $item Row from furnishow_shop_items().
 */
function furnishow_shop_card( $item ) {
	$product = $item['product'];
	$ids     = array_slice( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ), 0, 6 );
	$data    = $item;
	unset( $data['product'] );
	$data['images'] = array_map( fn( $id ) => (string) wp_get_attachment_image_url( $id, 'woocommerce_single' ), $ids );

	$badge = '';
	if ( $item['best'] ) {
		$badge = __( 'Best seller', 'furnishow' );
	} elseif ( $item['new'] ) {
		$badge = __( 'New', 'furnishow' );
	} elseif ( $product->is_on_sale() ) {
		$badge = __( 'Sale', 'furnishow' );
	}

	get_template_part(
		'template-parts/shop/card',
		null,
		array(
			'item'   => $item,
			'data'   => $data,
			'images' => $ids,
			'badge'  => $badge,
			'colour' => furnishow_item_colour( $item ),
		)
	);
}

/**
 * Check whether an attribute is a colour.
 *
 * @param string $label Attribute label.
 * @return bool
 */
function furnishow_is_colour( $label ) {
	return (bool) preg_match( '/colou?r/i', $label );
}

/**
 * Get the first colour of a product.
 *
 * @param array $item Row from furnishow_shop_items().
 * @return string
 */
function furnishow_item_colour( $item ) {
	foreach ( $item['attrs'] as $label => $values ) {
		if ( furnishow_is_colour( $label ) ) {
			return (string) reset( $values );
		}
	}
	return '';
}

/**
 * Get the CSS colour for a colour name.
 *
 * @param string $name Colour name.
 * @return string
 */
function furnishow_swatch( $name ) {
	$swatches = array(
		'ivory'      => '#f2ead8',
		'sand'       => '#d8c39c',
		'slate'      => '#6c7880',
		'stone'      => '#c8bda9',
		'olive'      => '#5d6a45',
		'cream'      => '#eee1c2',
		'taupe'      => '#a69482',
		'tan'        => '#b5834f',
		'charcoal'   => '#45474b',
		'camel'      => '#b88e5a',
		'dark brown' => '#4d3423',
		'off-white'  => '#f0ebdf',
		'walnut'     => '#5c4033',
		'oak'        => '#c3a27a',
	);
	$name     = strtolower( trim( $name ) );
	return $swatches[ $name ] ?? ( preg_match( '/^[a-z]+$/', $name ) ? $name : '#ccc' );
}

/**
 * Get the filter options: attributes with more than one value in the list.
 *
 * @param array[] $items Rows.
 * @return array Label => values.
 */
function furnishow_shop_attributes( $items ) {
	$all = array();
	foreach ( $items as $item ) {
		foreach ( $item['attrs'] as $label => $values ) {
			$all[ $label ] = array_unique( array_merge( $all[ $label ] ?? array(), $values ) );
		}
	}
	foreach ( $all as &$values ) {
		natcasesort( $values );
	}
	return array_filter( $all, fn( $values ) => count( $values ) > 1 );
}

/**
 * Split the prices into about four ranges with round limits.
 *
 * @param float[] $prices Prices.
 * @return array[] Lowest price, highest price and label.
 */
function furnishow_price_ranges( $prices ) {
	sort( $prices );
	$limits = array();
	foreach ( array( 0.25, 0.5, 0.75 ) as $part ) {
		$price    = $prices[ (int) floor( ( count( $prices ) - 1 ) * $part ) ];
		$round    = $price > 0 ? max( 1, pow( 10, floor( log10( $price ) ) ) / 2 ) : 1;
		$limits[] = (int) ( round( $price / $round ) * $round );
	}
	$limits = array_values( array_unique( array_filter( $limits, fn( $limit ) => $limit > $prices[0] && $limit <= end( $prices ) ) ) );
	if ( ! $limits ) {
		return array();
	}

	$floor  = (int) floor( $prices[0] );
	$ceil   = (int) ceil( end( $prices ) );
	/* translators: %s: price. */
	$ranges = array( array( $floor, $limits[0] - 1, sprintf( __( 'Under %s', 'furnishow' ), furnishow_plain_price( $limits[0] ) ) ) );
	foreach ( $limits as $index => $limit ) {
		$is_last  = ! isset( $limits[ $index + 1 ] );
		$end      = $is_last ? $ceil : $limits[ $index + 1 ] - 1;
		$ranges[] = array( $limit, $end, $is_last ? furnishow_plain_price( $limit ) . '+' : furnishow_plain_price( $limit ) . ' – ' . number_format_i18n( $end ) );
	}
	return array_filter( $ranges, fn( $range ) => array_filter( $prices, fn( $price ) => $price >= $range[0] && $price <= $range[1] ) );
}

/**
 * Get the product categories, grouped by their top category.
 *
 * @return array[] Rows with the group's term and its categories.
 */
function furnishow_shop_groups() {
	$terms  = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	$groups = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$ancestors = get_ancestors( $term->term_id, 'product_cat', 'taxonomy' );
		$top       = $ancestors ? end( $ancestors ) : $term->term_id;
		if ( ! isset( $groups[ $top ] ) ) {
			$groups[ $top ] = array(
				'term'     => $ancestors ? get_term( $top, 'product_cat' ) : $term,
				'children' => array(),
			);
		}
		if ( $ancestors ) {
			$groups[ $top ]['children'][] = $term;
		}
	}
	return $groups;
}

/**
 * Print a heart button: that of the wishlist plugin when active, otherwise one that is saved in the browser.
 *
 * @param WC_Product $item_product Product.
 */
function furnishow_shop_heart( $item_product ) {
	if ( shortcode_exists( 'wcboost_wishlist_button' ) ) {
		$GLOBALS['product'] = $item_product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- The plugin reads the WooCommerce global.
		echo '<div class="pcard-heart">' . do_shortcode( '[wcboost_wishlist_button product_id="' . $item_product->get_id() . '"]' ) . '</div>';
		return;
	}
	printf(
		'<button class="pcard-heart" type="button" data-heart aria-pressed="false" aria-label="%s"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7a4.3 4.3 0 0 1 7.5 2.8C19.5 15.4 12 20 12 20Z"/></svg></button>',
		/* translators: %s: product name. */
		esc_attr( sprintf( __( 'Save %s', 'furnishow' ), $item_product->get_name() ) )
	);
}
