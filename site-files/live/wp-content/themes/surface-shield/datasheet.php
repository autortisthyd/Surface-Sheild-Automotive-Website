<?php
/**
 * A product's technical data sheet, built from its fields: one A4 page,
 * printed or saved as PDF from the browser. Served at /?ss_tds=<id> for every
 * product without an uploaded PDF.
 *
 * Included by surface_shield_tds_render(), which provides $product and $kind.
 *
 * @package surface-shield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ss_brand = surface_shield_brand();
$ss_ppf   = 'ppf' === $kind;
$ss_name  = ucwords( strtolower( $ss_brand ) ) . ' ' . surface_shield_label( $product );
list( $ss_figures, $ss_sample ) = surface_shield_datasheet( $product, $kind );

$ss_rows = array( array( __( 'Category', 'surface-shield' ), $ss_ppf ? __( 'Paint protection film', 'surface-shield' ) : __( 'Nano-coating', 'surface-shield' ) ) );
if ( $ss_ppf && ! empty( $product['appearance'] ) ) {
	$ss_rows[] = array( surface_shield_text( 'finish_label' ), $product['appearance'] );
}
$ss_rows   = array_merge( $ss_rows, $ss_figures );
$ss_rows[] = array( __( 'Warranty', 'surface-shield' ), $product['warranty'] ? surface_shield_warranty_label( $product ) . ', ' . __( 'with registered installation', 'surface-shield' ) : __( 'On request', 'surface-shield' ) );

$ss_suits = $ss_ppf
	? array_filter( array( isset( $product['ideal'] ) ? $product['ideal'] : '' ) )
	: ( isset( $product['suitable'] ) ? (array) $product['suitable'] : array() );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php echo esc_html( sprintf( /* translators: %s: product name */ __( '%s — technical data sheet', 'surface-shield' ), $ss_name ) ); ?></title>
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/icon.svg' ); ?>" type="image/svg+xml">
<style>
	@font-face { font-family: "Archivo"; src: url("<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/archivo-latin.woff2' ); ?>") format("woff2"); font-weight: 100 900; font-stretch: 62% 125%; }
	@page { size: A4; margin: 0; }
	* { box-sizing: border-box; }
	:root { --green: #1b2e21; --ink: #101a14; --ink-2: #5a645e; --rule: #cfd4d0; --accent: <?php echo esc_attr( $product['accent'] ); ?>; }
	body { margin: 0; padding: 2rem 1rem; background: #dfe3e1; color: var(--ink); font-family: "Archivo", "Helvetica Neue", Arial, sans-serif; -webkit-font-smoothing: antialiased; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
	.page { width: 210mm; min-height: 297mm; margin: 0 auto 2rem; background: #fff; display: flex; flex-direction: column; box-shadow: 0 24px 48px -32px rgba(16, 26, 20, 0.45); }
	.band { display: flex; align-items: flex-end; justify-content: space-between; gap: 6mm; padding: 10mm 16mm 7mm; background: var(--green); color: #e7eae5; border-bottom: 2mm solid var(--accent); }
	.band p { margin: 0; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; opacity: 0.8; }
	.band h1 { margin: 2mm 0 0; font-size: 1.6rem; font-weight: 800; font-stretch: 112%; letter-spacing: 0.01em; color: #fff; }
	.band .code { font-size: 0.9rem; letter-spacing: 0.12em; }
	main { flex: 1; padding: 9mm 16mm 0; }
	.sample { margin: 0 0 6mm; padding: 2.5mm 4mm; border-left: 3px solid #b00d18; background: #fbeeee; font-size: 0.8rem; font-weight: 650; color: #8a0c14; }
	h2 { margin: 0; font-size: 1.9rem; font-weight: 800; font-stretch: 112%; line-height: 1.05; letter-spacing: -0.02em; }
	.series { display: flex; align-items: center; gap: 3mm; margin: 3mm 0 0; font-size: 0.78rem; font-weight: 650; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-2); }
	.series i { width: 9mm; height: 2.5mm; background: var(--accent); box-shadow: inset 0 0 0 1px rgba(16, 26, 20, 0.2); }
	.blurb { max-width: 150mm; margin: 5mm 0 8mm; font-size: 1rem; line-height: 1.55; }
	h3 { margin: 0 0 3mm; padding-bottom: 2mm; border-bottom: 1px solid var(--ink); font-size: 0.72rem; font-weight: 750; letter-spacing: 0.14em; text-transform: uppercase; }
	dl { margin: 0 0 8mm; }
	dl div { display: grid; grid-template-columns: 62mm 1fr; gap: 4mm; padding: 2.2mm 0; border-bottom: 1px solid var(--rule); font-size: 0.86rem; }
	dt { font-weight: 650; color: var(--ink-2); }
	dd { margin: 0; }
	.cols { display: grid; grid-template-columns: 1fr 1fr; gap: 10mm; }
	ul { margin: 0; padding: 0; list-style: none; font-size: 0.86rem; line-height: 1.45; }
	li { display: flex; gap: 2.5mm; margin-bottom: 1.4mm; }
	li::before { content: ""; flex: none; width: 1.6mm; height: 1.6mm; margin-top: 0.5em; border-radius: 50%; background: var(--accent); box-shadow: inset 0 0 0 1px rgba(16, 26, 20, 0.3); }
	footer { margin: 8mm 16mm 0; padding: 4mm 0 10mm; border-top: 1px solid var(--ink); font-size: 0.7rem; line-height: 1.5; color: var(--ink-2); }
	.print { display: block; margin: 0 auto; padding: 0.9rem 1.4rem; border: 1px solid var(--green); border-radius: 2px; background: #fff; color: var(--green); font: inherit; font-size: 0.72rem; font-weight: 650; letter-spacing: 0.11em; text-transform: uppercase; cursor: pointer; }
	@media screen and (max-width: 220mm) {
		body { padding: 0; }
		.page { width: auto; min-height: 0; margin: 0; box-shadow: none; }
		.band { padding: 7mm 5mm 5mm; }
		.band h1 { font-size: 1.15rem; }
		main { padding: 6mm 5mm 0; }
		h2 { font-size: 1.5rem; }
		dl div { grid-template-columns: 1fr; gap: 0.5mm; }
		.cols { grid-template-columns: 1fr; gap: 0; }
		footer { margin: 6mm 5mm 0; }
		.print { position: sticky; bottom: 0; width: 100%; padding: 1.1rem; border: 0; border-radius: 0; background: var(--green); color: #fff; font-size: 0.8rem; }
	}
	@media print { body { padding: 0; background: #fff; } .page { margin: 0; box-shadow: none; } .print { display: none; } }
</style>
</head>
<body>
	<article class="page">
		<header class="band">
			<div>
				<p><?php echo esc_html( $ss_brand ); ?></p>
				<h1><?php esc_html_e( 'Technical data sheet', 'surface-shield' ); ?></h1>
			</div>
			<p class="code"><?php echo esc_html( $product['code'] ); ?></p>
		</header>
		<main>
			<?php if ( $ss_sample ) : ?>
				<p class="sample"><?php esc_html_e( 'Sample figures — replace them on the product in wp-admin before launch.', 'surface-shield' ); ?></p>
			<?php endif; ?>
			<h2><?php echo esc_html( $ss_name ); ?></h2>
			<p class="series"><i></i><?php echo esc_html( $ss_ppf ? $product['series'] : sprintf( /* translators: %s: surface */ __( '%s protection', 'surface-shield' ), $product['series'] ) ); ?></p>
			<p class="blurb"><?php echo esc_html( $product['blurb'] ); ?></p>

			<h3><?php esc_html_e( 'Product data', 'surface-shield' ); ?></h3>
			<dl>
				<?php foreach ( $ss_rows as $ss_row ) : ?>
					<div><dt><?php echo esc_html( $ss_row[0] ); ?></dt><dd><?php echo esc_html( $ss_row[1] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>

			<div class="cols">
				<section>
					<h3><?php echo esc_html( surface_shield_text( 'benefits_title' ) ); ?></h3>
					<ul>
						<?php foreach ( (array) $product['benefits'] as $ss_item ) : ?>
							<li><?php echo esc_html( $ss_item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
				<section>
					<h3><?php echo esc_html( surface_shield_text( $ss_ppf ? 'ideal_title' : 'suitable_title' ) ); ?></h3>
					<ul>
						<?php foreach ( $ss_suits as $ss_item ) : ?>
							<li><?php echo esc_html( $ss_item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
			</div>
		</main>
		<footer><?php echo esc_html( str_replace( '{brand}', $ss_brand, surface_shield_text( 'tds_footer' ) ) ); ?></footer>
	</article>
	<button class="print" type="button" onclick="window.print()"><?php esc_html_e( 'Print / Save as PDF', 'surface-shield' ); ?></button>
</body>
</html>
