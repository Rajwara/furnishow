<?php
/**
 * Enquiries: the built-in forms save each message in the admin and send an email.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the forms and their fields. Every field is required.
 *
 * @return array
 */
function furnishow_enquiry_forms() {
	return array(
		'enquiry'    => array(
			'label'  => __( 'Enquiry', 'furnishow' ),
			'fields' => array( 'name', 'email', 'interest' ),
		),
		'contact'    => array(
			'label'  => __( 'Contact message', 'furnishow' ),
			'fields' => array( 'name', 'email', 'subject', 'message' ),
		),
		'newsletter' => array(
			'label'  => __( 'Newsletter signup', 'furnishow' ),
			'fields' => array( 'email' ),
		),
	);
}

/**
 * Register the private Enquiries list. Only administrators can see it.
 */
function furnishow_register_enquiries() {
	register_post_type(
		'furnishow_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'furnishow' ),
				'singular_name' => __( 'Enquiry', 'furnishow' ),
				'edit_item'     => __( 'Enquiry', 'furnishow' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'furnishow',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'furnishow_enquiry',
			'capabilities'    => array_fill_keys(
				array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'delete_posts', 'publish_posts', 'read_private_posts' ),
				'manage_options'
			) + array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => false,
		)
	);
}
add_action( 'init', 'furnishow_register_enquiries' );

/**
 * Print the hidden fields every form needs.
 *
 * There is no nonce, because page caches would serve expired ones to visitors.
 * "website" is a trap that people do not see and bots fill in.
 *
 * @param string $form Form key.
 */
function furnishow_enquiry_hidden_fields( $form ) {
	?>
	<input type="hidden" name="action" value="furnishow_enquiry">
	<input type="hidden" name="form" value="<?php echo esc_attr( $form ); ?>">
	<div class="form-trap" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
	<?php
}

/**
 * Save and email a submitted form.
 */
function furnishow_handle_enquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Public form, see furnishow_enquiry_hidden_fields().
	$form  = furnishow_enquiry_forms()[ sanitize_key( $_POST['form'] ?? '' ) ] ?? null;
	$thank = __( 'Thank you! Our team will be in touch soon.', 'furnishow' );

	if ( ! $form ) {
		wp_send_json_error( __( 'Something went wrong. Please reload the page and try again.', 'furnishow' ), 400 );
	}
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success( $thank );
	}

	$values = array();
	foreach ( $form['fields'] as $field ) {
		$raw   = isset( $_POST[ $field ] ) && is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cleaned on the next line.
		$value = 'message' === $field ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		$value = mb_substr( $value, 0, 'message' === $field ? 5000 : 200 );

		if ( '' === $value ) {
			wp_send_json_error( __( 'Please fill in all fields.', 'furnishow' ), 400 );
		}
		if ( 'email' === $field && ! is_email( $value ) ) {
			wp_send_json_error( __( 'Please enter a valid email address.', 'furnishow' ), 400 );
		}
		$values[ $field ] = $value;
	}
	// phpcs:enable

	// At most 5 messages from one address in 10 minutes.
	$limit_key = 'furnishow_enq_' . md5( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
	$count     = (int) get_transient( $limit_key );
	if ( $count >= 5 ) {
		wp_send_json_error( __( 'Too many messages. Please try again in a few minutes, or call us.', 'furnishow' ), 429 );
	}
	set_transient( $limit_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$lines = array();
	foreach ( $values as $field => $value ) {
		$lines[] = ucfirst( $field ) . ': ' . $value;
	}
	$body  = implode( "\n", $lines );
	$title = $form['label'] . ': ' . ( $values['name'] ?? $values['email'] );

	$saved = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'furnishow_enquiry',
				'post_status'  => 'private',
				'post_title'   => $title,
				'post_content' => esc_html( $body ),
			)
		)
	);

	$recipient = furnishow_setting( 'enquiry_email' );
	$sent      = wp_mail( is_email( $recipient ) ? $recipient : get_option( 'admin_email' ), $title, $body, array( 'Reply-To: ' . $values['email'] ) );

	if ( ! $saved && ! $sent ) {
		wp_send_json_error( __( 'Your message could not be sent. Please call us.', 'furnishow' ), 500 );
	}
	wp_send_json_success( $thank );
}
add_action( 'wp_ajax_furnishow_enquiry', 'furnishow_handle_enquiry' );
add_action( 'wp_ajax_nopriv_furnishow_enquiry', 'furnishow_handle_enquiry' );
