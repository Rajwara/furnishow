<?php
/**
 * Section: contact details.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="contact-info">
	<?php furnishow_image( $args['image'], 'full', array( 'class' => 'cover' ) ); ?>
	<div class="container contact-info__columns">
		<div>
			<h2><?php furnishow_lines( $args['title'] ); ?></h2>
			<p><?php furnishow_lines( $args['text'] ); ?></p>
			<ul class="contact-info__list">
				<li><?php furnishow_icon( 'pin' ); ?><strong><?php esc_html_e( 'Address', 'furnishow' ); ?></strong><a href="<?php echo esc_url( furnishow_setting( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( furnishow_setting( 'address' ) ); ?></a></li>
				<li><?php furnishow_icon( 'phone' ); ?><strong><?php esc_html_e( 'Phone', 'furnishow' ); ?></strong><a href="<?php echo esc_url( furnishow_phone_url() ); ?>"><?php echo esc_html( furnishow_setting( 'phone' ) ); ?></a></li>
			</ul>
		</div>
		<div>
			<h2><?php echo esc_html( $args['title2'] ); ?></h2>
			<p><?php furnishow_lines( $args['text2'] ); ?></p>
			<?php furnishow_social_links(); ?>
		</div>
	</div>
</section>
