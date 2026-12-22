<?php
/**
 * Section: enquiry form.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="enquiry" id="enquiry">
	<?php furnishow_image( $args['image'], 'full', array( 'class' => 'cover' ) ); ?>
	<?php furnishow_button( $args['tab'], $args['tab_url'], 'enquiry__tab' ); ?>
	<div class="enquiry__inner">
		<p class="enquiry__label"><?php echo esc_html( $args['label'] ); ?></p>
		<p class="enquiry__pills">
			<a href="<?php echo esc_url( furnishow_setting( 'map_url' ) ); ?>" target="_blank" rel="noopener"><span><?php furnishow_icon( 'pin' ); ?></span><?php echo esc_html( $args['showroom'] ); ?></a>
			<a href="<?php echo esc_url( furnishow_phone_url() ); ?>"><span><?php furnishow_icon( 'phone' ); ?></span><?php echo esc_html( $args['call'] ); ?></a>
		</p>
		<p class="enquiry__eyebrow"><span><?php furnishow_icon( 'star' ); ?></span><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<h2><?php furnishow_lines( $args['title'] ); ?></h2>
		<p class="enquiry__text"><?php furnishow_lines( $args['text'] ); ?></p>

		<form class="enquiry__form ajax-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
			<?php furnishow_enquiry_hidden_fields( 'enquiry' ); ?>
			<input type="text" name="name" placeholder="<?php esc_attr_e( 'Your Name', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Your Name', 'furnishow' ); ?>" autocomplete="name" maxlength="200" required>
			<input type="email" name="email" placeholder="<?php esc_attr_e( 'Your Email', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Your Email', 'furnishow' ); ?>" autocomplete="email" maxlength="200" required>
			<select name="interest" aria-label="<?php esc_attr_e( 'Select Your Interest', 'furnishow' ); ?>" required>
				<option value=""><?php esc_html_e( 'Select Your Interest', 'furnishow' ); ?></option>
				<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $args['interests'] ) ) ) as $furnishow_interest ) : ?>
					<option><?php echo esc_html( $furnishow_interest ); ?></option>
				<?php endforeach; ?>
			</select>
			<button class="button" type="submit"><?php echo esc_html( $args['button'] ); ?></button>
			<p class="form-status" role="status"></p>
		</form>
	</div>
</section>
