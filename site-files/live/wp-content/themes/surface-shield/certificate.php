<?php
/**
 * The printable warranty certificate, laid out after the supplier's e-warranty:
 * page 1 is the certificate, pages 2-3 the after-care guide and the warranty
 * terms. Two certificates, by what was fitted — paint protection film or a
 * nano-coating — each with its own title, colours, care guide and exclusions.
 * Printed or saved as PDF from the browser, one A4 sheet per page.
 *
 * Included by surface_shield_warranty_certificate(), which provides $result.
 *
 * @package surface-shield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ss_brand  = surface_shield_brand();
$ss_studio = surface_shield_studio();
$ss_coat   = 'coating' === $result['kind'];
$ss_rows   = array(
	__( 'Name', 'surface-shield' )                 => $result['name'],
	__( 'Product name', 'surface-shield' )         => $result['product'],
	__( 'Coverage area', 'surface-shield' )        => $result['coverage'],
	__( 'Location of product application', 'surface-shield' ) => $result['location'],
	__( 'Date of installation', 'surface-shield' ) => $result['fit_date'],
	__( 'Warranty period', 'surface-shield' )      => surface_shield_warranty_label( array( 'warranty' => $result['years'] ) ),
	__( 'Warranty expiry date', 'surface-shield' ) => $result['expires'],
	__( 'Warranty no', 'surface-shield' )          => $result['reference'],
	( $ss_coat ? __( 'Vehicle / surface', 'surface-shield' ) : __( 'Vehicle details', 'surface-shield' ) ) => $result['vehicle'],
	__( 'Description / remark', 'surface-shield' ) => $result['remark'],
);

// After-care and terms, from Appearance → Customize → Site wording →
// Warranty certificates: page 2 is the care guide for what was fitted, page 3
// the terms.
// The ceramic paint and glass coatings carry their own, fuller care guide and
// terms. ponytail: matched by product slug; give products a "certificate
// text" field if more of them ever need their own.
$ss_text  = in_array( $result['product_id'], array( 'ceramicx', 'visionshield' ), true ) ? 'ceramic' : ( $ss_coat ? 'coat' : 'film' );
$ss_pages = array();
foreach ( array( 'care', 'terms' ) as $ss_part ) {
	// "===" in the text starts a new page of the same kind.
	$ss_page = array();
	foreach ( surface_shield_blocks( 'cert_' . $ss_part . '_' . $ss_text ) as $ss_block ) {
		if ( null === $ss_block ) {
			$ss_pages[] = array( $ss_part, $ss_page );
			$ss_page    = array();
		} else {
			$ss_page[] = $ss_block;
		}
	}
	$ss_pages[] = array( $ss_part, $ss_page );
}
$ss_pages = array_filter(
	$ss_pages,
	function ( $p ) {
		return (bool) $p[1];
	}
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/icon.svg' ); ?>" type="image/svg+xml">
<title><?php echo esc_html( sprintf( /* translators: 1: Paint protection film or Nano-coating, 2: brand name */ __( '%1$s warranty certificate — %2$s', 'surface-shield' ), $ss_coat ? __( 'Nano-coating', 'surface-shield' ) : __( 'Paint protection film', 'surface-shield' ), $ss_brand ) ); ?></title>
<style>
	@font-face { font-family: "Archivo"; src: url("<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/archivo-latin.woff2' ); ?>") format("woff2"); font-weight: 100 900; font-stretch: 62% 125%; }
	@page { size: A4; margin: 0; }
	* { box-sizing: border-box; }
	:root { --teal: #123c3d; --bronze: #9a7650; --ink: #303438; }
	/* The coating certificate wears deep blue and steel instead of teal and bronze, so the two are never mixed up. */
	.is-coating { --teal: #16307f; --bronze: #3a7fa3; }
	.kind { margin: 3mm 0 0; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.22em; text-transform: uppercase; text-align: center; color: var(--bronze); }
	body { margin: 0; padding: 2rem 1rem; background: #dfe3e1; color: var(--ink); font-family: "Archivo", "Helvetica Neue", Arial, sans-serif; -webkit-font-smoothing: antialiased; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
	/* The sheet: brand-colour corner bands behind a white card with a teal-to-bronze frame. */
	.page { position: relative; width: 210mm; min-height: 297mm; margin: 0 auto 2rem; padding: 11mm; background:
		linear-gradient(135deg, var(--teal) 0 9%, transparent 9% 11%, var(--bronze) 11% 12.5%, transparent 12.5% 87.5%, var(--bronze) 87.5% 89%, transparent 89% 91%, var(--teal) 91%), #eef1ef;
		box-shadow: 0 24px 48px -32px rgba(16, 26, 20, 0.45); }
	.card { min-height: calc(297mm - 22mm); padding: 12mm 16mm; background: #fff; border: 3mm solid; border-image: linear-gradient(90deg, var(--teal), var(--bronze)) 1; display: flex; flex-direction: column; }
	.logo { display: block; width: 34mm; margin: 0 auto; }
	/* The logo's wordmark reads SURFACE SHIELD; the line under it completes the name, in the logo's own teal. */
	.logo-sub { margin: 1.6mm 0 0; font-size: 3.1mm; font-weight: 500; letter-spacing: 0.42em; text-indent: 0.42em; text-align: center; color: #123c3d; }
	.logo--small { width: 18mm; margin: 0; }
	h1 { margin: 7mm 0 0; font-size: 1.6rem; font-weight: 750; text-align: center; color: #111; }
	.congrats { margin: 4mm 0 0; font-size: 2.1rem; font-weight: 800; font-stretch: 112%; letter-spacing: 0.02em; text-align: center; color: var(--teal); }
	.choice { margin: 2mm 0 0; font-size: 1.05rem; font-weight: 700; text-align: center; color: var(--bronze); }
	.trust { margin: 4mm auto 0; max-width: 150mm; font-size: 1.1rem; font-weight: 700; line-height: 1.35; text-align: center; color: #111; }
	h2 { margin: 7mm 0 4mm; font-size: 1.4rem; font-weight: 800; letter-spacing: 0.03em; text-transform: uppercase; text-align: center; color: var(--teal); }
	.details { margin: 0 auto; width: 100%; max-width: 150mm; }
	.details div { display: flex; gap: 2mm; align-items: baseline; padding: 2.4mm 0 1.2mm; border-bottom: 1px solid var(--teal); font-size: 0.85rem; }
	.details dt { flex: none; font-weight: 750; text-transform: uppercase; color: var(--teal); }
	.details dt::after { content: ":"; }
	.details dd { margin: 0; color: #5f7a86; white-space: pre-line; }
	.details div:first-child dd { font-weight: 700; color: var(--ink); text-transform: uppercase; }
	.status { display: inline-block; margin: 6mm auto 0; padding: 1.2mm 3mm; border-radius: 2px; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; background: #d6e5d3; color: #173a1f; }
	.status.expired { background: #f0dcd5; color: #6a1d0f; }
	.note { margin: auto auto 0; max-width: 125mm; padding: 4mm 6mm; border: 1px solid #c9ccce; border-radius: 3mm; font-size: 0.92rem; line-height: 1.5; text-align: center; color: var(--teal); }
	.contact { margin: 5mm 0 0; font-size: 0.9rem; line-height: 1.6; text-align: center; color: #111; }
	.contact b { font-size: 1.02rem; }
	/* Care and terms pages. */
	.head { display: flex; justify-content: space-between; align-items: center; }
	.head p { margin: 0; font-weight: 700; color: var(--teal); }
	.head + h2 { margin-top: 8mm; }
	.cols { columns: 2; column-gap: 9mm; column-rule: 1px solid var(--ink); font-size: 0.78rem; line-height: 1.45; }
	/* A long section may run on into the next column; a heading stays with its first point and no point is split. */
	.cols section { margin-bottom: 4mm; }
	.cols li, .cols p { break-inside: avoid; }
	/* The ceramic and glass guide and terms are long: set a touch tighter so each part fits its A4 sheet. */
	.is-dense .cols { font-size: 0.72rem; line-height: 1.38; column-gap: 7mm; }
	.is-dense .cols h3 { font-size: 0.85rem; }
	.is-dense .cols li { margin-bottom: 0.8mm; }
	.is-dense .cols section { margin-bottom: 3mm; }
	.cols h3 { break-after: avoid; margin: 0 0 1.5mm; font-size: 0.95rem; font-weight: 800; text-transform: uppercase; color: var(--bronze); }
	.cols p { margin: 0 0 1.5mm; }
	.cols ol { margin: 0; padding-left: 5mm; }
	.cols li { margin-bottom: 1.2mm; }
	.print { display: block; margin: 0 auto; padding: 0.9rem 1.4rem; border: 1px solid var(--teal); border-radius: 2px; background: #fff; color: var(--teal); font: inherit; font-size: 0.72rem; font-weight: 650; letter-spacing: 0.11em; text-transform: uppercase; cursor: pointer; }
	/* Screens narrower than the sheet: it reflows to the width instead of
	   shrinking A4 to unreadable. Printing still gets the A4 layout. */
	@media screen and (max-width: 220mm) {
		body { padding: 0; }
		.page { width: auto; min-height: 0; margin: 0 0 0.75rem; padding: 3mm; box-shadow: none; }
		.card { min-height: 0; padding: 7mm 5mm; border-width: 2mm; }
		.logo { width: 26mm; }
		.logo-sub { margin-top: 1.2mm; font-size: 2.4mm; }
		h1 { margin-top: 5mm; font-size: 1.3rem; }
		.congrats { font-size: clamp(1.3rem, 7.4vw, 2.1rem); font-stretch: 100%; letter-spacing: 0; }
		.choice { font-size: 1rem; }
		.trust { font-size: 0.98rem; }
		h2 { margin: 7mm 0 3mm; font-size: 1.15rem; }
		.details div { display: block; padding: 2.6mm 0 2mm; font-size: 0.92rem; }
		.details dt { font-size: 0.7rem; letter-spacing: 0.06em; }
		.details dt::after { content: none; }
		.details dd { margin-top: 0.15rem; overflow-wrap: anywhere; }
		.status { display: table; }
		.note { margin-top: 7mm; padding: 4mm; font-size: 0.9rem; }
		.contact { margin-top: 7mm; overflow-wrap: anywhere; }
		.cols { columns: 1; font-size: 0.9rem; line-height: 1.5; }
		.cols h3 { font-size: 0.95rem; }
		/* the one action, always in reach of a thumb */
		.print { position: sticky; bottom: 0; width: 100%; padding: 1.1rem; border: 0; border-radius: 0; background: var(--teal); color: #fff; font-size: 0.8rem; box-shadow: 0 -8px 24px -12px rgba(16, 26, 20, 0.5); }
	}
	/* Print: page 1 set a little tighter than on screen so a long remark or
	   vehicle line can't push the contact lines onto a second sheet. */
	@media print {
		body { padding: 0; background: #fff; }
		.page { margin: 0; box-shadow: none; break-after: page; }
		.page:last-child { break-after: auto; }
		.card { padding: 9mm 16mm; }
		.logo { width: 26mm; }
		.logo--small { width: 18mm; }
		h1 { margin-top: 4mm; }
		.congrats { margin-top: 3mm; }
		.trust { margin-top: 3mm; }
		h2 { margin: 5mm 0 3mm; }
		.details div { padding: 1.8mm 0 1mm; }
		.status { margin-top: 4mm; }
		.print { display: none; }
	}
</style>
</head>
<body class="<?php echo esc_attr( ( $ss_coat ? 'is-coating' : 'is-film' ) . ( 'ceramic' === $ss_text ? ' is-dense' : '' ) ); ?>">
	<main>
		<article class="page">
			<div class="card">
				<img class="logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.svg' ); ?>" alt="<?php echo esc_attr( $ss_brand ); ?>">
				<p class="logo-sub" aria-hidden="true">AUTOMOTIVE</p>
				<h1><?php esc_html_e( 'Warranty Certificate', 'surface-shield' ); ?></h1>
				<p class="kind"><?php echo esc_html( $ss_coat ? __( 'Nano-coating', 'surface-shield' ) : __( 'Paint protection film', 'surface-shield' ) ); ?></p>
				<p class="congrats"><?php esc_html_e( 'CONGRATULATIONS', 'surface-shield' ); ?></p>
				<p class="choice">
					<?php
					/* translators: 1: brand name, 2: product name */
					echo esc_html( sprintf( __( 'on your choice of %1$s %2$s!', 'surface-shield' ), $ss_brand, $result['product'] ) );
					?>
				</p>
				<p class="trust"><?php echo esc_html( surface_shield_text( $ss_coat ? 'cert_trust_coat' : 'cert_trust_film' ) ); ?></p>

				<h2><?php esc_html_e( 'Warranty details', 'surface-shield' ); ?></h2>
				<dl class="details">
					<?php foreach ( $ss_rows as $ss_label => $ss_value ) : ?>
						<?php if ( '' !== (string) $ss_value ) : ?>
							<div><dt><?php echo esc_html( $ss_label ); ?></dt><dd><?php echo esc_html( $ss_value ); ?></dd></div>
						<?php endif; ?>
					<?php endforeach; ?>
				</dl>
				<p class="status<?php echo $result['active'] ? '' : ' expired'; ?>"><?php echo esc_html( $result['active'] ? __( 'Covered', 'surface-shield' ) : __( 'Expired', 'surface-shield' ) ); ?></p>

				<p class="note"><?php echo esc_html( surface_shield_text( 'cert_note' ) ); ?></p>
				<p class="contact">
					<?php esc_html_e( 'For warranty enquiries or assistance, please contact', 'surface-shield' ); ?><br>
					<b>
						<?php
						echo esc_html( $ss_brand );
						foreach ( array( 'phone', 'email' ) as $ss_key ) {
							if ( isset( $ss_studio[ $ss_key ] ) ) {
								echo esc_html( ': ' . $ss_studio[ $ss_key ] );
								break;
							}
						}
						?>
					</b><br>
					<?php
					/* translators: %s: site address */
					echo esc_html( sprintf( __( 'Check this warranty at any time at %s', 'surface-shield' ), untrailingslashit( preg_replace( '#^https?://#', '', get_permalink() ) ) ) );
					?>
				</p>
			</div>
		</article>

		<?php foreach ( $ss_pages as $ss_p ) : ?>
			<?php list( $ss_part, $ss_page ) = $ss_p; ?>
			<article class="page">
				<div class="card">
					<div class="head">
						<img class="logo logo--small" src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.svg' ); ?>" alt="<?php echo esc_attr( $ss_brand ); ?>">
						<p><?php echo esc_html( $result['reference'] ); ?></p>
					</div>
					<h2><?php echo esc_html( 'care' === $ss_part ? __( 'After-care instructions', 'surface-shield' ) : __( 'Warranty terms', 'surface-shield' ) ); ?></h2>
					<div class="cols">
						<?php foreach ( $ss_page as $ss_block ) : ?>
							<section>
								<h3><?php echo esc_html( $ss_block[0] ); ?></h3>
								<?php if ( $ss_block[1] ) : ?>
									<p><?php echo esc_html( $ss_block[1] ); ?></p>
								<?php endif; ?>
								<ol>
									<?php foreach ( $ss_block[2] as $ss_item ) : ?>
										<li><?php echo esc_html( $ss_item ); ?></li>
									<?php endforeach; ?>
								</ol>
							</section>
						<?php endforeach; ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</main>
	<button class="print" type="button" onclick="window.print()"><?php esc_html_e( 'Print / Save as PDF', 'surface-shield' ); ?></button>
</body>
</html>
