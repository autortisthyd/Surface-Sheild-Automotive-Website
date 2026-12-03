<?php
/**
 * /car-ppf-variants/ — the five films for a car's painted body.
 *
 * Only the car films live here. The four surface coatings have their own page
 * because they are not car-only products.
 *
 * @package surface-shield
 */

get_header();

$ss_films    = surface_shield_products();
$ss_coatings = surface_shield_page_url( 'surface-protection-coatings' );
$ss_care     = surface_shield_page_url( 'aftercare' );

$ss_coverage = surface_shield_rows( 'ppf_cover_rows' );
$ss_steps    = surface_shield_rows( 'ppf_steps_rows' );
?>
<main id="ss-main" class="ss-products">

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="ss-products__head">
			<p class="ss-products__kicker"><?php echo esc_html( surface_shield_text( 'ppf_kicker' ) ); ?></p>
			<h1><?php the_title(); ?></h1>
			<div class="ss-products__lede"><?php the_content(); ?></div>
			<?php if ( $ss_coatings ) : ?>
				<p class="ss-products__cross">
					<?php echo esc_html( surface_shield_text( 'ppf_cross' ) ); ?>
					<a class="ss-link" href="<?php echo esc_url( $ss_coatings ); ?>"><?php echo esc_html( surface_shield_text( 'ppf_cross_link' ) ); ?></a>
				</p>
			<?php endif; ?>
		</header>
	<?php endwhile; ?>

	<div class="ss-cards">
		<?php
		foreach ( $ss_films as $ss_film ) {
			surface_shield_card( $ss_film, 'ppf' );
		}
		?>
	</div>

	<?php surface_shield_compare( $ss_films, surface_shield_text( 'ppf_compare' ) ); ?>

	<section class="ss-panel" aria-labelledby="ss-what">
		<h2 id="ss-what"><?php echo esc_html( surface_shield_text( 'ppf_what_title' ) ); ?></h2>
		<div class="ss-panel__body">
			<?php echo surface_shield_prose( 'ppf_what_body' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in surface_shield_prose(). ?>
			<?php if ( $ss_coatings ) : ?>
				<p><a class="ss-link" href="<?php echo esc_url( $ss_coatings ); ?>"><?php echo esc_html( surface_shield_text( 'ppf_what_link' ) ); ?></a></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="ss-panel" aria-labelledby="ss-coverage">
		<h2 id="ss-coverage"><?php echo esc_html( surface_shield_text( 'ppf_cover_title' ) ); ?></h2>
		<dl class="ss-coverage">
			<?php foreach ( $ss_coverage as $ss_item ) : ?>
				<div>
					<dt><?php echo esc_html( $ss_item[0] ); ?></dt>
					<dd><?php echo esc_html( $ss_item[1] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</section>

	<section class="ss-panel" aria-labelledby="ss-install">
		<h2 id="ss-install"><?php echo esc_html( surface_shield_text( 'ppf_steps_title' ) ); ?></h2>
		<ol class="ss-steps">
			<?php foreach ( $ss_steps as $ss_step ) : ?>
				<li>
					<h3><?php echo esc_html( $ss_step[0] ); ?></h3>
					<p><?php echo esc_html( $ss_step[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php if ( $ss_care ) : ?>
			<p class="ss-panel__more"><a class="ss-link" href="<?php echo esc_url( $ss_care ); ?>"><?php echo esc_html( surface_shield_text( 'ppf_care_link' ) ); ?></a></p>
		<?php endif; ?>
	</section>

	<?php
	surface_shield_booking(
		surface_shield_text( 'ppf_book_title' ),
		surface_shield_prose( 'ppf_book_text' )
	);
	?>
</main>
<?php
get_footer();
