<?php
/**
 * Newsletter form in the footer.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

$furnishow_shortcode = furnishow_setting( 'newsletter_form' );
if ( ! $furnishow_shortcode && shortcode_exists( 'mc4wp_form' ) ) {
	$furnishow_shortcode = '[mc4wp_form]';
}

if ( $furnishow_shortcode ) {
	echo do_shortcode( $furnishow_shortcode );
	return;
}
?>
<form class="ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
	<?php furnishow_enquiry_hidden_fields( 'newsletter' ); ?>
	<input type="email" name="email" placeholder="<?php esc_attr_e( 'Your Email Address', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Your Email Address', 'furnishow' ); ?>" autocomplete="email" required>
	<button type="submit"><?php esc_html_e( 'Subscribe', 'furnishow' ); ?></button>
	<p class="form-status" role="status"></p>
</form>
