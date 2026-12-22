<?php
/**
 * Section: product carousel.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container container--wide">
		<?php get_template_part( 'template-parts/section-heading', null, $args ); ?>
		<div class="<?php echo $args['promo_image'] ? 'carousel-promo' : ''; ?>">
			<?php if ( $args['promo_image'] ) : ?>
				<div class="promo-card">
					<?php furnishow_image( $args['promo_image'], 'large', array( 'class' => 'cover' ) ); ?>
					<h3><?php echo esc_html( $args['promo_title'] ); ?></h3>
					<p><?php echo esc_html( $args['promo_text'] ); ?></p>
					<?php furnishow_button( $args['promo_button'], $args['promo_url'] ); ?>
				</div>
			<?php endif; ?>
			<div class="carousel" data-slider data-autoplay="5">
				<?php furnishow_section_products( $args, $args['promo_image'] ? 3 : 5, true ); ?>
				<div class="slider-dots" data-dots></div>
			</div>
		</div>
	</div>
</section>
