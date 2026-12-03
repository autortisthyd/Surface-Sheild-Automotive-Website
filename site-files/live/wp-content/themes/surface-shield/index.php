<?php
/**
 * Fallback for anything without its own template: post archives (category,
 * tag, date, author), which list like the blog page, and the 404.
 *
 * @package surface-shield
 */

get_header();
?>
<main id="ss-main" class="ss-page">
	<div class="ss-page__doc">
		<header class="ss-page__head">
			<h1>
				<?php
				if ( is_404() ) {
					echo esc_html( surface_shield_text( 'nf_title' ) );
				} elseif ( is_singular() ) {
					single_post_title();
				} else {
					echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
				}
				?>
			</h1>
		</header>
		<?php if ( ! is_404() && ! is_singular() && have_posts() ) : ?>
			<?php surface_shield_post_rows( $GLOBALS['wp_query'] ); ?>
		<?php else : ?>
			<div class="ss-prose">
				<?php if ( is_404() || ! have_posts() ) : ?>
					<p><?php echo esc_html( surface_shield_text( 'nf_text' ) ); ?></p>
					<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( surface_shield_text( 'nf_link' ) ); ?></a></p>
				<?php else : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
					?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
