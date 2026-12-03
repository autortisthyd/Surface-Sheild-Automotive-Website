<?php
/**
 * One blog post: title and date in the sticky head, the article beside it,
 * then the previous and next posts.
 *
 * @package surface-shield
 */

$ss_blog = surface_shield_page_url( 'blog', home_url( '/' ) );

get_header();
?>
<main id="ss-main" class="ss-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'ss-page__doc ss-article' ); ?>>
			<header class="ss-page__head">
				<?php the_title( '<h1>', '</h1>' ); ?>
				<p class="ss-page__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">·</span>
					<?php echo esc_html( surface_shield_read_time() ); ?>
				</p>
				<p class="ss-article__back"><a class="ss-link" href="<?php echo esc_url( $ss_blog ); ?>"><?php esc_html_e( 'All articles', 'surface-shield' ); ?></a></p>
			</header>
			<div class="ss-prose">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="ss-article__image"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
				<?php
				$ss_prev = get_previous_post();
				$ss_next = get_next_post();
				?>
				<?php if ( $ss_prev || $ss_next ) : ?>
					<nav class="ss-article__nav" aria-label="<?php esc_attr_e( 'More articles', 'surface-shield' ); ?>">
						<?php if ( $ss_prev ) : ?>
							<a href="<?php echo esc_url( get_permalink( $ss_prev ) ); ?>"><span><?php esc_html_e( 'Previous', 'surface-shield' ); ?></span><?php echo esc_html( get_the_title( $ss_prev ) ); ?></a>
						<?php endif; ?>
						<?php if ( $ss_next ) : ?>
							<a class="ss-article__next" href="<?php echo esc_url( get_permalink( $ss_next ) ); ?>"><span><?php esc_html_e( 'Next', 'surface-shield' ); ?></span><?php echo esc_html( get_the_title( $ss_next ) ); ?></a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
