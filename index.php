<?php
/**
 * Post listing: blog, archives and search results.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

if ( is_search() ) {
	/* translators: %s: search query. */
	$furnishow_title = sprintf( __( 'Results for "%s"', 'furnishow' ), get_search_query( false ) );
} elseif ( is_archive() ) {
	$furnishow_title = wp_strip_all_tags( is_category() || is_tag() ? single_term_title( '', false ) : get_the_archive_title() );
} else {
	$furnishow_title = is_front_page() ? __( 'Blog', 'furnishow' ) : single_post_title( '', false );
}

get_header();
?>
<main id="main" class="site-main site-main--banner">
	<?php furnishow_page_banner( $furnishow_title, furnishow_setting( 'blog_image' ) ); ?>

	<?php if ( ! is_search() ) : ?>
		<nav class="blog-categories" aria-label="<?php esc_attr_e( 'Blog categories', 'furnishow' ); ?>">
			<ul class="container">
				<li<?php echo is_home() ? ' class="current-cat"' : ''; ?>><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php esc_html_e( 'All Blog Posts', 'furnishow' ); ?></a></li>
				<?php
				wp_list_categories(
					array(
						'title_li' => '',
						'orderby'  => 'count',
						'order'    => 'DESC',
						'number'   => 6,
						'depth'    => 1,
					)
				);
				?>
			</ul>
		</nav>
	<?php endif; ?>

	<div class="container container--medium blog-layout">
		<div class="blog__posts">
			<?php
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card', null, array( 'heading' => 'h2' ) );
				}
				the_posts_pagination();
			} else {
				echo '<p>' . esc_html__( 'Nothing was found here. Try a search.', 'furnishow' ) . '</p>';
				get_search_form();
			}
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
