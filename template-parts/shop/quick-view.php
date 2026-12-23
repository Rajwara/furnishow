<?php
/**
 * Quick view window of the shop page. Filled in by assets/js/shop-page.js.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog class="qv" id="quick-view" aria-labelledby="quick-view-title">
	<div class="qv-grid">
		<button class="qv-close" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'furnishow' ); ?>"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
		<div class="qv-gallery">
			<img class="qv-main" alt="">
			<div class="qv-thumbs"></div>
		</div>
		<div class="qv-info">
			<span class="eyebrow"></span>
			<h2 id="quick-view-title"></h2>
			<span class="qv-price"></span>
			<div class="qv-buy">
				<div class="qty">
					<button type="button" data-qty="-1" aria-label="<?php esc_attr_e( 'Decrease quantity', 'furnishow' ); ?>">-</button>
					<input type="text" readonly value="1" aria-label="<?php esc_attr_e( 'Quantity', 'furnishow' ); ?>">
					<button type="button" data-qty="1" aria-label="<?php esc_attr_e( 'Increase quantity', 'furnishow' ); ?>">+</button>
				</div>
				<button class="am-btn" type="button" data-add><span class="am-roll"><span></span></span><span class="am-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8h14l1.5 13h-17zM8.5 8V6a3.5 3.5 0 0 1 7 0v2"/></svg></span></button>
			</div>
			<a class="am-btn am-line" data-whatsapp target="_blank" rel="noopener"><span class="am-roll"><span data-t="<?php esc_attr_e( 'Order on WhatsApp', 'furnishow' ); ?>"><?php esc_html_e( 'Order on WhatsApp', 'furnishow' ); ?></span></span><span class="am-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c.3 2 2.5 4.2 4.5 4.5l1-1.2 1.8.8-.3 1.4c-3.5.5-7.7-3.7-7.2-7.2l1.4-.3.8 1.8z"/></svg></span></a>
			<div role="status">
				<p class="qv-notice" data-added hidden><?php esc_html_e( 'Added to your cart.', 'furnishow' ); ?> <a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View cart', 'furnishow' ); ?></a></p>
				<p class="qv-notice" data-failed hidden></p>
			</div>
			<a class="qv-more"><?php esc_html_e( 'View full details', 'furnishow' ); ?> <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
		</div>
	</div>
</dialog>
