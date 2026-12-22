<?php
/**
 * Post listing: blog, archives and search results.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main container">
	<?php if ( is_search() ) : ?>
		<header class="page-header">
			<h1>
				<?php
				/* translators: %s: search query. */
				printf( esc_html__( 'Search results for "%s"', 'furnishow' ), esc_html( get_search_query( false ) ) );
				?>
			</h1>
		</header>
	<?php elseif ( is_archive() ) : ?>
		<header class="page-header">
			<?php
			the_archive_title( '<h1>', '</h1>' );
			the_archive_description( '<div class="page-header__description">', '</div>' );
			?>
		</header>
	<?php elseif ( is_home() && ! is_front_page() ) : ?>
		<header class="page-header">
			<h1><?php single_post_title(); ?></h1>
		</header>
	<?php else : ?>
		<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card' );
			}
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing was found here. Try a search.', 'furnishow' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
