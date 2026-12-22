<?php
/**
 * One-click page setup: gives the site's pages their Furnishow layouts, and can undo it.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

const FURNISHOW_OLD_TEMPLATE_META = '_furnishow_previous_template';

/**
 * Print the page setup box on the settings screen.
 */
function furnishow_render_page_setup() {
	$has_old = false;
	?>
	<h2><?php esc_html_e( 'Pages', 'furnishow' ); ?></h2>
	<table class="widefat striped" style="max-width:760px">
		<thead><tr><th><?php esc_html_e( 'Layout', 'furnishow' ); ?></th><th><?php esc_html_e( 'Page', 'furnishow' ); ?></th><th></th></tr></thead>
		<tbody>
			<?php foreach ( furnishow_page_layouts() as $template => $layout ) : ?>
				<?php
				$page    = get_page_by_path( $layout['slug'] );
				$active  = $page && get_post_meta( $page->ID, '_wp_page_template', true ) === $template;
				$has_old = $has_old || ( $page && metadata_exists( 'post', $page->ID, FURNISHOW_OLD_TEMPLATE_META ) );
				?>
				<tr>
					<td><?php echo esc_html( $layout['label'] ); ?></td>
					<td>
						<?php
						if ( ! $page ) {
							esc_html_e( 'No page yet: will be created as a draft', 'furnishow' );
						} elseif ( $active ) {
							echo esc_html( $page->post_title );
						} else {
							/* translators: %s: page title. */
							printf( esc_html__( '%s (still on its old design)', 'furnishow' ), esc_html( $page->post_title ) );
						}
						?>
					</td>
					<td>
						<?php if ( $active ) : ?>
							<a href="<?php echo esc_url( get_edit_post_link( $page ) ); ?>"><?php esc_html_e( 'Edit', 'furnishow' ); ?></a> |
							<a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php esc_html_e( 'View', 'furnishow' ); ?></a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:15px 0 30px">
		<input type="hidden" name="action" value="furnishow_setup_pages">
		<?php wp_nonce_field( 'furnishow_setup_pages' ); ?>
		<button class="button button-primary" name="mode" value="apply"><?php esc_html_e( 'Use the Furnishow layouts on these pages', 'furnishow' ); ?></button>
		<?php if ( $has_old ) : ?>
			<button class="button" name="mode" value="undo"><?php esc_html_e( 'Undo: go back to the old templates', 'furnishow' ); ?></button>
		<?php endif; ?>
		<p class="description"><?php esc_html_e( 'Your old page content is kept and is not changed.', 'furnishow' ); ?></p>
	</form>
	<?php
}

/**
 * Apply or undo the layouts.
 */
function furnishow_handle_page_setup() {
	check_admin_referer( 'furnishow_setup_pages' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'furnishow' ), 403 );
	}

	$undo = isset( $_POST['mode'] ) && 'undo' === $_POST['mode'];

	foreach ( furnishow_page_layouts() as $template => $layout ) {
		$page = get_page_by_path( $layout['slug'] );

		if ( $undo ) {
			if ( $page && metadata_exists( 'post', $page->ID, FURNISHOW_OLD_TEMPLATE_META ) ) {
				update_post_meta( $page->ID, '_wp_page_template', get_post_meta( $page->ID, FURNISHOW_OLD_TEMPLATE_META, true ) );
				delete_post_meta( $page->ID, FURNISHOW_OLD_TEMPLATE_META );
			}
			continue;
		}

		if ( ! $page ) {
			wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'draft',
					'post_name'   => $layout['slug'],
					'post_title'  => trim( strstr( $layout['label'], ' ' ) ),
					'meta_input'  => array( '_wp_page_template' => $template ),
				)
			);
			continue;
		}

		$current = (string) get_post_meta( $page->ID, '_wp_page_template', true );
		if ( $current !== $template ) {
			update_post_meta( $page->ID, FURNISHOW_OLD_TEMPLATE_META, $current ? $current : 'default' );
			update_post_meta( $page->ID, '_wp_page_template', $template );
		}
	}

	wp_safe_redirect( admin_url( 'admin.php?page=furnishow' ) );
	exit;
}
add_action( 'admin_post_furnishow_setup_pages', 'furnishow_handle_page_setup' );
