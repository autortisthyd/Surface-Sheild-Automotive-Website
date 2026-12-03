<?php
/**
 * Front page: the concours stage and the booking form.
 *
 * @package surface-shield
 */

get_header();

$ss_products = surface_shield_products();
$ss_first    = surface_shield_page_url( 'car-ppf-variants' );
$ss_first    = $ss_first ? $ss_first : ( $ss_products ? '#ss-' . $ss_products[0]['id'] : '#book' );
?>

<div class="ss-loader" id="ss-loader" aria-hidden="true">
	<div class="ss-loader__inner">
		<p class="ss-mark"><?php echo esc_html( surface_shield_brand() ); ?></p>
		<p class="ss-loader__count"><b data-ss-load>000</b></p>
		<span class="ss-loader__cut"><i></i><b></b></span>
		<p class="ss-loader__note"><?php echo esc_html( surface_shield_text( 'loader_note' ) ); ?></p>
	</div>
</div>

<canvas class="ss-stage" id="ss-stage" aria-hidden="true"></canvas>

<main id="ss-main">
	<section class="ss-show" id="ss-show" style="--n:<?php echo count( $ss_products ); ?>" aria-label="<?php esc_attr_e( 'The films', 'surface-shield' ); ?>">
		<div class="ss-pin">
			<div class="ss-veil" aria-hidden="true"></div>

			<div class="ss-hero">
				<h1><?php echo esc_html( surface_shield_text( 'hero_title' ) ); ?></h1>
				<p><?php echo esc_html( surface_shield_text( 'hero_text' ) ); ?></p>
				<div class="ss-hero__actions">
					<a class="ss-btn ss-btn--lg" href="#book"><?php echo esc_html( surface_shield_text( 'book_cta' ) ); ?></a>
					<a class="ss-link" href="<?php echo esc_url( $ss_first ); ?>"><?php echo esc_html( surface_shield_text( 'hero_link' ) ); ?></a>
				</div>
			</div>

			<?php
			foreach ( $ss_products as $i => $ss_product ) {
				surface_shield_class( $ss_product, $i );
			}
			?>

			<aside class="ss-sheet" id="ss-sheet" aria-label="<?php echo esc_attr( surface_shield_text( 'sheet_title' ) ); ?>">
				<header>
					<h2><?php echo esc_html( surface_shield_text( 'sheet_title' ) ); ?></h2>
					<p data-ss-product><?php echo $ss_products ? esc_html( $ss_products[0]['name'] ) : ''; ?></p>
				</header>
				<ol></ol>
				<footer>
					<p class="ss-sheet__pct"><b data-ss-pct>0</b><span>%</span></p>
					<p class="ss-sheet__count"><?php echo esc_html( surface_shield_text( 'sheet_bonded' ) ); ?> <b data-ss-count>0</b>/<b data-ss-total>0</b></p>
					<span class="ss-sheet__bar"><i></i></span>
				</footer>
			</aside>

			<p class="ss-hint"><?php echo esc_html( surface_shield_text( 'hint' ) ); ?></p>
		</div>

		<?php foreach ( $ss_products as $i => $ss_product ) : ?>
			<span class="ss-anchor" id="ss-<?php echo esc_attr( $ss_product['id'] ); ?>" style="--i:<?php echo (int) $i; ?>"></span>
		<?php endforeach; ?>
	</section>

	<?php surface_shield_booking(); ?>
</main>

<?php
get_footer();
