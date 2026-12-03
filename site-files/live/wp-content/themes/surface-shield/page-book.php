<?php
/**
 * The "book" page: the booking form on its own.
 *
 * @package surface-shield
 */

get_header();
?>
<main id="ss-main" class="ss-solo">
	<?php
	while ( have_posts() ) :
		the_post();
		surface_shield_booking( get_the_title(), apply_filters( 'the_content', get_the_content() ), 'h1' );
	endwhile;
	?>
</main>
<?php
get_footer();
