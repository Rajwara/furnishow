<?php
/**
 * Section: image with products.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="essentials">
		<div class="essentials__banner">
			<?php furnishow_image( $args['image'], 'full', array( 'class' => 'cover' ) ); ?>
			<div class="essentials__content">
				<h2><?php furnishow_lines( $args['title'] ); ?></h2>
				<p><?php furnishow_lines( $args['text'] ); ?></p>
				<?php furnishow_button( $args['button'], $args['url'] ); ?>
			</div>
		</div>
		<div class="essentials__products"><div data-animate="up"><?php furnishow_section_products( $args, 3 ); ?></div></div>
	</div>
</section>
