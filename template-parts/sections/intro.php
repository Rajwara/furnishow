<?php
/**
 * Section: text block.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--tight">
	<div class="container container--narrow intro">
		<h2><?php furnishow_lines( $args['title'] ); ?></h2>
		<?php if ( $args['subtitle'] ) : ?>
			<h3><?php echo esc_html( $args['subtitle'] ); ?></h3>
		<?php endif; ?>
		<?php echo wp_kses_post( wpautop( esc_html( $args['text'] ) ) ); ?>
	</div>
</section>
