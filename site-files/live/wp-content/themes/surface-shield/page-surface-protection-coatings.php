<?php
/**
 * /surface-protection-coatings/ — the four coatings, one per surface.
 *
 * Separate from the car films on purpose: these are surface products, not car
 * products, and they suit vehicle interiors and non-automotive surfaces too.
 *
 * @package surface-shield
 */

get_header();

$ss_coatings = surface_shield_coatings();
$ss_ppf      = surface_shield_page_url( 'car-ppf-variants' );
$ss_combo    = implode( ' + ', array_map( 'surface_shield_label', $ss_coatings ) );
?>
<main id="ss-main" class="ss-products">

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="ss-products__head">
			<p class="ss-products__kicker"><?php echo esc_html( surface_shield_text( 'coat_kicker' ) ); ?></p>
			<h1><?php the_title(); ?></h1>
			<div class="ss-products__lede"><?php the_content(); ?></div>
			<?php if ( $ss_ppf ) : ?>
				<p class="ss-products__cross">
					<?php echo esc_html( surface_shield_text( 'coat_cross' ) ); ?>
					<a class="ss-link" href="<?php echo esc_url( $ss_ppf ); ?>"><?php echo esc_html( surface_shield_text( 'coat_cross_link' ) ); ?></a>
				</p>
			<?php endif; ?>
		</header>
	<?php endwhile; ?>

	<div class="ss-cards">
		<?php
		foreach ( $ss_coatings as $ss_coating ) {
			surface_shield_card( $ss_coating, 'coating' );
		}
		?>
	</div>

	<?php surface_shield_compare( $ss_coatings, surface_shield_text( 'coat_compare' ) ); ?>

	<section class="ss-panel" aria-labelledby="ss-combine">
		<h2 id="ss-combine"><?php echo esc_html( surface_shield_text( 'coat_combine' ) ); ?></h2>
		<div class="ss-panel__body">
			<p class="ss-combo"><?php echo esc_html( $ss_combo ); ?></p>
			<?php echo surface_shield_prose( 'coat_combine_b' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in surface_shield_prose(). ?>
		</div>
	</section>

	<?php
	surface_shield_booking(
		surface_shield_text( 'coat_book_title' ),
		surface_shield_prose( 'coat_book_text' )
	);
	?>
</main>
<?php
get_footer();
