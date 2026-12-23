<?php
/**
 * Shop page, product categories, product tags and product search.
 *
 * @package Furnishow
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

$furnishow_items    = furnishow_shop_items();
$furnishow_groups   = furnishow_shop_groups();
$furnishow_is_shop  = is_shop() && ! is_search();
$furnishow_term     = is_product_taxonomy() ? get_queried_object() : null;
$furnishow_category = is_product_category() ? $furnishow_term : null;
$furnishow_shop_url = wc_get_page_permalink( 'shop' );
$furnishow_prices   = array_column( $furnishow_items, 'price' );
$furnishow_floor    = $furnishow_prices ? (int) floor( min( $furnishow_prices ) ) : 0;
$furnishow_ceil     = $furnishow_prices ? (int) ceil( max( $furnishow_prices ) ) : 0;
$furnishow_ranges   = $furnishow_ceil > $furnishow_floor ? furnishow_price_ranges( $furnishow_prices ) : array();

$furnishow_terms = array();
foreach ( $furnishow_groups as $furnishow_group ) {
	$furnishow_terms = array_merge( $furnishow_terms, $furnishow_group['children'] ? $furnishow_group['children'] : array( $furnishow_group['term'] ) );
}

// The two highlight filters, with the picture of one of their products.
$furnishow_flags = array();
foreach (
	array(
		'new'  => array( '✦', __( 'New arrivals', 'furnishow' ), __( 'New In', 'furnishow' ) ),
		'best' => array( '★', __( 'Best sellers', 'furnishow' ), __( 'Best Sellers', 'furnishow' ) ),
	) as $furnishow_key => list( $furnishow_icon, $furnishow_label, $furnishow_short )
) {
	$furnishow_flagged = array_values( array_filter( $furnishow_items, fn( $item ) => $item[ $furnishow_key ] ) );
	if ( $furnishow_flagged ) {
		$furnishow_flags[ $furnishow_key ] = array(
			'icon'  => $furnishow_icon,
			'label' => $furnishow_label,
			'short' => $furnishow_short,
			'count' => count( $furnishow_flagged ),
			'image' => (string) wp_get_attachment_image_url( $furnishow_flagged[ 'best' === $furnishow_key ? count( $furnishow_flagged ) - 1 : 0 ]['product']->get_image_id(), 'thumbnail' ),
		);
	}
}

if ( $furnishow_is_shop ) {
	$furnishow_eyebrow = furnishow_setting( 'shop_eyebrow' );
	$furnishow_title   = furnishow_setting( 'shop_title' );
	$furnishow_text    = strtr(
		furnishow_setting( 'shop_text' ),
		array(
			'{products}'   => count( $furnishow_items ),
			'{categories}' => count( $furnishow_terms ),
		)
	);
} else {
	$furnishow_eyebrow = is_search() ? __( '*Search results', 'furnishow' ) : __( '*Category', 'furnishow' );
	$furnishow_title   = is_search() ? get_search_query( false ) : $furnishow_term->name;
	$furnishow_text    = $furnishow_term && $furnishow_term->description
		? $furnishow_term->description
		/* translators: %d: number of products. */
		: sprintf( _n( '%d piece.', '%d pieces.', count( $furnishow_items ), 'furnishow' ), count( $furnishow_items ) );
}
$furnishow_picture = $furnishow_category ? furnishow_category_image_url( $furnishow_category->term_id ) : '';
$furnishow_hero    = furnishow_image_url( furnishow_setting( 'shop_image' ) );
$furnishow_chevron = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
?>
<main id="main" class="site-main shop-fw">
	<header class="cat-hero">
		<div class="cat-hero-copy">
			<nav class="crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'furnishow' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'furnishow' ); ?></a> /
				<?php if ( ! $furnishow_is_shop ) : ?>
					<a href="<?php echo esc_url( $furnishow_shop_url ); ?>"><?php esc_html_e( 'Shop', 'furnishow' ); ?></a> /
				<?php endif; ?>
				<?php echo esc_html( $furnishow_title ); ?>
			</nav>
			<?php if ( $furnishow_eyebrow ) : ?>
				<span class="eyebrow"><?php echo esc_html( $furnishow_eyebrow ); ?></span>
			<?php endif; ?>
			<h1><?php echo esc_html( $furnishow_title ); ?></h1>
			<div class="cat-hero-text"><?php echo wp_kses_post( wpautop( $furnishow_text ) ); ?></div>
		</div>
		<div class="cat-hero-pic"><img src="<?php echo esc_url( $furnishow_picture ? $furnishow_picture : $furnishow_hero ); ?>" alt="" fetchpriority="high"></div>
	</header>

	<div class="wrap" data-shop>
		<?php wc_print_notices(); ?>

		<?php if ( $furnishow_is_shop && furnishow_setting( 'shop_circles' ) ) : ?>
			<nav class="sa-cats" aria-label="<?php esc_attr_e( 'Categories', 'furnishow' ); ?>">
				<a class="sa-cat on" href="<?php echo esc_url( $furnishow_shop_url ); ?>" data-all>
					<span class="sa-cat-photo"><img src="<?php echo esc_url( $furnishow_hero ); ?>" alt="" loading="lazy"><em><?php esc_html_e( 'All', 'furnishow' ); ?></em></span>
					<b><?php esc_html_e( 'All products', 'furnishow' ); ?></b>
					<small><?php echo count( $furnishow_items ); ?></small>
				</a>
				<?php foreach ( $furnishow_flags as $furnishow_key => $furnishow_flag ) : ?>
					<a class="sa-cat" href="<?php echo esc_url( add_query_arg( 'filter', $furnishow_key, $furnishow_shop_url ) ); ?>" data-flag="<?php echo esc_attr( $furnishow_key ); ?>">
						<span class="sa-cat-photo sa-cat-flag"><img src="<?php echo esc_url( $furnishow_flag['image'] ); ?>" alt="" loading="lazy"><em><i aria-hidden="true"><?php echo esc_html( $furnishow_flag['icon'] ); ?></i><?php echo esc_html( $furnishow_flag['short'] ); ?></em></span>
						<b><?php echo esc_html( $furnishow_flag['label'] ); ?></b>
						<small><?php echo (int) $furnishow_flag['count']; ?></small>
					</a>
				<?php endforeach; ?>
				<?php foreach ( $furnishow_terms as $furnishow_row ) : ?>
					<a class="sa-cat" href="<?php echo esc_url( get_term_link( $furnishow_row ) ); ?>" data-cat="<?php echo esc_attr( $furnishow_row->slug ); ?>">
						<img src="<?php echo esc_url( furnishow_category_image_url( $furnishow_row->term_id ) ); ?>" alt="" loading="lazy">
						<b><?php echo esc_html( $furnishow_row->name ); ?></b>
						<small><?php echo (int) $furnishow_row->count; ?></small>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="sa">
			<aside class="sa-side" id="shop-filters" aria-label="<?php esc_attr_e( 'Filters', 'furnishow' ); ?>">
				<div class="sa-side-head">
					<b><?php esc_html_e( 'Filters', 'furnishow' ); ?></b>
					<button type="button" class="sa-clear" data-clear hidden><?php esc_html_e( 'Clear all', 'furnishow' ); ?></button>
					<button type="button" class="sa-close" data-drawer="close" aria-label="<?php esc_attr_e( 'Close filters', 'furnishow' ); ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
				</div>

				<div class="sa-search">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
					<input type="search" placeholder="<?php esc_attr_e( 'Search products', 'furnishow' ); ?>" aria-label="<?php esc_attr_e( 'Search products', 'furnishow' ); ?>" data-search>
				</div>

				<details class="sa-sec" open>
					<summary><span><?php esc_html_e( 'New & Best Sellers', 'furnishow' ); ?> <b class="sa-sec-count" data-count="flags" hidden></b></span><?php echo $furnishow_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?></summary>
					<div class="sa-sec-body sa-flags">
						<?php foreach ( $furnishow_flags as $furnishow_key => $furnishow_flag ) : ?>
							<button type="button" data-flag="<?php echo esc_attr( $furnishow_key ); ?>" aria-pressed="false"><i aria-hidden="true"><?php echo esc_html( $furnishow_flag['icon'] ); ?></i><span><?php echo esc_html( $furnishow_flag['label'] ); ?></span><small></small></button>
						<?php endforeach; ?>
						<button type="button" data-flag="saved" aria-pressed="false" hidden><i aria-hidden="true">♥</i><span><?php esc_html_e( 'Saved by you', 'furnishow' ); ?></span><small></small></button>
					</div>
				</details>

				<?php if ( $furnishow_groups ) : ?>
					<details class="sa-sec" open>
						<summary><span><?php esc_html_e( 'Category', 'furnishow' ); ?> <b class="sa-sec-count" data-count="cats" hidden></b></span><?php echo $furnishow_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?></summary>
						<div class="sa-sec-body">
							<?php if ( $furnishow_is_shop || is_search() ) : ?>
								<?php foreach ( $furnishow_groups as $furnishow_group ) : ?>
									<div class="sa-group">
										<label class="sa-check sa-check-group"><input type="checkbox" value="<?php echo esc_attr( $furnishow_group['term']->slug ); ?>" <?php echo $furnishow_group['children'] ? 'data-group' : 'data-cat'; ?>><span><?php echo esc_html( $furnishow_group['term']->name ); ?></span><small></small></label>
										<?php foreach ( $furnishow_group['children'] as $furnishow_row ) : ?>
											<label class="sa-check sa-check-sub"><input type="checkbox" value="<?php echo esc_attr( $furnishow_row->slug ); ?>" data-cat><span><?php echo esc_html( $furnishow_row->name ); ?></span><small></small></label>
										<?php endforeach; ?>
									</div>
								<?php endforeach; ?>
							<?php else : ?>
								<div class="sa-links">
									<?php foreach ( $furnishow_terms as $furnishow_row ) : ?>
										<?php $furnishow_current = $furnishow_category && $furnishow_category->term_id === $furnishow_row->term_id; ?>
										<a href="<?php echo esc_url( get_term_link( $furnishow_row ) ); ?>"<?php echo $furnishow_current ? ' class="on" aria-current="page"' : ''; ?>><span><?php echo esc_html( $furnishow_row->name ); ?></span><small><?php echo (int) $furnishow_row->count; ?></small></a>
									<?php endforeach; ?>
									<a class="sa-links-all" href="<?php echo esc_url( $furnishow_shop_url ); ?>"><?php esc_html_e( 'Shop all categories', 'furnishow' ); ?> &rarr;</a>
								</div>
							<?php endif; ?>
						</div>
					</details>
				<?php endif; ?>

				<?php if ( $furnishow_ceil > $furnishow_floor ) : ?>
					<details class="sa-sec" open>
						<summary><span><?php esc_html_e( 'Price', 'furnishow' ); ?> <b class="sa-sec-count" data-count="price" hidden></b></span><?php echo $furnishow_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?></summary>
						<div class="sa-sec-body" data-price>
							<div class="sa-range">
								<?php foreach ( array( $furnishow_floor => __( 'Minimum price', 'furnishow' ), $furnishow_ceil => __( 'Maximum price', 'furnishow' ) ) as $furnishow_value => $furnishow_label ) : ?>
									<input type="range" min="<?php echo (int) $furnishow_floor; ?>" max="<?php echo (int) $furnishow_ceil; ?>" value="<?php echo (int) $furnishow_value; ?>" autocomplete="off" aria-label="<?php echo esc_attr( $furnishow_label ); ?>">
								<?php endforeach; ?>
							</div>
							<div class="sa-price-vals">
								<label><small><?php esc_html_e( 'Min', 'furnishow' ); ?></small><input type="number" value="<?php echo (int) $furnishow_floor; ?>" autocomplete="off"></label>
								<span>–</span>
								<label><small><?php esc_html_e( 'Max', 'furnishow' ); ?></small><input type="number" value="<?php echo (int) $furnishow_ceil; ?>" autocomplete="off"></label>
							</div>
							<?php if ( count( $furnishow_ranges ) > 1 ) : ?>
								<div class="sa-chips">
									<?php foreach ( $furnishow_ranges as list( $furnishow_from, $furnishow_to, $furnishow_label ) ) : ?>
										<button type="button" data-from="<?php echo (int) $furnishow_from; ?>" data-to="<?php echo (int) $furnishow_to; ?>" aria-pressed="false"><?php echo esc_html( $furnishow_label ); ?></button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</details>
				<?php endif; ?>

				<?php foreach ( furnishow_shop_attributes( $furnishow_items ) as $furnishow_label => $furnishow_values ) : ?>
					<?php $furnishow_colours = furnishow_is_colour( $furnishow_label ); ?>
					<details class="sa-sec" open>
						<summary><span><?php echo esc_html( $furnishow_label ); ?> <b class="sa-sec-count" data-count="<?php echo esc_attr( $furnishow_label ); ?>" hidden></b></span><?php echo $furnishow_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?></summary>
						<div class="sa-sec-body <?php echo $furnishow_colours ? 'sa-swatches' : 'sa-chips'; ?>">
							<?php foreach ( $furnishow_values as $furnishow_value ) : ?>
								<button type="button" data-attr="<?php echo esc_attr( $furnishow_label ); ?>" value="<?php echo esc_attr( $furnishow_value ); ?>" aria-pressed="false">
									<?php if ( $furnishow_colours ) : ?>
										<span class="dot" style="background:<?php echo esc_attr( furnishow_swatch( $furnishow_value ) ); ?>"></span>
									<?php endif; ?>
									<?php echo esc_html( $furnishow_value ); ?>
									<?php echo $furnishow_colours ? '<small></small>' : ''; ?>
								</button>
							<?php endforeach; ?>
						</div>
					</details>
				<?php endforeach; ?>

				<button type="button" class="sa-show" data-drawer="close"></button>
			</aside>
			<button type="button" class="sa-scrim" data-drawer="close" aria-label="<?php esc_attr_e( 'Close filters', 'furnishow' ); ?>" hidden></button>

			<div class="sa-main">
				<div class="sa-bar">
					<button type="button" class="sa-filter-btn" data-drawer="open" aria-controls="shop-filters"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg><span data-filter-label><?php esc_html_e( 'Filters', 'furnishow' ); ?></span></button>
					<span class="sa-total" role="status" data-total>
						<?php
						/* translators: %d: number of products. */
						echo esc_html( sprintf( _n( '%d product', '%d products', count( $furnishow_items ), 'furnishow' ), count( $furnishow_items ) ) );
						?>
					</span>
					<div class="sa-bar-right">
						<div class="sa-density" role="group" aria-label="<?php esc_attr_e( 'Products per row', 'furnishow' ); ?>">
							<?php foreach ( array( 2, 3, 4 ) as $furnishow_columns ) : ?>
								<button type="button" value="<?php echo (int) $furnishow_columns; ?>" aria-pressed="<?php echo 3 === $furnishow_columns ? 'true' : 'false'; ?>" aria-label="<?php echo (int) $furnishow_columns; ?>"><?php echo str_repeat( '<i></i>', $furnishow_columns ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?></button>
							<?php endforeach; ?>
						</div>
						<label class="sa-sort"><span><?php esc_html_e( 'Sort', 'furnishow' ); ?></span>
							<select data-sort autocomplete="off">
								<option value="featured"><?php esc_html_e( 'Featured', 'furnishow' ); ?></option>
								<option value="new"><?php esc_html_e( 'New arrivals first', 'furnishow' ); ?></option>
								<option value="low"><?php esc_html_e( 'Price: low to high', 'furnishow' ); ?></option>
								<option value="high"><?php esc_html_e( 'Price: high to low', 'furnishow' ); ?></option>
								<option value="az"><?php esc_html_e( 'Name: A to Z', 'furnishow' ); ?></option>
							</select>
						</label>
					</div>
				</div>

				<div class="sa-active" data-chips hidden></div>

				<div class="sa-grid">
					<?php array_map( 'furnishow_shop_card', $furnishow_items ); ?>
				</div>

				<div class="sa-empty" data-empty <?php echo $furnishow_items ? 'hidden' : ''; ?>>
					<b><?php esc_html_e( 'No products match.', 'furnishow' ); ?></b>
					<p><?php esc_html_e( 'Try removing a filter, or look at all products.', 'furnishow' ); ?></p>
					<?php if ( $furnishow_items ) : ?>
						<button type="button" data-clear><?php esc_html_e( 'Clear all filters', 'furnishow' ); ?></button>
					<?php else : ?>
						<a class="sa-empty-all" href="<?php echo esc_url( $furnishow_shop_url ); ?>"><?php esc_html_e( 'Shop all categories', 'furnishow' ); ?></a>
					<?php endif; ?>
					<?php if ( furnishow_whatsapp_url() ) : ?>
						<a href="<?php echo esc_url( furnishow_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask us on WhatsApp', 'furnishow' ); ?></a>
					<?php endif; ?>
				</div>

				<?php woocommerce_pagination(); ?>
			</div>
		</div>
	</div>
	<?php get_template_part( 'template-parts/shop/quick-view' ); ?>
</main>
<?php
get_footer();
