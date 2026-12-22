<?php
/**
 * Section: latest blog posts.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

$furnishow_query = new WP_Query(
	array(
		'posts_per_page'      => max( 1, (int) $args['limit'] ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $furnishow_query->have_posts() ) {
	return;
}
?>
<section class="section">
	<div class="container">
		<div class="section-heading section-heading--center"><h2><?php furnishow_lines( $args['title'] ); ?></h2></div>
		<div class="post-grid">
			<?php
			while ( $furnishow_query->have_posts() ) {
				$furnishow_query->the_post();
				get_template_part( 'template-parts/card', null, array( 'heading' => 'h3' ) );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
