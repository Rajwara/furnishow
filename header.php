<?php
/**
 * Document head and site header.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add( 'js' );</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'furnishow' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">
		<button class="icon-button nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'furnishow' ); ?>"><?php furnishow_icon( 'menu' ); ?></button>

		<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'furnishow' ); ?>">
			<button class="icon-button nav-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'furnishow' ); ?>"><?php furnishow_icon( 'close' ); ?></button>
			<?php get_search_form(); ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'furnishow_default_menu',
				)
			);
			?>
		</nav>

		<?php furnishow_site_brand(); ?>

		<ul class="header-tools">
			<li class="header-tools__search"><button class="icon-button" type="button" data-dialog="search-dialog" aria-label="<?php esc_attr_e( 'Search', 'furnishow' ); ?>"><?php furnishow_icon( 'search' ); ?></button></li>
			<?php
			if ( function_exists( 'furnishow_header_shop_tools' ) ) {
				furnishow_header_shop_tools();
			}
			?>
		</ul>
	</div>
</header>
