<?php
/**
 * Search form. Searches products when WooCommerce is active.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

$furnishow_id = wp_unique_id( 'search-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $furnishow_id ); ?>"><?php esc_html_e( 'Search', 'furnishow' ); ?></label>
	<input id="<?php echo esc_attr( $furnishow_id ); ?>" type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php esc_attr_e( 'Search', 'furnishow' ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) && ! is_home() && ! is_category() && ! is_singular( 'post' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button class="icon-button" type="submit" aria-label="<?php esc_attr_e( 'Search', 'furnishow' ); ?>"><?php furnishow_icon( 'search' ); ?></button>
</form>
