<?php
/**
 * Normal pages, such as the terms, cart, checkout and account pages.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$furnishow_has_tabs = function_exists( 'furnishow_print_shop_tabs' ) && furnishow_print_shop_tabs();
		$furnishow_is_wide  = $furnishow_has_tabs || ( function_exists( 'is_checkout' ) && is_checkout() );
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry container' . ( $furnishow_is_wide ? '' : ' container--narrow' ) ); ?>>
			<?php the_title( '<h1 class="' . ( $furnishow_has_tabs ? 'screen-reader-text' : 'entry__title' ) . '">', '</h1>' ); ?>
			<div class="entry__content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
