<?php
/**
 * Section: customer reviews.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="testimonials" data-slider data-autoplay="<?php echo esc_attr( $args['autoplay'] ); ?>">
	<?php furnishow_image( $args['image'], 'full', array( 'class' => 'cover' ) ); ?>
	<h2><?php furnishow_lines( $args['title'] ); ?></h2>
	<ul class="testimonials__track" data-track tabindex="0" aria-label="<?php esc_attr_e( 'Reviews', 'furnishow' ); ?>">
		<?php foreach ( $args['items'] as $furnishow_item ) : ?>
			<li class="testimonial">
				<?php /* translators: %d: number of stars. */ ?>
				<p class="testimonial__stars" role="img" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'furnishow' ), $furnishow_item['stars'] ) ); ?>"><?php echo esc_html( str_repeat( '★', (int) $furnishow_item['stars'] ) ); ?></p>
				<h3><?php echo esc_html( $furnishow_item['title'] ); ?></h3>
				<p class="testimonial__text"><?php furnishow_lines( $furnishow_item['text'] ); ?></p>
				<p class="testimonial__name"><?php echo esc_html( $furnishow_item['name'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
	<div class="slider-controls">
		<button class="icon-button" type="button" data-prev aria-label="<?php esc_attr_e( 'Previous reviews', 'furnishow' ); ?>"><?php furnishow_icon( 'left' ); ?></button>
		<span data-counter></span>
		<button class="icon-button" type="button" data-next aria-label="<?php esc_attr_e( 'Next reviews', 'furnishow' ); ?>"><?php furnishow_icon( 'right' ); ?></button>
	</div>
</section>
