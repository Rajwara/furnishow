<?php
/**
 * Section: icon features.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container">
		<?php if ( $args['title'] ) : ?>
			<div class="section-heading section-heading--center"><h2><?php furnishow_lines( $args['title'] ); ?></h2></div>
		<?php endif; ?>
		<ul class="features">
			<?php foreach ( $args['items'] as $furnishow_item ) : ?>
				<li>
					<?php furnishow_image( $furnishow_item['image'], 'thumbnail' ); ?>
					<h3><?php echo esc_html( $furnishow_item['title'] ); ?></h3>
					<p><?php echo esc_html( $furnishow_item['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
