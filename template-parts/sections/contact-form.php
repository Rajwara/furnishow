<?php
/**
 * Section: map and contact form.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="contact">
	<iframe class="contact__map" src="<?php echo esc_url( 'https://maps.google.com/maps?z=17&output=embed&q=' . rawurlencode( $args['map'] ) ); ?>" title="<?php echo esc_attr( $args['map'] ); ?>" loading="lazy"></iframe>
	<div class="contact__form">
		<h2><?php furnishow_lines( $args['title'] ); ?></h2>
		<?php if ( $args['shortcode'] ) : ?>
			<?php echo do_shortcode( $args['shortcode'] ); ?>
		<?php else : ?>
			<form class="ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
				<?php furnishow_enquiry_hidden_fields( 'contact' ); ?>
				<input type="text" name="name" placeholder="<?php esc_attr_e( 'Name', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Name', 'furnishow' ); ?>" autocomplete="name" maxlength="200" required>
				<input type="email" name="email" placeholder="<?php esc_attr_e( 'Email', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Email', 'furnishow' ); ?>" autocomplete="email" maxlength="200" required>
				<input type="text" name="subject" placeholder="<?php esc_attr_e( 'Subject', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Subject', 'furnishow' ); ?>" maxlength="200" required>
				<textarea name="message" rows="3" placeholder="<?php esc_attr_e( 'Message', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Message', 'furnishow' ); ?>" maxlength="5000" required></textarea>
				<button class="button" type="submit"><?php echo esc_html( $args['button'] ); ?></button>
				<p class="form-status" role="status"></p>
			</form>
		<?php endif; ?>
	</div>
</section>
