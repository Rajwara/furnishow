<?php
/**
 * Section: questions and answers.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--tight">
	<div class="container faqs">
		<?php foreach ( $args['items'] as $furnishow_item ) : ?>
			<details class="faq">
				<summary><span class="faq__label"><?php esc_html_e( 'Question', 'furnishow' ); ?></span><span class="faq__question"><?php echo esc_html( $furnishow_item['question'] ); ?></span></summary>
				<div class="faq__answer"><span class="faq__label"><?php esc_html_e( 'Answer', 'furnishow' ); ?></span><p><?php furnishow_lines( $furnishow_item['answer'] ); ?></p></div>
			</details>
		<?php endforeach; ?>
	</div>
</section>
