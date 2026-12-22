<?php
/**
 * Section: text over image.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="editorial">
	<?php furnishow_image( $args['image'], 'full', array( 'class' => 'cover' ) ); ?>
	<div class="container">
		<div class="editorial__content">
			<h2 data-animate="fade"><?php furnishow_lines( $args['title'] ); ?></h2>
			<p data-animate="down"><?php furnishow_lines( $args['text'] ); ?></p>
			<p class="editorial__signature" data-animate="bounce"><?php echo esc_html( $args['signature'] ); ?></p>
		</div>
	</div>
</section>
