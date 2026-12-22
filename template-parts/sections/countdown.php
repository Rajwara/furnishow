<?php
/**
 * Section: countdown.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="countdown">
	<h1><?php furnishow_lines( $args['title'] ); ?></h1>
	<p><?php furnishow_lines( $args['text'] ); ?></p>
	<?php if ( $args['date'] ) : ?>
		<dl data-countdown="<?php echo esc_attr( $args['date'] ); ?>">
			<div><dd data-unit="86400">0</dd><dt><?php esc_html_e( 'Days', 'furnishow' ); ?></dt></div>
			<div><dd data-unit="3600">0</dd><dt><?php esc_html_e( 'Hours', 'furnishow' ); ?></dt></div>
			<div><dd data-unit="60">0</dd><dt><?php esc_html_e( 'Mins', 'furnishow' ); ?></dt></div>
			<div><dd data-unit="1">0</dd><dt><?php esc_html_e( 'Sec', 'furnishow' ); ?></dt></div>
		</dl>
	<?php endif; ?>
	<?php furnishow_social_links(); ?>
</section>
