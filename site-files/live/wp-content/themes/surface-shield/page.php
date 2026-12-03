<?php
/**
 * Plain pages: Privacy Policy, Terms and Conditions, anything an editor adds.
 *
 * @package surface-shield
 */

get_header();
?>
<main id="ss-main" class="ss-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'ss-page__doc' ); ?>>
			<header class="ss-page__head">
				<?php the_title( '<h1>', '</h1>' ); ?>
				<p class="ss-page__meta">
					<?php
					/* translators: %s: date the page was last changed */
					printf( esc_html__( 'Last updated %s', 'surface-shield' ), '<time datetime="' . esc_attr( get_the_modified_date( 'c' ) ) . '">' . esc_html( get_the_modified_date() ) . '</time>' );
					?>
				</p>
			</header>
			<div class="ss-prose">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
