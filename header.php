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
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'furnishow' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">
		<?php furnishow_site_brand(); ?>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false">
				<?php esc_html_e( 'Menu', 'furnishow' ); ?>
			</button>
			<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'furnishow' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'depth'          => 2,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</header>
