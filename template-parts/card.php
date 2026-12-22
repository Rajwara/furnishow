<?php
/**
 * Post card used in listings.
 *
 * @package Furnishow
 */

defined( 'ABSPATH' ) || exit;

$furnishow_heading = 'h3' === ( $args['heading'] ?? '' ) ? 'h3' : 'h2';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'large' ); ?></a>
	<?php endif; ?>
	<div class="card__body">
		<?php
		if ( 'post' === get_post_type() ) {
			furnishow_post_meta();
		}
		printf( '<%1$s class="card__title"><a href="%2$s">%3$s</a></%1$s>', esc_html( $furnishow_heading ), esc_url( get_permalink() ), esc_html( get_the_title() ) );
		the_excerpt();
		?>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'furnishow' ); ?><span class="screen-reader-text">: <?php the_title(); ?></span></a>
	</div>
</article>
