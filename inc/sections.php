<?php
/**
 * Section pages: template choice, edit screen, saving and output.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

const FURNISHOW_SECTIONS_META = '_furnishow_sections';

/**
 * Get the layout chosen for a page.
 *
 * @param int $post_id Page ID.
 * @return array|null
 */
function furnishow_get_layout( $post_id ) {
	return furnishow_page_layouts()[ get_post_meta( $post_id, '_wp_page_template', true ) ] ?? null;
}

/**
 * Get the sections of a page in display order, with their values.
 *
 * @param int $post_id Page ID.
 * @return array Section key => array( type, label, fields, values, enabled ).
 */
function furnishow_get_sections( $post_id ) {
	$layout = furnishow_get_layout( $post_id );
	if ( ! $layout ) {
		return array();
	}

	$saved = get_post_meta( $post_id, FURNISHOW_SECTIONS_META, true );
	$saved = is_array( $saved ) ? array_intersect_key( $saved, $layout['sections'] ) : array();
	$types = furnishow_section_types();

	$sections = array();
	// Saved order first, then sections that were never saved.
	foreach ( array_keys( $saved + $layout['sections'] ) as $key ) {
		list( $type, $starting ) = $layout['sections'][ $key ];

		$sections[ $key ] = array(
			'type'    => $type,
			'label'   => $types[ $type ]['label'],
			'fields'  => $types[ $type ]['fields'],
			'values'  => furnishow_field_values( $types[ $type ]['fields'], $saved[ $key ]['values'] ?? $starting ),
			'enabled' => $saved[ $key ]['enabled'] ?? true,
		);
	}

	return $sections;
}

/**
 * Print all visible sections of a page.
 *
 * @param int $post_id Page ID.
 */
function furnishow_render_sections( $post_id ) {
	foreach ( furnishow_get_sections( $post_id ) as $section ) {
		if ( $section['enabled'] ) {
			get_template_part( 'template-parts/sections/' . $section['type'], null, $section['values'] );
		}
	}
}

/**
 * Offer the layouts in the Template box of the page editor.
 *
 * @param array $templates Template name => label.
 * @return array
 */
function furnishow_page_templates( $templates ) {
	return $templates + wp_list_pluck( furnishow_page_layouts(), 'label' );
}
add_filter( 'theme_page_templates', 'furnishow_page_templates' );

/**
 * Draw pages that use a layout with sections.php.
 *
 * @param string $template Template path.
 * @return string
 */
function furnishow_template_include( $template ) {
	if ( is_page() && furnishow_get_layout( get_queried_object_id() ) && ! post_password_required() ) {
		return get_template_directory() . '/sections.php';
	}
	return $template;
}
add_filter( 'template_include', 'furnishow_template_include', 99 );

/**
 * Edit section pages in the classic screen, where the fields are the whole page.
 *
 * @param bool    $use_block_editor Whether to use the block editor.
 * @param WP_Post $post             Post being edited.
 * @return bool
 */
function furnishow_use_block_editor( $use_block_editor, $post ) {
	return furnishow_get_layout( $post->ID ) ? false : $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'furnishow_use_block_editor', 100, 2 );

/**
 * Add the sections box, and hide the content editor that section pages do not use.
 *
 * @param WP_Post $post Post being edited.
 */
function furnishow_add_sections_box( $post ) {
	if ( ! furnishow_get_layout( $post->ID ) ) {
		return;
	}

	remove_post_type_support( 'page', 'editor' );
	add_meta_box( 'furnishow-sections', __( 'Page sections', 'furnishow' ), 'furnishow_render_sections_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'furnishow_add_sections_box' );

/**
 * Load the field assets on the page edit screen.
 *
 * @param string $hook Current admin page.
 */
function furnishow_enqueue_sections_assets( $hook ) {
	if ( 'post.php' === $hook && furnishow_get_layout( get_the_ID() ) ) {
		furnishow_enqueue_field_assets();
	}
}
add_action( 'admin_enqueue_scripts', 'furnishow_enqueue_sections_assets' );

/**
 * Print the sections box.
 *
 * @param WP_Post $post Post being edited.
 */
function furnishow_render_sections_box( $post ) {
	wp_nonce_field( 'furnishow_sections_' . $post->ID, 'furnishow_sections_nonce' );
	echo '<p>' . esc_html__( 'Open a section to change its text, images and links. Use the arrows to move it, or untick Show to hide it. Then press Update.', 'furnishow' ) . '</p><div>';

	foreach ( furnishow_get_sections( $post->ID ) as $key => $section ) {
		$name = 'furnishow_sections[' . $key . ']';
		?>
		<details class="fsf-section">
			<summary>
				<span class="fsf-section__title"><?php echo esc_html( $section['label'] ); ?></span>
				<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( $section['enabled'] ); ?>> <?php esc_html_e( 'Show', 'furnishow' ); ?></label>
				<?php furnishow_render_move_buttons(); ?>
			</summary>
			<div class="fsf-section__body">
				<?php furnishow_render_fields( $section['fields'], $section['values'], $name . '[values]' ); ?>
			</div>
		</details>
		<?php
	}

	// PHP drops inputs over its max_input_vars limit. Without this last one, nothing is saved.
	echo '</div><input type="hidden" name="furnishow_sections_complete" value="1">';
}

/**
 * Save the sections box.
 *
 * @param int $post_id Page ID.
 */
function furnishow_save_sections( $post_id ) {
	$nonce = isset( $_POST['furnishow_sections_nonce'] ) ? sanitize_key( $_POST['furnishow_sections_nonce'] ) : '';

	if ( ! wp_verify_nonce( $nonce, 'furnishow_sections_' . $post_id ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	// The template may have just been changed: then the submitted fields belong to another layout.
	$layout = furnishow_get_layout( $post_id );
	if ( ! $layout || empty( $_POST['furnishow_sections_complete'] ) || ! isset( $_POST['furnishow_sections'] ) || ! is_array( $_POST['furnishow_sections'] ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cleaned field by field below.
	$submitted = wp_unslash( $_POST['furnishow_sections'] );
	$types     = furnishow_section_types();
	$clean     = array();

	foreach ( $submitted as $key => $section ) {
		if ( ! isset( $layout['sections'][ $key ] ) ) {
			continue;
		}
		$clean[ $key ] = array(
			'enabled' => ! empty( $section['enabled'] ),
			'values'  => furnishow_sanitize_fields( $types[ $layout['sections'][ $key ][0] ]['fields'], $section['values'] ?? array() ),
		);
	}

	update_post_meta( $post_id, FURNISHOW_SECTIONS_META, wp_slash( $clean ) );
}
add_action( 'save_post_page', 'furnishow_save_sections' );
