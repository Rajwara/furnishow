<?php
/**
 * Reusable output helpers for templates.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn a link from a field into a full URL. "/shop/" becomes the shop on this site.
 *
 * @param string $url Link.
 * @return string
 */
function furnishow_url( $url ) {
	return 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ? home_url( $url ) : $url;
}

/**
 * Get the URL of an image field.
 *
 * @param string $image Attachment ID or "theme:file".
 * @param string $size  Image size.
 * @return string
 */
function furnishow_image_url( $image, $size = 'full' ) {
	if ( 0 === strpos( (string) $image, 'theme:' ) ) {
		return get_template_directory_uri() . '/assets/images/defaults/' . substr( $image, 6 );
	}
	return $image ? (string) wp_get_attachment_image_url( (int) $image, $size ) : '';
}

/**
 * Print an image field.
 *
 * @param string $image Attachment ID or "theme:file".
 * @param string $size  Image size.
 * @param array  $attr  Extra attributes, such as class or alt.
 */
function furnishow_image( $image, $size = 'large', $attr = array() ) {
	if ( 0 !== strpos( (string) $image, 'theme:' ) ) {
		echo wp_get_attachment_image( (int) $image, $size, false, $attr );
		return;
	}

	$file       = get_template_directory() . '/assets/images/defaults/' . substr( $image, 6 );
	$dimensions = is_readable( $file ) ? wp_getimagesize( $file ) : false;
	$attr      += array(
		'src'     => furnishow_image_url( $image ),
		'alt'     => '',
		'loading' => 'lazy',
	);
	if ( $dimensions ) {
		$attr += array(
			'width'  => $dimensions[0],
			'height' => $dimensions[1],
		);
	}

	$html = '<img';
	foreach ( $attr as $name => $value ) {
		if ( false !== $value ) {
			$html .= sprintf( ' %s="%s"', $name, 'src' === $name ? esc_url( $value ) : esc_attr( $value ) );
		}
	}
	echo $html . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
}

/**
 * Print a text field and keep its line breaks.
 *
 * @param string $text Text.
 */
function furnishow_lines( $text ) {
	echo nl2br( esc_html( $text ) );
}

/**
 * Print a button link, if it has a text.
 *
 * @param string $label Text.
 * @param string $url   Link.
 * @param string $class CSS class.
 * @param string $attr  "bounce" and other entrance animations.
 */
function furnishow_button( $label, $url, $class = 'button', $attr = '' ) {
	if ( '' === $label ) {
		return;
	}
	printf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( $class ),
		esc_url( furnishow_url( $url ) ),
		$attr ? ' data-animate="' . esc_attr( $attr ) . '"' : '',
		esc_html( $label )
	);
}

/**
 * Print an inline icon.
 *
 * @param string $name Icon name.
 */
function furnishow_icon( $name ) {
	// Path data only. Icons in $filled are solid, the others are outlines.
	$icons  = array(
		'search'    => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/>',
		'cart'      => '<path d="M3 3h3M4 8l1 8h11l4-8zM4 8h16"/><circle cx="6.5" cy="20" r="1"/><circle cx="14.5" cy="20" r="1"/>',
		'heart'     => '<path d="M12 20.5 4 12.6a5 5 0 0 1 7-7l1 1 1-1a5 5 0 0 1 7 7z"/>',
		'close'     => '<path d="m4 4 16 16M20 4 4 20"/>',
		'menu'      => '<path d="M3 5h18M3 12h18M3 19h18"/>',
		'left'      => '<path d="M22 12H2m4-3-4 3 4 3"/>',
		'right'     => '<path d="M2 12h20m-4-3 4 3-4 3"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'room'      => '<path d="M4 4h16v16H4zM4 9h3M4 14h3M9 4v3M14 4v3"/>',
		'comfort'   => '<path d="M5 11V8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3M3 11a2 2 0 0 1 4 0v2h10v-2a2 2 0 0 1 4 0v6H3zM6 17v2M18 17v2"/>',
		'spark'     => '<path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6 5.6 18.4"/>',
		'detail'    => '<circle cx="10" cy="10" r="6"/><path d="m14.5 14.5 6 6M10 7.5v5M7.5 10h5"/>',
		'styling'   => '<path d="m4 20 1.5-5.5L16 4a2 2 0 0 1 3 0l1 1a2 2 0 0 1 0 3L9.5 18.5zM14.5 5.5l4 4"/>',
		'showroom'  => '<path d="M6 10v10h12V10M4 10l2-6h12l2 6zM9.5 20v-6h5v6"/>',
		'custom'    => '<path d="M4 6h16M4 12h16M4 18h16"/><circle cx="9" cy="6" r="1.5"/><circle cx="15.5" cy="12" r="1.5"/><circle cx="10.5" cy="18" r="1.5"/>',
		'delivery'  => '<path d="M2 6h13v11H2zM15 10h4l3 4v3h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
		'pin'       => '<path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
		'phone'     => '<path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.3 1z"/>',
		'star'      => '<path d="m12 2 2.6 6.4L21 11l-6.4 2.6L12 20l-2.6-6.4L3 11l6.4-2.6z"/>',
		'facebook'  => '<path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.5V11H7v4h2.5v7h4v-7h3l.6-4h-3.6V9c0-.6.3-1 .5-1z"/>',
		'pinterest' => '<path d="M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.2-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.4 1.8-2.4.9 0 1.3.6 1.3 1.4 0 .9-.5 2.2-.8 3.4-.2 1 .5 1.8 1.5 1.8 1.8 0 3.1-1.9 3.1-4.6 0-2.4-1.7-4.1-4.2-4.1a4.3 4.3 0 0 0-4.5 4.3c0 .9.3 1.8.8 2.3l-.3 1.3c-.1.2-.2.3-.4.2-1.2-.6-2-2.4-2-3.8 0-3.1 2.3-6 6.6-6 3.4 0 6.1 2.5 6.1 5.7 0 3.4-2.2 6.2-5.2 6.2-1 0-2-.5-2.3-1.2l-.6 2.4c-.2.9-.8 1.9-1.2 2.6A10 10 0 1 0 12 2z"/>',
		'whatsapp'  => '<path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.7 14c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1a17 17 0 0 1-1.7-.6c-3-1.3-5-4.3-5.1-4.5-.1-.2-1.2-1.6-1.2-3.1s.8-2.2 1.1-2.5c.3-.3.6-.4.8-.4h.6c.2 0 .4 0 .7.5l.9 2.1c.1.2.1.3 0 .5l-.8 1.1c-.2.2-.3.3-.1.6.1.3.7 1.2 1.6 2 1.1 1 2 1.3 2.3 1.4.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.6-.1l2 .9c.3.2.5.2.6.4 0 .1 0 .7-.1 1.5z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r=".6"/>',
	);
	$filled = array( 'pin', 'phone', 'star', 'facebook', 'pinterest', 'whatsapp' );

	printf(
		'<svg class="icon%1$s" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">%2$s</svg>',
		in_array( $name, $filled, true ) ? ' icon--filled' : '',
		$icons[ $name ] ?? '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup above.
	);
}

/**
 * Print the logo: the one set in the Customizer, or the one that ships with the theme.
 *
 * @param bool $light Use the light version, for dark backgrounds.
 */
function furnishow_site_brand( $light = false ) {
	if ( ! $light && has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	$src = $light ? furnishow_image_url( furnishow_setting( 'footer_logo' ), 'medium' ) : '';
	if ( ! $src ) {
		$src = get_template_directory_uri() . '/assets/images/logo-' . ( $light ? 'light' : 'dark' ) . '.webp';
	}

	printf(
		'<a class="site-brand" href="%1$s" rel="home"><img src="%2$s" alt="%3$s" width="132" height="24"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( $src ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/**
 * Print the social links from the settings.
 */
function furnishow_social_links() {
	echo '<ul class="social">';
	foreach ( array( 'facebook', 'instagram', 'pinterest' ) as $network ) {
		$url = furnishow_setting( $network );
		if ( $url ) {
			printf( '<li><a href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">', esc_url( $url ), esc_attr( ucfirst( $network ) ) );
			furnishow_icon( $network );
			echo '</a></li>';
		}
	}
	echo '</ul>';
}

/**
 * Get a tel: link for the phone number in the settings.
 *
 * @return string
 */
function furnishow_phone_url() {
	return 'tel:' . preg_replace( '/[^+0-9]/', '', furnishow_setting( 'phone' ) );
}

/**
 * Get a WhatsApp chat link, or an empty string when no number is set.
 *
 * @param string $message Message to start with.
 * @return string
 */
function furnishow_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/[^0-9]/', '', furnishow_setting( 'whatsapp' ) );
	if ( ! $number ) {
		return '';
	}
	return 'https://wa.me/' . $number . ( $message ? '?text=' . rawurlencode( $message ) : '' );
}

/**
 * Print the large header at the top of a page.
 *
 * @param string $title Title.
 * @param string $image Image field value.
 */
function furnishow_page_banner( $title, $image ) {
	?>
	<header class="page-banner">
		<?php
		furnishow_image(
			$image,
			'full',
			array(
				'class'         => 'page-banner__image',
				'loading'       => false,
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="container">
			<h1><?php echo esc_html( $title ); ?></h1>
			<p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'furnishow' ); ?></a> <span aria-hidden="true">&rsaquo;</span> <?php echo esc_html( $title ); ?></p>
		</div>
	</header>
	<?php
}

/**
 * Print the date and categories of the current post.
 */
function furnishow_post_meta() {
	printf(
		'<p class="entry__meta"><time datetime="%1$s">%2$s</time> %3$s</p>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		wp_kses_post( get_the_category_list( ' ' ) )
	);
}

/**
 * Print the products chosen in a section.
 *
 * @param array $section Section values with source, limit and products.
 * @param int   $columns Number of columns.
 * @param bool  $slider  Whether the list is a slider track.
 */
function furnishow_section_products( $section, $columns, $slider = false ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		if ( current_user_can( 'edit_pages' ) ) {
			echo '<p>' . esc_html__( 'Activate WooCommerce to show products here.', 'furnishow' ) . '</p>';
		}
		return;
	}

	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, (int) $section['limit'] ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'tax_query'           => WC()->query->get_tax_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Hides products excluded from the catalogue.
	);

	switch ( $section['source'] ) {
		case 'picked':
			$slugs = array_filter( wp_list_pluck( $section['products'], 'product' ) );
			if ( ! $slugs ) {
				return;
			}
			$args['post_name__in']  = $slugs;
			$args['orderby']        = 'post_name__in';
			$args['posts_per_page'] = count( $slugs );
			break;
		case 'featured':
			$args['post__in'] = array_merge( array( 0 ), wc_get_featured_product_ids() );
			break;
		case 'sale':
			$args['post__in'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
			break;
		case 'popular':
			$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- WooCommerce sorts the same way.
			$args['orderby']  = 'meta_value_num';
			break;
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return;
	}

	printf( '<ul class="products columns-%1$d"%2$s>', (int) $columns, $slider ? ' data-track tabindex="0"' : '' );
	while ( $query->have_posts() ) {
		$query->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	wp_reset_postdata();
}
