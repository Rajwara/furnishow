<?php
/**
 * Site footer, search dialog and WhatsApp button.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

$furnishow_whatsapp = furnishow_whatsapp_url();
$furnishow_columns  = array(
	array( furnishow_setting( 'footer_title1' ), furnishow_setting( 'footer_links' ) ),
	array( furnishow_setting( 'footer_title2' ), furnishow_setting( 'footer_links2' ) ),
);
?>
<footer class="site-footer">
	<div class="container site-footer__columns">
		<div>
			<?php furnishow_site_brand( true ); ?>
			<p><?php furnishow_lines( furnishow_setting( 'footer_text' ) ); ?></p>
			<dl class="site-footer__contact">
				<dt><?php esc_html_e( 'Address', 'furnishow' ); ?></dt>
				<dd><a href="<?php echo esc_url( furnishow_setting( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( furnishow_setting( 'address' ) ); ?></a></dd>
				<dt><?php esc_html_e( 'Phone', 'furnishow' ); ?></dt>
				<dd><a href="<?php echo esc_url( furnishow_phone_url() ); ?>"><?php echo esc_html( furnishow_setting( 'phone' ) ); ?></a></dd>
			</dl>
		</div>

		<?php foreach ( $furnishow_columns as list( $furnishow_title, $furnishow_links ) ) : ?>
			<nav aria-label="<?php echo esc_attr( $furnishow_title ); ?>">
				<h2><?php echo esc_html( $furnishow_title ); ?></h2>
				<ul>
					<?php foreach ( $furnishow_links as $furnishow_link ) : ?>
						<li><a href="<?php echo esc_url( furnishow_url( $furnishow_link['url'] ) ); ?>"><?php echo esc_html( $furnishow_link['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endforeach; ?>

		<div>
			<h2><?php echo esc_html( furnishow_setting( 'newsletter_title' ) ); ?></h2>
			<p><?php echo esc_html( furnishow_setting( 'newsletter_text' ) ); ?></p>
			<div class="newsletter"><?php get_template_part( 'template-parts/newsletter' ); ?></div>
			<?php furnishow_social_links(); ?>
		</div>
	</div>

	<div class="site-footer__bottom">
		<p class="container">
			&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . furnishow_setting( 'copyright' ) ); ?>
			<a href="<?php echo esc_url( furnishow_setting( 'credit_url' ) ); ?>"><?php echo esc_html( furnishow_setting( 'credit' ) ); ?></a>
		</p>
	</div>
</footer>

<dialog id="search-dialog" class="panel" aria-labelledby="search-dialog-title">
	<div class="panel__head">
		<h2 id="search-dialog-title"><?php esc_html_e( 'Search', 'furnishow' ); ?></h2>
		<button class="icon-button" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'furnishow' ); ?>"><?php furnishow_icon( 'close' ); ?></button>
	</div>
	<div class="panel__body">
		<?php
		if ( function_exists( 'furnishow_category_links' ) ) {
			furnishow_category_links();
		}
		get_search_form();
		?>
	</div>
</dialog>

<?php if ( $furnishow_whatsapp ) : ?>
	<a class="whatsapp-float" href="<?php echo esc_url( $furnishow_whatsapp ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'furnishow' ); ?>"><?php furnishow_icon( 'whatsapp' ); ?></a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
