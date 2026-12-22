<?php
/**
 * Extra product content: a 3D model and the detail tabs (dimensions, material, delivery).
 * Edited in the "Furnishow" box on the product screen.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

const FURNISHOW_PRODUCT_META = '_furnishow_product';

/**
 * Get the product fields.
 *
 * @return array
 */
function furnishow_product_schema() {
	return array(
		'model'   => furnishow_field( 'model', __( '3D model (.glb file)', 'furnishow' ), '', array( 'help' => __( 'Shown as the first picture, with a "View in 3D" button. Leave empty for no 3D view.', 'furnishow' ) ) ),
		'details' => furnishow_field(
			'repeater',
			__( 'Detail tabs', 'furnishow' ),
			array(),
			array(
				'add'    => __( 'Add tab', 'furnishow' ),
				'fields' => array(
					'title' => furnishow_field( 'text', __( 'Title, for example Dimensions', 'furnishow' ) ),
					'text'  => furnishow_field( 'textarea', __( 'Text', 'furnishow' ), '', array( 'rows' => 6 ) ),
				),
			)
		),
	);
}

/**
 * Get the saved values of a product.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function furnishow_product_values( $product_id ) {
	return furnishow_field_values( furnishow_product_schema(), get_post_meta( $product_id, FURNISHOW_PRODUCT_META, true ) );
}

/**
 * Add the box to the product screen.
 */
function furnishow_add_product_box() {
	add_meta_box(
		'furnishow-product',
		__( 'Furnishow: 3D model and detail tabs', 'furnishow' ),
		function ( $post ) {
			wp_nonce_field( 'furnishow_product', 'furnishow_product_nonce' );
			furnishow_render_fields( furnishow_product_schema(), furnishow_product_values( $post->ID ), 'furnishow_product' );
		},
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_product', 'furnishow_add_product_box' );

/**
 * Load the field scripts on the product screen.
 */
function furnishow_enqueue_product_box_assets() {
	$screen = get_current_screen();
	if ( $screen && 'post' === $screen->base && 'product' === $screen->post_type ) {
		furnishow_enqueue_field_assets();
	}
}
add_action( 'admin_enqueue_scripts', 'furnishow_enqueue_product_box_assets' );

/**
 * Save the box.
 *
 * @param int $post_id Product ID.
 */
function furnishow_save_product_box( $post_id ) {
	if (
		! isset( $_POST['furnishow_product_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['furnishow_product_nonce'] ), 'furnishow_product' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cleaned field by field below.
	$raw = isset( $_POST['furnishow_product'] ) ? wp_unslash( $_POST['furnishow_product'] ) : array();
	update_post_meta( $post_id, FURNISHOW_PRODUCT_META, wp_slash( furnishow_sanitize_fields( furnishow_product_schema(), $raw ) ) );
}
add_action( 'save_post_product', 'furnishow_save_product_box' );

/**
 * Allow .glb files in the media library.
 *
 * @param array $mimes Allowed types.
 * @return array
 */
function furnishow_allow_glb( $mimes ) {
	$mimes['glb'] = 'model/gltf-binary';
	return $mimes;
}
add_filter( 'upload_mimes', 'furnishow_allow_glb' );

/**
 * Accept .glb uploads. WordPress cannot recognise the format itself, so check its signature.
 *
 * @param array  $data     Detected ext and type.
 * @param string $file     Path of the uploaded file.
 * @param string $filename File name.
 * @return array
 */
function furnishow_check_glb( $data, $file, $filename ) {
	if ( ! $data['type'] && 'glb' === strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) && 'glTF' === file_get_contents( $file, false, null, 0, 4 ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		$data['ext']  = 'glb';
		$data['type'] = 'model/gltf-binary';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'furnishow_check_glb', 10, 3 );

/**
 * Get the 3D model of the product being viewed.
 *
 * @return string URL or empty string.
 */
function furnishow_current_model() {
	return is_product() ? furnishow_url( furnishow_product_values( get_queried_object_id() )['model'] ) : '';
}

/**
 * Add the 3D model to the gallery. It comes last in the HTML, because the WooCommerce lightbox counts
 * the elements before a picture. The stylesheet shows it first.
 */
function furnishow_gallery_model() {
	$model = furnishow_current_model();
	if ( ! $model ) {
		return;
	}
	printf(
		'<div class="product-3d"><model-viewer src="%1$s" alt="%2$s" auto-rotate interaction-prompt="none" disable-zoom disable-pan></model-viewer><button type="button" class="button button--small" data-dialog="model-dialog">%3$s</button></div>',
		esc_url( $model ),
		/* translators: %s: product name. */
		esc_attr( sprintf( __( '3D model of %s', 'furnishow' ), get_the_title() ) ),
		esc_html__( 'View in 3D', 'furnishow' )
	);
}
add_action( 'woocommerce_product_thumbnails', 'furnishow_gallery_model', 30 );

/**
 * Print the full screen 3D viewer and load its script, only on products with a model.
 */
function furnishow_model_dialog() {
	$model = furnishow_current_model();
	if ( ! $model ) {
		return;
	}
	?>
	<dialog id="model-dialog" class="panel model-dialog" aria-label="<?php esc_attr_e( '3D view', 'furnishow' ); ?>">
		<button class="icon-button" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'furnishow' ); ?>"><?php furnishow_icon( 'close' ); ?></button>
		<model-viewer src="<?php echo esc_url( $model ); ?>" loading="lazy" camera-controls auto-rotate ar shadow-intensity="1" touch-action="none"></model-viewer>
		<p><?php esc_html_e( 'Drag to turn, scroll or pinch to zoom', 'furnishow' ); ?></p>
	</dialog>
	<script>self.ModelViewerElement = { dracoDecoderLocation: <?php echo wp_json_encode( get_template_directory_uri() . '/assets/js/lib/draco/' ); ?> };</script>
	<script type="module" src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/lib/model-viewer.min.js?ver=4.4.0' ); ?>"></script><?php // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- Needs type="module". ?>
	<?php
}
add_action( 'wp_footer', 'furnishow_model_dialog' );

/**
 * Print the detail tabs.
 */
function furnishow_product_details() {
	$details = furnishow_product_values( get_the_ID() )['details'];
	if ( ! $details ) {
		return;
	}

	echo '<div class="product-details">';
	foreach ( $details as $index => $detail ) {
		printf(
			'<details%1$s><summary>%2$s</summary><div>%3$s</div></details>',
			0 === $index ? ' open' : '',
			esc_html( $detail['title'] ),
			wp_kses_post( wpautop( esc_html( $detail['text'] ) ) )
		);
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'furnishow_product_details', 45 );
