<?php
/**
 * Page not found.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main container">
	<header class="page-header">
		<h1><?php esc_html_e( 'Page not found', 'furnishow' ); ?></h1>
	</header>
	<p><?php esc_html_e( 'This page does not exist or has moved. Try a search.', 'furnishow' ); ?></p>
	<?php get_search_form(); ?>
</main>
<?php
get_footer();
