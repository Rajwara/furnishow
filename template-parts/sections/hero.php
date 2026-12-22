<?php
/**
 * Section: hero slider.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hero" data-hero data-autoplay="<?php echo esc_attr( $args['autoplay'] ); ?>" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights', 'furnishow' ); ?>">
	<?php foreach ( $args['slides'] as $furnishow_index => $furnishow_slide ) : ?>
		<div class="hero__slide<?php echo 0 === $furnishow_index ? ' is-active' : ''; ?>" <?php echo 0 === $furnishow_index ? '' : 'inert'; ?>>
			<?php
			furnishow_image(
				$furnishow_slide['image'],
				'full',
				array(
					'class'         => 'hero__image',
					'loading'       => 0 === $furnishow_index ? 'eager' : 'lazy',
					'fetchpriority' => 0 === $furnishow_index ? 'high' : 'low',
				)
			);
			$furnishow_tag = 0 === $furnishow_index ? 'h1' : 'h2';
			?>
			<div class="hero__content">
				<<?php echo esc_html( $furnishow_tag ); ?> class="hero__title"><?php furnishow_lines( $furnishow_slide['title'] ); ?></<?php echo esc_html( $furnishow_tag ); ?>>
				<p class="hero__text"><?php furnishow_lines( $furnishow_slide['text'] ); ?></p>
				<p class="hero__buttons">
					<?php
					furnishow_button( $furnishow_slide['button'], $furnishow_slide['url'], 'button button--small' );
					furnishow_button( $furnishow_slide['button2'], $furnishow_slide['url2'], 'text-link' );
					?>
				</p>
			</div>
		</div>
	<?php endforeach; ?>

	<?php if ( count( $args['slides'] ) > 1 ) : ?>
		<p class="hero__count" aria-hidden="true"><span data-current>01</span> / <?php echo esc_html( sprintf( '%02d', count( $args['slides'] ) ) ); ?></p>
		<div class="hero__arrows">
			<button class="icon-button" type="button" data-prev aria-label="<?php esc_attr_e( 'Previous slide', 'furnishow' ); ?>"><?php furnishow_icon( 'left' ); ?></button>
			<button class="icon-button" type="button" data-next aria-label="<?php esc_attr_e( 'Next slide', 'furnishow' ); ?>"><?php furnishow_icon( 'right' ); ?></button>
		</div>
	<?php endif; ?>
</section>
