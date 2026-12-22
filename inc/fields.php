<?php
/**
 * Small field engine shared by page sections and theme settings.
 *
 * A schema is an array of key => field. A field has a type, a label and a default.
 * Types: text, textarea, url, number, date, checkbox, select, image, video, model, product, repeater.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the default value of a field.
 *
 * @param array $field Field definition.
 * @return mixed
 */
function furnishow_field_default( $field ) {
	return $field['default'] ?? ( 'repeater' === $field['type'] ? array() : '' );
}

/**
 * Fill saved values with defaults for fields that were never saved.
 *
 * @param array $schema Field definitions.
 * @param mixed $saved  Saved values.
 * @return array
 */
function furnishow_field_values( $schema, $saved ) {
	$saved  = is_array( $saved ) ? $saved : array();
	$values = array();

	foreach ( $schema as $key => $field ) {
		$value = $saved[ $key ] ?? furnishow_field_default( $field );

		if ( 'repeater' === $field['type'] ) {
			$rows = array();
			foreach ( (array) $value as $row ) {
				$rows[] = furnishow_field_values( $field['fields'], $row );
			}
			$value = $rows;
		}

		$values[ $key ] = $value;
	}

	return $values;
}

/**
 * Clean submitted values according to a schema.
 *
 * @param array $schema Field definitions.
 * @param mixed $raw    Unslashed submitted values.
 * @return array
 */
function furnishow_sanitize_fields( $schema, $raw ) {
	$raw   = is_array( $raw ) ? $raw : array();
	$clean = array();

	foreach ( $schema as $key => $field ) {
		if ( 'repeater' === $field['type'] ) {
			$clean[ $key ] = array();
			foreach ( isset( $raw[ $key ] ) && is_array( $raw[ $key ] ) ? $raw[ $key ] : array() as $row ) {
				$clean[ $key ][] = furnishow_sanitize_fields( $field['fields'], $row );
			}
			continue;
		}

		$value = isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ? (string) $raw[ $key ] : '';

		switch ( $field['type'] ) {
			case 'textarea':
				$clean[ $key ] = sanitize_textarea_field( $value );
				break;
			case 'url':
			case 'video':
			case 'model':
				$clean[ $key ] = sanitize_url( trim( $value ), array( 'http', 'https', 'tel', 'mailto' ) );
				break;
			case 'number':
				$clean[ $key ] = min( $field['max'] ?? PHP_INT_MAX, max( $field['min'] ?? 0, (int) $value ) );
				break;
			case 'checkbox':
				$clean[ $key ] = $value ? 1 : 0;
				break;
			case 'select':
				$clean[ $key ] = isset( $field['choices'][ $value ] ) ? $value : furnishow_field_default( $field );
				break;
			case 'image':
				// An attachment ID, or "theme:file.webp" for an image that ships with the theme.
				$clean[ $key ] = preg_match( '/^(\d+|theme:[a-z0-9-]+\.(webp|png))$/', $value ) ? $value : '';
				break;
			default:
				$clean[ $key ] = sanitize_text_field( $value );
		}
	}

	return $clean;
}

/**
 * Get all published products as slug => name, for the product picker.
 *
 * @return array
 */
function furnishow_product_choices() {
	static $choices = null;

	if ( null === $choices ) {
		$choices = array();
		if ( post_type_exists( 'product' ) ) {
			$products = get_posts(
				array(
					'post_type'              => 'product',
					'posts_per_page'         => 500,
					'orderby'                => 'title',
					'order'                  => 'ASC',
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);
			$choices  = wp_list_pluck( $products, 'post_title', 'post_name' );
		}
	}

	return $choices;
}

/**
 * Print all fields of a schema.
 *
 * @param array  $schema Field definitions.
 * @param array  $values Current values.
 * @param string $name   Base input name.
 */
function furnishow_render_fields( $schema, $values, $name ) {
	foreach ( $schema as $key => $field ) {
		furnishow_render_field( $field, $values[ $key ] ?? furnishow_field_default( $field ), $name . '[' . $key . ']' );
	}
}

/**
 * Print one field.
 *
 * @param array  $field Field definition.
 * @param mixed  $value Current value.
 * @param string $name  Input name.
 */
function furnishow_render_field( $field, $value, $name ) {
	$id   = 'f-' . trim( preg_replace( '/[^a-z0-9_]+/i', '-', $name ), '-' );
	$type = $field['type'];

	if ( 'repeater' === $type ) {
		furnishow_render_repeater( $field, $value, $name );
		return;
	}

	echo '<div class="fsf-field fsf-field--' . esc_attr( $type ) . '">';

	if ( 'checkbox' === $type ) {
		printf(
			'<label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label>',
			esc_attr( $name ),
			checked( $value, 1, false ),
			esc_html( $field['label'] )
		);
	} else {
		printf( '<label for="%1$s">%2$s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
	}

	switch ( $type ) {
		case 'checkbox':
			break;

		case 'textarea':
			printf( '<textarea id="%1$s" name="%2$s" rows="%3$d">%4$s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) ( $field['rows'] ?? 3 ), esc_textarea( $value ) );
			break;

		case 'select':
		case 'product':
			$choices = 'product' === $type ? array( '' => __( '— Choose a product —', 'furnishow' ) ) + furnishow_product_choices() : $field['choices'];
			// Keep a saved value visible even when the product no longer exists.
			if ( '' !== $value && ! isset( $choices[ $value ] ) ) {
				$choices[ $value ] = $value;
			}
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $choices as $choice => $label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $choice ), selected( (string) $value, (string) $choice, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;

		case 'image':
			$src = furnishow_image_url( $value, 'medium' );
			printf(
				'<div class="fsf-media"><input type="hidden" id="%1$s" name="%2$s" value="%3$s"><img src="%4$s" alt="" %5$s><p><button type="button" class="button fsf-pick" data-kind="image">%6$s</button> <button type="button" class="button-link-delete fsf-clear">%7$s</button></p></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_url( $src ),
				$src ? '' : 'hidden',
				esc_html__( 'Change image', 'furnishow' ),
				esc_html__( 'Remove', 'furnishow' )
			);
			break;

		case 'video':
		case 'model':
			printf(
				'<div class="fsf-media"><input type="text" id="%1$s" name="%2$s" value="%3$s"><button type="button" class="button fsf-pick" data-kind="%4$s">%5$s</button></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_attr( $type ),
				'video' === $type ? esc_html__( 'Choose video', 'furnishow' ) : esc_html__( 'Choose 3D model', 'furnishow' )
			);
			break;

		default:
			// "url" stays a text input, because links such as /shop/ are allowed.
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s">',
				in_array( $type, array( 'number', 'date' ), true ) ? esc_attr( $type ) : 'text',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
	}

	if ( ! empty( $field['help'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $field['help'] ) );
	}

	echo '</div>';
}

/**
 * Print a repeater with its rows and an empty template row.
 *
 * @param array  $field Field definition.
 * @param array  $rows  Current rows.
 * @param string $name  Input name.
 */
function furnishow_render_repeater( $field, $rows, $name ) {
	// Each nesting level needs its own placeholder, so that adding a row replaces only its own index.
	$token = '__row' . substr_count( $name, '__row' ) . '__';
	?>
	<fieldset class="fsf-repeater" data-token="<?php echo esc_attr( $token ); ?>">
		<legend><?php echo esc_html( $field['label'] ); ?></legend>
		<div class="fsf-rows">
			<?php
			foreach ( array_values( $rows ) as $index => $row ) {
				furnishow_render_repeater_row( $field, $row, $name . '[' . $index . ']' );
			}
			?>
		</div>
		<template><?php furnishow_render_repeater_row( $field, array_fill_keys( array_keys( $field['fields'] ), '' ), $name . '[' . $token . ']' ); ?></template>
		<button type="button" class="button fsf-add"><?php echo esc_html( $field['add'] ?? __( 'Add item', 'furnishow' ) ); ?></button>
	</fieldset>
	<?php
}

/**
 * Print one repeater row.
 *
 * @param array  $field  Repeater definition.
 * @param array  $values Row values.
 * @param string $name   Row input name.
 */
function furnishow_render_repeater_row( $field, $values, $name ) {
	?>
	<div class="fsf-row">
		<div class="fsf-row__tools"><?php furnishow_render_move_buttons(); ?><button type="button" class="button-link-delete fsf-remove"><?php esc_html_e( 'Delete', 'furnishow' ); ?></button></div>
		<div class="fsf-row__fields"><?php furnishow_render_fields( $field['fields'], $values, $name ); ?></div>
	</div>
	<?php
}

/**
 * Print the move up and move down buttons.
 */
function furnishow_render_move_buttons() {
	?>
	<button type="button" class="button-link fsf-move" data-move="up" aria-label="<?php esc_attr_e( 'Move up', 'furnishow' ); ?>">&#9650;</button>
	<button type="button" class="button-link fsf-move" data-move="down" aria-label="<?php esc_attr_e( 'Move down', 'furnishow' ); ?>">&#9660;</button>
	<?php
}

/**
 * Load the field scripts and styles in the admin.
 */
function furnishow_enqueue_field_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_media();
	wp_enqueue_style( 'furnishow-admin', $uri . '/assets/admin/admin.css', array(), furnishow_asset_version( 'assets/admin/admin.css' ) );
	wp_enqueue_script( 'furnishow-admin', $uri . '/assets/admin/admin.js', array( 'jquery' ), furnishow_asset_version( 'assets/admin/admin.js' ), true );
}
