<?php
/**
 * The "contact" page: studio details beside a message form.
 *
 * @package surface-shield
 */

get_header();
?>
<main id="ss-main" class="ss-solo">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="ss-book ss-book--contact" id="contact" aria-labelledby="ss-contact-title">
			<div class="ss-book__intro">
				<h1 id="ss-contact-title"><?php the_title(); ?></h1>
				<div class="ss-book__lede"><?php the_content(); ?></div>
				<?php surface_shield_studio_details( 'ss-details--dark' ); ?>
				<p class="ss-book__aside">
					<?php echo esc_html( surface_shield_text( 'contact_ready' ) ); ?>
					<a class="ss-link" href="<?php echo esc_url( surface_shield_book_url() ); ?>"><?php echo esc_html( surface_shield_text( 'form_send_book' ) ); ?></a>
				</p>
			</div>
			<?php surface_shield_form( 'contact' ); ?>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
