<?php
/**
 * Site-wide settings: contact details, footer, page headers and page setup.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the settings, grouped.
 *
 * @return array Group title => fields.
 */
function furnishow_settings_groups() {
	$links = array(
		'label' => furnishow_field( 'text', __( 'Text', 'furnishow' ) ),
		'url'   => furnishow_field( 'url', __( 'Link', 'furnishow' ) ),
	);

	return array(
		__( 'Contact details', 'furnishow' )  => array(
			'phone'         => furnishow_field( 'text', __( 'Phone', 'furnishow' ), '+92 300 7778889' ),
			'whatsapp'      => furnishow_field( 'text', __( 'WhatsApp number (empty = no WhatsApp buttons)', 'furnishow' ), '923007778889' ),
			'address'       => furnishow_field( 'text', __( 'Address', 'furnishow' ), '138, CCA, Sector DD, Phase 4, DHA, Lahore, Pakistan' ),
			'map_url'       => furnishow_field( 'url', __( 'Google Maps link', 'furnishow' ), 'https://maps.app.goo.gl/hRc91YYFbfuPUAve9' ),
			'enquiry_email' => furnishow_field( 'text', __( 'Send enquiries to this email (empty = site admin email)', 'furnishow' ) ),
			'facebook'      => furnishow_field( 'url', 'Facebook', 'https://www.facebook.com/furnishowlahore/' ),
			'instagram'     => furnishow_field( 'url', 'Instagram', 'https://www.instagram.com/furnishow_official/' ),
			'pinterest'     => furnishow_field( 'url', 'Pinterest', 'https://www.pinterest.com/furnishow/' ),
		),
		__( 'Footer', 'furnishow' )           => array(
			'footer_logo'      => furnishow_field( 'image', __( 'Logo (empty = the white Furnishow logo)', 'furnishow' ) ),
			'footer_text'      => furnishow_field( 'textarea', __( 'About text', 'furnishow' ), 'Quality furniture designed to transform your living spaces with timeless style, comfort, and exceptional craftsmanship.' ),
			'footer_title1'    => furnishow_field( 'text', __( 'Title of the second column', 'furnishow' ), 'Quick Links' ),
			'footer_links'     => furnishow_field(
				'repeater',
				__( 'Links of the second column', 'furnishow' ),
				array(
					array(
						'label' => 'About Us',
						'url'   => '/about-us/',
					),
					array(
						'label' => 'Shop',
						'url'   => '/shop/',
					),
					array(
						'label' => 'Blog',
						'url'   => '/blog/',
					),
					array(
						'label' => 'Contact',
						'url'   => '/contact/',
					),
				),
				array( 'fields' => $links )
			),
			'footer_title2'    => furnishow_field( 'text', __( 'Title of the third column', 'furnishow' ), 'Collection' ),
			'footer_links2'    => furnishow_field(
				'repeater',
				__( 'Links of the third column', 'furnishow' ),
				array(
					array(
						'label' => 'Sofa Sets',
						'url'   => '/product-category/sofa-sets/',
					),
					array(
						'label' => 'Dining Tables',
						'url'   => '/product-category/dining-tables/',
					),
					array(
						'label' => 'TV Console',
						'url'   => '/product-category/tv-console/',
					),
					array(
						'label' => 'End Tables',
						'url'   => '/product-category/end-tables/',
					),
				),
				array( 'fields' => $links )
			),
			'newsletter_title' => furnishow_field( 'text', __( 'Newsletter title', 'furnishow' ), 'Newsletter' ),
			'newsletter_text'  => furnishow_field( 'text', __( 'Newsletter text', 'furnishow' ), 'Discover new arrivals, trends, and exclusive offers.' ),
			'newsletter_form'  => furnishow_field( 'text', __( 'Newsletter form shortcode (optional)', 'furnishow' ), '', array( 'help' => __( 'Empty = the Mailchimp for WordPress form when that plugin is active, otherwise a built-in form that saves emails under Enquiries.', 'furnishow' ) ) ),
			'copyright'        => furnishow_field( 'text', __( 'Copyright line', 'furnishow' ), 'Furnishow. All Rights Reserved. Designed by' ),
			'credit'           => furnishow_field( 'text', __( 'Designer name', 'furnishow' ), 'PENAXIS' ),
			'credit_url'       => furnishow_field( 'url', __( 'Designer link', 'furnishow' ), 'https://www.penaxis.com/' ),
		),
		__( 'Shop and blog', 'furnishow' )    => array(
			'shop_image'    => furnishow_field( 'image', __( 'Shop header image', 'furnishow' ), 'theme:header-shop.webp' ),
			'blog_image'    => furnishow_field( 'image', __( 'Blog header image', 'furnishow' ), 'theme:header-blog.webp' ),
			'wishlist_url'  => furnishow_field( 'url', __( 'Wishlist page link', 'furnishow' ), '/wishlist/' ),
			'enquire'       => furnishow_field( 'checkbox', __( 'Show "Enquire on WhatsApp" on products', 'furnishow' ), 1 ),
			'benefits'      => furnishow_field(
				'repeater',
				__( 'Product page benefits', 'furnishow' ),
				array(
					array(
						'icon'  => 'styling',
						'title' => 'Styling Guidance',
						'text'  => 'Expert guidance for your interior.',
					),
					array(
						'icon'  => 'showroom',
						'title' => 'Showroom Visit',
						'text'  => 'Experience our furniture in person.',
					),
					array(
						'icon'  => 'custom',
						'title' => 'Custom Options',
						'text'  => 'Tailored to suit your requirements.',
					),
					array(
						'icon'  => 'delivery',
						'title' => 'Delivery Support',
						'text'  => 'Smooth delivery to your space.',
					),
				),
				array(
					'fields' => array(
						'icon'  => furnishow_field(
							'select',
							__( 'Icon', 'furnishow' ),
							'styling',
							array(
								'choices' => array(
									'styling'  => __( 'Pencil', 'furnishow' ),
									'showroom' => __( 'Shop', 'furnishow' ),
									'custom'   => __( 'Sliders', 'furnishow' ),
									'delivery' => __( 'Truck', 'furnishow' ),
								),
							)
						),
						'title' => furnishow_field( 'text', __( 'Title', 'furnishow' ) ),
						'text'  => furnishow_field( 'text', __( 'Text', 'furnishow' ) ),
					),
				)
			),
		),
	);
}

/**
 * Get one setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function furnishow_setting( $key ) {
	static $values = null;

	if ( null === $values ) {
		$values = furnishow_field_values( array_merge( ...array_values( furnishow_settings_groups() ) ), get_option( 'furnishow_settings' ) );
	}

	return $values[ $key ];
}

/**
 * Register the option.
 */
function furnishow_register_settings() {
	register_setting(
		'furnishow',
		'furnishow_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => function ( $raw ) {
				return furnishow_sanitize_fields( array_merge( ...array_values( furnishow_settings_groups() ) ), $raw );
			},
		)
	);
}
add_action( 'admin_init', 'furnishow_register_settings' );

/**
 * Add the Furnishow menu.
 */
function furnishow_admin_menu() {
	$hook = add_menu_page( 'Furnishow', 'Furnishow', 'manage_options', 'furnishow', 'furnishow_render_settings_page', 'dashicons-admin-home', 59 );
	add_action( 'load-' . $hook, fn() => add_action( 'admin_enqueue_scripts', 'furnishow_enqueue_field_assets' ) );
}
add_action( 'admin_menu', 'furnishow_admin_menu', 9 );

/**
 * Print the settings screen.
 */
function furnishow_render_settings_page() {
	$saved = get_option( 'furnishow_settings' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Furnishow settings', 'furnishow' ); ?></h1>
		<?php settings_errors(); ?>
		<?php furnishow_render_page_setup(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'furnishow' ); ?>
			<?php foreach ( furnishow_settings_groups() as $title => $fields ) : ?>
				<details class="fsf-section">
					<summary><span class="fsf-section__title"><?php echo esc_html( $title ); ?></span></summary>
					<div class="fsf-section__body"><?php furnishow_render_fields( $fields, furnishow_field_values( $fields, $saved ), 'furnishow_settings' ); ?></div>
				</details>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
