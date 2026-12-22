<?php
/**
 * Section: five image tiles.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--tight">
	<div class="container container--wide">
		<?php get_template_part( 'template-parts/section-heading', null, $args ); ?>
		<div class="collections" data-animate="down">
			<?php foreach ( $args['items'] as $furnishow_item ) : ?>
				<a class="tile" href="<?php echo esc_url( furnishow_url( $furnishow_item['url'] ) ); ?>">
					<?php furnishow_image( $furnishow_item['image'] ); ?>
					<span class="tile__content">
						<span class="tile__title"><?php echo esc_html( $furnishow_item['title'] ); ?></span>
						<span class="tile__link"><?php echo esc_html( $furnishow_item['link'] ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
