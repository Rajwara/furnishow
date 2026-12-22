<?php
/**
 * Blog sidebar. Shows useful defaults until widgets are added.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<aside class="blog__sidebar">
	<?php
	if ( ! dynamic_sidebar( 'blog' ) ) {
		$furnishow_wrap = array(
			'before_widget' => '<section class="widget %s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget__title">',
			'after_title'   => '</h2>',
		);
		the_widget( 'WP_Widget_Search', array( 'title' => __( 'Search', 'furnishow' ) ), $furnishow_wrap );
		?>
		<section class="widget">
			<h2 class="widget__title"><?php esc_html_e( 'Recent Posts', 'furnishow' ); ?></h2>
			<ul class="recent-posts">
				<?php foreach ( get_posts( array( 'numberposts' => 3 ) ) as $furnishow_post ) : ?>
					<li>
						<?php echo get_the_post_thumbnail( $furnishow_post, 'thumbnail', array( 'alt' => '' ) ); ?>
						<div><a href="<?php echo esc_url( get_permalink( $furnishow_post ) ); ?>"><?php echo esc_html( get_the_title( $furnishow_post ) ); ?></a><time><?php echo esc_html( get_the_date( '', $furnishow_post ) ); ?></time></div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php
		the_widget( 'WP_Widget_Categories', array( 'title' => __( 'Categories', 'furnishow' ) ), $furnishow_wrap );
		the_widget( 'WP_Widget_Tag_Cloud', array( 'title' => __( 'Tags', 'furnishow' ) ), $furnishow_wrap );
	}
	?>
</aside>
