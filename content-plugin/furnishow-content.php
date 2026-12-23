<?php
/**
 * Plugin Name: Furnishow Content
 * Description: Fills a new site with the Furnishow products, 3D models, pictures, videos, blog posts, pages and menu. Go to Tools > Furnishow Content. Delete this plugin afterwards.
 * Version: 1.0.1
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the content from content.json.
 *
 * @return array
 */
function furnishow_content_data() {
	return json_decode( file_get_contents( __DIR__ . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
}

/**
 * Get the import steps in order. Each step is one item, so that no request takes long.
 *
 * @param array $data Content.
 * @return array[] Function suffix and item.
 */
function furnishow_content_steps( $data ) {
	$steps = array( array( 'start', null ) );
	foreach ( array( 'media', 'categories', 'products', 'posts', 'pages' ) as $type ) {
		// Products and posts are stored newest first, so add the oldest first.
		foreach ( 'products' === $type ? array_reverse( $data[ $type ] ) : $data[ $type ] as $item ) {
			$steps[] = array( $type, $item );
		}
	}
	$steps[] = array( 'finish', $data );
	return $steps;
}

/**
 * Find what is still missing before the import can run.
 *
 * @return string Message, or empty string when ready.
 */
function furnishow_content_problem() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return 'Please install and activate WooCommerce first.';
	}
	if ( ! function_exists( 'furnishow_page_layouts' ) || ! defined( 'FURNISHOW_PRODUCT_META' ) ) {
		return 'Please install and activate the Furnishow theme (version 1.1 or later) first.';
	}
	return '';
}

/**
 * Add the screen under Tools.
 */
function furnishow_content_menu() {
	add_management_page( 'Furnishow Content', 'Furnishow Content', 'manage_options', 'furnishow-content', 'furnishow_content_screen' );
}
add_action( 'admin_menu', 'furnishow_content_menu' );

/**
 * Print the screen.
 */
function furnishow_content_screen() {
	$data    = furnishow_content_data();
	$problem = furnishow_content_problem();
	?>
	<div class="wrap">
		<h1>Furnishow Content</h1>
		<p>
			<?php
			printf(
				'This adds %1$d products, %2$d categories, %3$d pictures, 3D models and videos, %4$d blog posts, all pages and the menu.',
				count( $data['products'] ),
				count( $data['categories'] ),
				count( $data['media'] ),
				count( $data['posts'] )
			);
			?>
			<br>Things that already exist are kept as they are, so you can safely run it again if it stops.
		</p>
		<?php if ( $problem ) : ?>
			<div class="notice notice-error inline"><p><?php echo esc_html( $problem ); ?></p></div>
		<?php else : ?>
			<p><button class="button button-primary button-hero" id="fsc-start">Add the content</button></p>
			<progress id="fsc-progress" value="0" max="<?php echo count( furnishow_content_steps( $data ) ); ?>" style="width:100%;max-width:600px" hidden></progress>
			<p id="fsc-status" role="status"></p>
			<script>
				// Kept between clicks, so that the button continues where it stopped.
				let step = 0;
				document.getElementById( 'fsc-start' ).addEventListener( 'click', async ( event ) => {
					const button = event.target;
					const bar = document.getElementById( 'fsc-progress' );
					const status = document.getElementById( 'fsc-status' );
					button.disabled = true;
					bar.hidden = false;
					status.textContent = 'Working. Keep this page open.';
					for ( ; step < bar.max; step++ ) {
						let result;
						let problem = '';
						// A local server may drop out for a moment, so try again after 2, 4, 6 and 8 seconds.
						for ( let attempt = 0; attempt < 5 && ! result?.success; attempt++ ) {
							if ( attempt ) {
								status.textContent = 'Step ' + ( step + 1 ) + ' failed (' + problem + '). Trying again...';
								await new Promise( ( resolve ) => setTimeout( resolve, attempt * 2000 ) );
							}
							problem = 'no connection to the server';
							try {
								const body = new URLSearchParams( { action: 'furnishow_content', step, _ajax_nonce: <?php echo wp_json_encode( wp_create_nonce( 'furnishow_content' ) ); ?> } );
								const response = await fetch( ajaxurl, { method: 'POST', body } );
								problem = 'server error ' + response.status;
								result = await response.json();
								problem = result?.data || problem;
							} catch ( error ) {
								result = null;
							}
						}
						if ( ! result?.success ) {
							status.textContent = 'Stopped at step ' + ( step + 1 ) + ': ' + problem + '. Press the button to continue.';
							button.disabled = false;
							return;
						}
						bar.value = step + 1;
						status.textContent = result.data;
					}
					status.textContent = 'Done. You can delete this plugin now, the content stays. New shops are hidden from visitors until you choose Live under WooCommerce > Settings > Site visibility.';
				} );
			</script>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Run one step.
 */
function furnishow_content_run_step() {
	check_ajax_referer( 'furnishow_content' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'You are not allowed to do this.', 403 );
	}
	$problem = furnishow_content_problem();
	if ( $problem ) {
		wp_send_json_error( $problem );
	}

	$steps = furnishow_content_steps( furnishow_content_data() );
	$step  = isset( $_POST['step'] ) ? absint( $_POST['step'] ) : 0;
	if ( ! isset( $steps[ $step ] ) ) {
		wp_send_json_error( 'Unknown step.' );
	}

	list( $type, $item ) = $steps[ $step ];
	$result              = call_user_func( 'furnishow_content_add_' . $type, $item );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( $result->get_error_message() );
	}
	wp_send_json_success( $result );
}
add_action( 'wp_ajax_furnishow_content', 'furnishow_content_run_step' );

/**
 * Prepare the shop. A shop without products gets the Furnishow currency and grid; others keep their settings.
 *
 * @return string
 */
function furnishow_content_add_start() {
	if ( ! array_sum( (array) wp_count_posts( 'product' ) ) ) {
		update_option( 'woocommerce_currency', 'PKR' );
		update_option( 'woocommerce_currency_pos', 'left_space' );
		update_option( 'woocommerce_price_num_decimals', 0 );
		update_option( 'woocommerce_catalog_columns', 5 );
		update_option( 'woocommerce_catalog_rows', 3 );
	}
	return 'Shop prepared';
}

/**
 * Find a media file by its path in the uploads folder.
 *
 * @param string $path Path.
 * @return int Attachment ID or 0.
 */
function furnishow_content_media_id( $path ) {
	return attachment_url_to_postid( wp_get_upload_dir()['baseurl'] . '/' . $path );
}

/**
 * Find a post by its slug. get_page_by_path() is not used, because it also returns pictures with that slug.
 *
 * @param string $slug Slug.
 * @param string $type Post type.
 * @return WP_Post|null
 */
function furnishow_content_find( $slug, $type ) {
	$posts = get_posts(
		array(
			'name'        => $slug,
			'post_type'   => $type,
			'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ),
			'numberposts' => 1,
		)
	);
	return $posts ? $posts[0] : null;
}

/**
 * Copy a media file to the same place in the uploads folder and add it to the media library.
 *
 * @param string $path Path.
 * @return string|WP_Error
 */
function furnishow_content_add_media( $path ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$id = furnishow_content_media_id( $path );
	if ( $id ) {
		// Finish the picture sizes if an earlier run was cut off.
		if ( wp_attachment_is_image( $id ) ) {
			wp_update_image_subsizes( $id );
		}
		return 'Kept ' . basename( $path );
	}

	require_once ABSPATH . 'wp-admin/includes/media.php';

	$target = wp_get_upload_dir()['basedir'] . '/' . $path;
	if ( ! file_exists( $target ) && ( ! wp_mkdir_p( dirname( $target ) ) || ! copy( __DIR__ . '/media/' . $path, $target ) ) ) {
		return new WP_Error( 'copy', 'Could not copy ' . $path );
	}

	$id = wp_insert_attachment(
		array(
			'post_title'     => str_replace( '-', ' ', pathinfo( $path, PATHINFO_FILENAME ) ),
			'post_name'      => 'media-' . pathinfo( $path, PATHINFO_FILENAME ),
			'post_mime_type' => wp_check_filetype( $path )['type'],
			'post_status'    => 'inherit',
		),
		$target,
		0,
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $target ) );
	return 'Added ' . basename( $path );
}

/**
 * Add a product category with its picture.
 *
 * @param array $item Category.
 * @return string|WP_Error
 */
function furnishow_content_add_categories( $item ) {
	$term = get_term_by( 'slug', $item['slug'], 'product_cat' );
	if ( $term ) {
		$term_id = $term->term_id;
	} else {
		$new = wp_insert_term( $item['name'], 'product_cat', array( 'slug' => $item['slug'] ) );
		if ( is_wp_error( $new ) ) {
			return $new;
		}
		$term_id = $new['term_id'];
	}

	if ( ! get_term_meta( $term_id, 'thumbnail_id', true ) ) {
		update_term_meta( $term_id, 'thumbnail_id', furnishow_content_media_id( $item['image'] ) );
		furnishow_forget_category_image( $term_id );
	}
	return 'Category ' . $item['name'];
}

/**
 * Add a product. An existing product only gets its missing 3D model and detail tabs.
 *
 * @param array $item Product.
 * @return string
 */
function furnishow_content_add_products( $item ) {
	$post       = furnishow_content_find( $item['slug'], 'product' );
	$product_id = $post ? $post->ID : 0;

	if ( ! $product_id ) {
		$images   = array_map( 'furnishow_content_media_id', $item['images'] );
		$category = array();
		foreach ( $item['categories'] as $slug ) {
			$category[] = get_term_by( 'slug', $slug, 'product_cat' )->term_id;
		}

		$product = new WC_Product_Simple();
		$product->set_name( $item['name'] );
		$product->set_slug( $item['slug'] );
		if ( $item['sku'] && ! wc_get_product_id_by_sku( $item['sku'] ) ) {
			$product->set_sku( $item['sku'] );
		}
		$product->set_regular_price( $item['regular_price'] );
		$product->set_sale_price( $item['sale_price'] );
		$product->set_description( $item['description'] );
		$product->set_short_description( $item['short_description'] );
		$product->set_stock_status( $item['in_stock'] ? 'instock' : 'outofstock' );
		$product->set_category_ids( $category );
		$product->set_image_id( array_shift( $images ) );
		$product->set_gallery_image_ids( $images );
		$product_id = $product->save();
		wp_set_object_terms( $product_id, $item['tags'], 'product_tag' );
	}

	$values = furnishow_product_values( $product_id );
	if ( ! $values['model'] && $item['model'] ) {
		$values['model'] = wp_get_attachment_url( furnishow_content_media_id( $item['model'] ) );
	}
	if ( ! $values['details'] ) {
		$values['details'] = $item['details'];
	}
	update_post_meta( $product_id, FURNISHOW_PRODUCT_META, wp_slash( $values ) );
	return 'Product ' . $item['name'];
}

/**
 * Add a blog post.
 *
 * @param array $item Post.
 * @return string|WP_Error
 */
function furnishow_content_add_posts( $item ) {
	if ( furnishow_content_find( $item['slug'], 'post' ) ) {
		return 'Kept ' . $item['title'];
	}

	require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_title'    => $item['title'],
				'post_name'     => $item['slug'],
				'post_date'     => $item['date'],
				'post_content'  => $item['content'],
				'post_status'   => 'publish',
				'post_category' => array_map( 'wp_create_category', $item['categories'] ),
				'tags_input'    => $item['tags'],
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	set_post_thumbnail( $id, furnishow_content_media_id( $item['image'] ) );
	return 'Post ' . $item['title'];
}

/**
 * Add a page.
 *
 * @param array $item Page with title, slug and content, or with title, slug and template.
 * @return string|WP_Error
 */
function furnishow_content_add_pages( $item ) {
	$page = furnishow_content_find( $item['slug'], 'page' );

	// WordPress and WooCommerce create unused drafts such as Privacy Policy. Those may be replaced.
	if ( $page && 'draft' !== $page->post_status ) {
		return 'Kept ' . $item['title'];
	}

	$id = wp_insert_post(
		wp_slash(
			array(
				'ID'           => $page ? $page->ID : 0,
				'post_type'    => 'page',
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_content' => $item['content'] ?? '',
				'post_status'  => 'publish',
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	if ( isset( $item['template'] ) ) {
		update_post_meta( $id, '_wp_page_template', $item['template'] );
	}
	return 'Page ' . $item['title'];
}

/**
 * Add the pages with sections, the home page setting and the menu.
 *
 * @param array $data All content.
 * @return string|WP_Error
 */
function furnishow_content_add_finish( $data ) {
	$titles = array(
		'home'        => 'Home',
		'about-us'    => 'About Us',
		'coming-soon' => 'Coming Soon',
		'faqs'        => 'FAQs',
	);
	foreach ( furnishow_page_layouts() as $template => $layout ) {
		$slug   = $layout['slug'];
		$result = furnishow_content_add_pages(
			array(
				'title'    => $titles[ $slug ] ?? ucwords( str_replace( '-', ' ', $slug ) ),
				'slug'     => $slug,
				'template' => $template,
			)
		);
		if ( is_wp_error( $result ) ) {
			return $result;
		}
	}

	$page_id = function ( $slug ) {
		$page = furnishow_content_find( $slug, 'page' );
		return $page ? $page->ID : 0;
	};

	if ( 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id( 'home' ) );
		update_option( 'page_for_posts', $page_id( 'blog' ) );
	}
	if ( ! get_option( 'woocommerce_terms_page_id' ) ) {
		update_option( 'woocommerce_terms_page_id', $page_id( 'terms-and-conditions' ) );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	}
	flush_rewrite_rules();

	if ( ! has_nav_menu( 'primary' ) ) {
		$menu = wp_get_nav_menu_object( 'Furnishow Menu' );
		if ( $menu ) {
			wp_delete_nav_menu( $menu );
		}
		$menu = wp_create_nav_menu( 'Furnishow Menu' );
		$add  = function ( $title, $type, $object, $id, $parent = 0 ) use ( $menu ) {
			return wp_update_nav_menu_item(
				$menu,
				0,
				array(
					'menu-item-title'     => $title,
					'menu-item-type'      => $type,
					'menu-item-object'    => $object,
					'menu-item-object-id' => $id,
					'menu-item-url'       => 'custom' === $type ? '#' : '',
					'menu-item-parent-id' => $parent,
					'menu-item-status'    => 'publish',
				)
			);
		};
		$add( 'Home', 'post_type', 'page', (int) get_option( 'page_on_front' ) );
		$add( 'About Us', 'post_type', 'page', $page_id( 'about-us' ) );
		$add( 'Shop', 'post_type', 'page', wc_get_page_id( 'shop' ) );
		$parent = $add( 'Categories', 'custom', 'custom', 0 );
		foreach ( $data['categories'] as $category ) {
			$add( $category['name'], 'taxonomy', 'product_cat', get_term_by( 'slug', $category['slug'], 'product_cat' )->term_id, $parent );
		}
		$add( 'Contact', 'post_type', 'page', $page_id( 'contact' ) );
		set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu ) + get_theme_mod( 'nav_menu_locations', array() ) );
	}
	return 'Pages and menu ready';
}
