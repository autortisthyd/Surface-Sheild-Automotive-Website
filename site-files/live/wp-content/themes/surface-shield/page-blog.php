<?php
/**
 * The "blog" page: its title and intro come from the page in wp-admin, the
 * list is every published post. Written in Posts, like any WordPress blog; a
 * page template rather than the Reading setting, so it works whatever the
 * front page is set to.
 *
 * @package surface-shield
 */

$ss_posts = new WP_Query(
	array(
		'post_type'   => 'post',
		'post_status' => 'publish',
		'paged'       => max( 1, (int) get_query_var( 'paged' ) ),
	)
);

get_header();
?>
<main id="ss-main" class="ss-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="ss-page__doc ss-blog">
			<header class="ss-page__head">
				<?php the_title( '<h1>', '</h1>' ); ?>
				<div class="ss-blog__lede"><?php the_content(); ?></div>
			</header>
			<?php surface_shield_post_rows( $ss_posts ); ?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
