<?php
/**
 * Single blog post.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main site-main--post">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<header class="container entry__header">
				<?php furnishow_post_meta(); ?>
				<?php the_title( '<h1>', '</h1>' ); ?>
				<?php the_post_thumbnail( 'full', array( 'class' => 'entry__image' ) ); ?>
			</header>
			<div class="container container--narrow">
				<div class="entry__content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<?php the_tags( '<p class="entry__tags">', ' ', '</p>' ); ?>
				<?php
				the_post_navigation(
					array(
						'prev_text' => __( '&larr; Previous post', 'furnishow' ),
						'next_text' => __( 'Next post &rarr;', 'furnishow' ),
					)
				);

				$furnishow_related = get_posts(
					array(
						'numberposts' => 3,
						'exclude'     => array( get_the_ID() ),
					)
				);
				if ( $furnishow_related ) :
					?>
					<section class="related-posts">
						<h2><?php esc_html_e( 'You Might Also Like', 'furnishow' ); ?></h2>
						<ul>
							<?php foreach ( $furnishow_related as $furnishow_post ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $furnishow_post ) ); ?>"><?php echo get_the_post_thumbnail( $furnishow_post, 'medium', array( 'alt' => '' ) ); ?><?php echo esc_html( get_the_title( $furnishow_post ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</section>
					<?php
				endif;

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
