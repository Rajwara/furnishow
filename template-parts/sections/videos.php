<?php
/**
 * Section: customer videos.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container">
		<div class="section-heading section-heading--center">
			<p class="pill"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<h2><?php furnishow_lines( $args['title'] ); ?></h2>
		</div>
		<div data-slider data-step="1" data-autoplay="3">
			<ul class="videos" data-track tabindex="0" aria-label="<?php esc_attr_e( 'Videos', 'furnishow' ); ?>">
				<?php foreach ( $args['items'] as $furnishow_item ) : ?>
					<?php if ( $furnishow_item['video'] ) : ?>
						<li><video src="<?php echo esc_url( furnishow_url( $furnishow_item['video'] ) ); ?>" data-autoplay-video muted loop playsinline preload="none"></video></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
