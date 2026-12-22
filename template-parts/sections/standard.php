<?php
/**
 * Section: the Furnishow standard.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="standard">
	<p class="standard__watermark" aria-hidden="true"><?php echo esc_html( $args['watermark'] ); ?></p>
	<div class="standard__inner">
		<div class="standard__top">
			<div>
				<p class="standard__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
				<h2><?php furnishow_lines( $args['title'] ); ?></h2>
			</div>
			<p class="standard__intro"><?php furnishow_lines( $args['text'] ); ?></p>
		</div>
		<ol class="standard__grid">
			<?php foreach ( $args['items'] as $furnishow_index => $furnishow_item ) : ?>
				<li class="standard__card">
					<span class="standard__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $furnishow_index + 1 ) ); ?></span>
					<span class="standard__icon"><?php furnishow_icon( $furnishow_item['icon'] ); ?></span>
					<h3><?php echo esc_html( $furnishow_item['title'] ); ?></h3>
					<p><?php furnishow_lines( $furnishow_item['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<p class="standard__statement"><?php furnishow_lines( $args['statement'] ); ?></p>
	</div>
</section>
