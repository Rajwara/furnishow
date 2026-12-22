<?php
/**
 * Section: our story.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container story">
		<div>
			<p class="story__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<h2 data-animate="left"><?php furnishow_lines( $args['title'] ); ?></h2>
			<p data-animate="left"><?php furnishow_lines( $args['text'] ); ?></p>
			<div data-animate="zoom"><?php furnishow_image( $args['image'] ); ?></div>
		</div>
		<div>
			<div data-animate="zoom"><?php furnishow_image( $args['image2'] ); ?></div>
			<h2 data-animate="right"><?php furnishow_lines( $args['title2'] ); ?></h2>
			<p data-animate="right"><?php furnishow_lines( $args['text2'] ); ?></p>
			<ul data-animate="right">
				<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $args['list'] ) ) ) as $furnishow_item ) : ?>
					<li><?php echo esc_html( $furnishow_item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
