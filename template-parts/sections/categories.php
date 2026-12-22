<?php
/**
 * Section: shop by category.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section">
	<div class="container <?php echo 'side' === $args['layout'] ? 'categories-side' : 'container--wide'; ?>">
		<?php if ( 'side' === $args['layout'] ) : ?>
			<div class="categories-side__intro">
				<p class="section-heading__eyebrow" data-animate="right"><?php echo esc_html( $args['eyebrow'] ); ?></p>
				<h2 class="is-bold" data-animate="left"><?php furnishow_lines( $args['title'] ); ?></h2>
				<p class="categories-side__text" data-animate="right"><?php furnishow_lines( $args['text'] ); ?></p>
				<?php furnishow_button( $args['button'], $args['url'], 'button', 'bounce' ); ?>
			</div>
		<?php else : ?>
			<div class="is-bold"><?php get_template_part( 'template-parts/section-heading', null, array( 'button_class' => 'arrow-link' ) + $args ); ?></div>
		<?php endif; ?>

		<div class="categories">
			<?php foreach ( $args['items'] as $furnishow_item ) : ?>
				<a class="category-card" href="<?php echo esc_url( furnishow_url( $furnishow_item['url'] ) ); ?>">
					<span class="category-card__media"><?php furnishow_image( $furnishow_item['image'] ); ?></span>
					<span class="category-card__title" data-animate="left"><?php echo esc_html( $furnishow_item['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
