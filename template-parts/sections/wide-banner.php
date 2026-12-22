<?php
/**
 * Section: wide banner.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="wide-banner">
		<?php furnishow_image( $args['image'], 'full', array( 'class' => 'cover' ) ); ?>
		<div class="container wide-banner__content">
			<h2><?php furnishow_lines( $args['title'] ); ?></h2>
			<p><?php furnishow_lines( $args['text'] ); ?></p>
			<?php furnishow_button( $args['button'], $args['url'] ); ?>
		</div>
	</div>
</section>
