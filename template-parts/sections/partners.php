<?php
/**
 * Section: partner logos.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--tight">
	<div class="container">
		<div class="section-heading section-heading--center"><h2><?php furnishow_lines( $args['title'] ); ?></h2></div>
		<div data-slider data-step="1" data-autoplay="4">
			<ul class="partners" data-track tabindex="0" aria-label="<?php esc_attr_e( 'Partners', 'furnishow' ); ?>">
				<?php foreach ( $args['items'] as $furnishow_item ) : ?>
					<li><?php furnishow_image( $furnishow_item['image'], 'medium', array( 'alt' => $furnishow_item['name'] ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
