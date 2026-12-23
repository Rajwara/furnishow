<?php
/**
 * Product card on the shop page.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

$furnishow_item = $args['item'];
?>
<article class="pcard" data-product="<?php echo esc_attr( wp_json_encode( $args['data'] ) ); ?>">
	<div class="pcard-media">
		<a class="pcard-img" href="<?php echo esc_url( $furnishow_item['url'] ); ?>" aria-label="<?php echo esc_attr( $furnishow_item['name'] ); ?>">
			<?php
			if ( $args['images'] ) {
				echo wp_get_attachment_image( $args['images'][0], 'woocommerce_single', false, array( 'sizes' => '(max-width: 720px) 50vw, 300px' ) );
			} else {
				echo wc_placeholder_img( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image HTML from WooCommerce.
			}
			if ( isset( $args['images'][1] ) ) {
				echo wp_get_attachment_image(
					$args['images'][1],
					'woocommerce_single',
					false,
					array(
						'class'   => 'alt',
						'alt'     => '',
						'loading' => 'lazy',
						'sizes'   => '(max-width: 720px) 50vw, 300px',
					)
				);
			}
			?>
		</a>
		<?php if ( $args['badge'] ) : ?>
			<span class="pcard-badge"><?php echo esc_html( $args['badge'] ); ?></span>
		<?php endif; ?>
		<?php furnishow_shop_heart( $furnishow_item['product'] ); ?>
		<button class="pcard-quick" type="button" data-quick><?php esc_html_e( 'Quick view', 'furnishow' ); ?></button>
		<span class="qva-dot" aria-hidden="true"><span><?php esc_html_e( 'Quick view', 'furnishow' ); ?></span></span>
	</div>
	<div class="pcard-body">
		<span class="pcard-cat"><?php echo esc_html( $furnishow_item['category'] ); ?></span>
		<h3><a href="<?php echo esc_url( $furnishow_item['url'] ); ?>"><?php echo esc_html( $furnishow_item['name'] ); ?></a></h3>
		<div class="pcard-row">
			<?php if ( $args['colour'] ) : ?>
				<span class="pcard-colour"><span class="dot" style="background:<?php echo esc_attr( furnishow_swatch( $args['colour'] ) ); ?>"></span><?php echo esc_html( $args['colour'] ); ?></span>
			<?php endif; ?>
			<span class="pcard-price"><?php echo wp_kses_post( $furnishow_item['product']->get_price_html() ); ?></span>
		</div>
	</div>
</article>
