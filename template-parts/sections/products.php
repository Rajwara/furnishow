<?php
/**
 * Section: product grid.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container container--wide">
		<div class="section-heading section-heading--center">
			<h2 data-animate="left"><?php furnishow_lines( $args['title'] ); ?></h2>
			<p data-animate="right"><?php furnishow_lines( $args['text'] ); ?></p>
		</div>
		<div data-animate="up"><?php furnishow_section_products( $args, 3 ); ?></div>
		<p class="section__more"><?php furnishow_button( $args['button'], $args['url'], 'button', 'bounce' ); ?></p>
	</div>
</section>
