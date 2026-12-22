<?php
/**
 * Pages built from sections (home pages, about, contact, FAQs, coming soon).
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="sections">
	<?php furnishow_render_sections( get_queried_object_id() ); ?>
</main>
<?php
get_footer();
