<?php
/**
 * Section: large video.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

if ( ! $args['video'] ) {
	return;
}
?>
<section class="large-video">
	<video src="<?php echo esc_url( furnishow_url( $args['video'] ) ); ?>" data-autoplay-video muted loop playsinline preload="none"></video>
</section>
