<?php
/**
 * Section heading with a small line above it and a button beside it.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="section-heading">
	<div>
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
			<p class="section-heading__eyebrow" data-animate="right"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h2 data-animate="left"><?php furnishow_lines( $args['title'] ); ?></h2>
	</div>
	<?php furnishow_button( $args['button'], $args['url'], $args['button_class'] ?? 'button', 'bounce' ); ?>
</div>
