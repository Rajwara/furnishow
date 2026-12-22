<?php
/**
 * Single posts and pages.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<header class="page-header">
				<?php
				the_title( '<h1>', '</h1>' );
				if ( is_single() ) {
					furnishow_post_meta();
				}
				?>
			</header>

			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'class' => 'entry__image' ) );
			}
			?>

			<div class="entry__content is-layout-constrained">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
