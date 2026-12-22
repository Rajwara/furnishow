<?php
/**
 * Section: image banners.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container banners">
		<?php foreach ( $args['items'] as $furnishow_item ) : ?>
			<a class="tile tile--banner" href="<?php echo esc_url( furnishow_url( $furnishow_item['url'] ) ); ?>">
				<?php furnishow_image( $furnishow_item['image'] ); ?>
				<span class="tile__content">
					<span class="tile__eyebrow"><?php echo esc_html( $furnishow_item['eyebrow'] ); ?></span>
					<span class="tile__title"><?php furnishow_lines( $furnishow_item['title'] ); ?></span>
					<span class="tile__link"><?php echo esc_html( $furnishow_item['link'] ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
