<?php
/**
 * The warranty desk: sign in, the installations list with search, filter and
 * import, the add / edit form, and — for the main login — locations,
 * companies and staff logins. A page of its own — no theme header or footer,
 * no wp-admin — so it reads the same on the studio's computer and on a phone.
 *
 * Included by surface_shield_desk(), which provides $desk.
 *
 * @package surface-shield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ss_brand  = surface_shield_brand();
$ss_token  = isset( $desk['token'] ) ? $desk['token'] : '';
$ss_check  = surface_shield_page_url( 'warranty-check' );
$ss_url    = surface_shield_desk_url();
$ss_admin  = ! empty( $desk['admin'] );
$ss_places = isset( $desk['places'] ) ? $desk['places'] : array();
$ss_titles = array(
	'setup'  => __( 'Warranty desk', 'surface-shield' ),
	'login'  => __( 'Sign in', 'surface-shield' ),
	'list'   => __( 'Installations', 'surface-shield' ),
	'form'   => empty( $desk['record']['id'] ) ? __( 'New installation', 'surface-shield' ) : __( 'Edit installation', 'surface-shield' ),
	'places' => __( 'Locations & companies', 'surface-shield' ),
	'staff'  => __( 'Staff logins', 'surface-shield' ),
);

$ss_import_heads = array( 'Name', 'Email', 'Phone', 'Reference', 'Product', 'Date of installation', 'Registration No/VIN', 'Vehicle colour', 'Name and model', 'Coverage area' );
if ( count( $ss_places ) > 1 ) { // One company of their own needs no columns for it.
	array_push( $ss_import_heads, 'Location', 'Company' );
}
$ss_import_heads[] = 'Price charged';
$ss_import_heads[] = 'Description / remark';

/**
 * An icon from the desk's one set (24px grid, 2px stroke).
 *
 * @param string $name Icon.
 */
$ss_icon = function ( $name ) {
	$paths = array(
		'filter'   => '<path d="M22 3H2l8 9.46V19l4 2v-8.54z"/>',
		'search'   => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'plus'     => '<path d="M5 12h14M12 5v14"/>',
		'upload'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/>',
		'edit'     => '<path d="M21.17 6.81a1 1 0 0 0-3.99-3.99L3.84 16.17a2 2 0 0 0-.5.83l-1.32 4.35a.5.5 0 0 0 .62.62l4.35-1.32a2 2 0 0 0 .83-.5z"/>',
		'file'     => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h8M8 17h5"/>',
		'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
		'left'     => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
		'right'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'x'        => '<path d="M18 6 6 18M6 6l12 12"/>',
		'check'    => '<path d="M20 6 9 17l-5-5"/>',
		'alert'    => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
		'eye'      => '<path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/>',
		'trash'    => '<path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
		'building' => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/>',
		'pin'      => '<path d="M20 10c0 4.99-5.54 10.19-7.4 11.8a1 1 0 0 1-1.2 0C9.54 20.19 4 14.99 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'key'      => '<path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4"/><path d="m21 2-9.6 9.6"/><circle cx="7.5" cy="15.5" r="5.5"/>',
		'copy'     => '<rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
		'dice'     => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>',
		'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
		'list'     => '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M9 12h6M9 16h6"/>',
		'car'      => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
	);
	echo '<svg class="i" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup above.
};

/**
 * The hidden fields every signed-in form carries.
 *
 * @param string $do    Action.
 * @param string $token Session form token.
 */
$ss_hidden = function ( $do, $token ) {
	echo '<input type="hidden" name="ss_do" value="' . esc_attr( $do ) . '"><input type="hidden" name="ss_token" value="' . esc_attr( $token ) . '">';
};

/**
 * A location-or-company picker: each location (all of its companies), then
 * its companies one by one.
 *
 * @param string    $name      Field name.
 * @param int       $selected  Selected term id.
 * @param WP_Term[] $locations Locations.
 * @param string    $id        Element id.
 */
$ss_place_select = function ( $name, $selected, $locations, $id = '' ) {
	echo '<select name="' . esc_attr( $name ) . '"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . ' required>';
	echo '<option value="">' . esc_html__( 'Choose access…', 'surface-shield' ) . '</option>';
	foreach ( $locations as $c ) {
		echo '<optgroup label="' . esc_attr( $c->name ) . '">';
		/* translators: %s: location */
		echo '<option value="' . (int) $c->term_id . '"' . selected( $selected, $c->term_id, false ) . '>' . esc_html( sprintf( __( 'All of %s', 'surface-shield' ), $c->name ) ) . '</option>';
		foreach ( get_terms( array( 'taxonomy' => 'ss_place', 'hide_empty' => false, 'parent' => $c->term_id, 'orderby' => 'name' ) ) as $l ) {
			echo '<option value="' . (int) $l->term_id . '"' . selected( $selected, $l->term_id, false ) . '>' . esc_html( $l->name ) . '</option>';
		}
		echo '</optgroup>';
	}
	echo '</select>';
};

/**
 * A flash message.
 *
 * @param string $text Message.
 * @param bool   $bad  An error.
 */
$ss_msg = function ( $text, $bad = false ) use ( $ss_icon ) {
	echo '<div class="msg' . ( $bad ? ' bad' : '' ) . '" role="' . ( $bad ? 'alert' : 'status' ) . '">';
	$ss_icon( $bad ? 'alert' : 'check' );
	echo '<span>' . esc_html( $text ) . '</span></div>';
};
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#101a14">
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/icon.svg' ); ?>" type="image/svg+xml">
<link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/archivo-latin.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<title><?php echo esc_html( $ss_titles[ $desk['view'] ] . ' — ' . $ss_brand ); ?></title>
<style>
	@font-face { font-family: "Archivo"; src: url("<?php echo esc_url( get_template_directory_uri() . '/assets/fonts/archivo-latin.woff2' ); ?>") format("woff2"); font-weight: 100 900; font-stretch: 62% 125%; font-display: swap; }
	@view-transition { navigation: auto; }
	:root {
		--bg: #e7eae5; --panel: #f4f6f3; --card: #fff; --ink: #101a14; --ink-2: #4c5650; --ink-3: #69726c; --rule: #d3d8d2; --field: #b4bcb6;
		--blue: #1f3fa6; --blue-deep: #16307f; --blue-wash: #eef1fb; --ring: rgba(31, 63, 166, 0.22);
		--ok: #1d6b3a; --ok-bg: #e2f1e6; --warn: #8a5a00; --warn-bg: #fbefd6; --bad: #9b1c1c; --bad-bg: #f8e3e1;
		--r: 8px; --r-lg: 12px;
		--lift: 0 1px 2px rgba(16, 26, 20, 0.05), 0 6px 16px -10px rgba(16, 26, 20, 0.18);
		--ease: cubic-bezier(0.22, 1, 0.36, 1);
		color-scheme: light;
		accent-color: var(--blue);
	}
	*, *::before, *::after { box-sizing: border-box; }
	html { -webkit-text-size-adjust: 100%; }
	body { margin: 0; min-height: 100vh; background: var(--bg); color: var(--ink); font: 15px/1.5 "Archivo", "Helvetica Neue", Arial, sans-serif; -webkit-font-smoothing: antialiased; caret-color: var(--blue); }
	::selection { background: #c9d3f3; color: var(--ink); }
	a { color: var(--blue); text-underline-offset: 0.18em; text-decoration-thickness: 1px; }
	a:hover { text-decoration-thickness: 2px; }
	:focus-visible { outline: 2px solid var(--blue); outline-offset: 2px; border-radius: 4px; }
	.i { width: 1.1em; height: 1.1em; flex: none; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
	.sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
	h1 { margin: 0; font-size: 1.65rem; line-height: 1.15; font-stretch: 88%; letter-spacing: -0.015em; text-wrap: balance; }
	h2 { margin: 0; font-size: 1rem; line-height: 1.3; }
	p { margin: 0; }

	/* Top bar */
	.top { position: sticky; top: 0; z-index: 20; display: flex; align-items: center; gap: 0.5rem 1.5rem; padding: 0 1.25rem; min-height: 3.5rem; background: var(--ink); color: #fff; view-transition-name: top; }
	.brand { display: flex; align-items: baseline; gap: 0.6rem; min-width: 0; padding: 0.9rem 0; }
	.brand b { font-size: 0.82rem; font-stretch: 85%; letter-spacing: 0.08em; text-transform: uppercase; white-space: nowrap; }
	.brand span { font-size: 0.85rem; color: rgba(255, 255, 255, 0.62); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
	.tabs { display: flex; gap: 0.25rem; align-self: stretch; margin-right: auto; overflow-x: auto; scrollbar-width: none; }
	.tabs a { display: flex; align-items: center; gap: 0.45rem; padding: 0 0.75rem; color: rgba(255, 255, 255, 0.68); font-size: 0.9rem; font-weight: 500; text-decoration: none; white-space: nowrap; box-shadow: inset 0 -2px 0 transparent; transition: color 0.15s, box-shadow 0.2s var(--ease); }
	.tabs a:hover { color: #fff; }
	.tabs a[aria-current] { color: #fff; box-shadow: inset 0 -2px 0 #fff; }
	.tabs a:focus-visible { outline-color: #fff; outline-offset: -4px; }
	.top form { margin: 0 0 0 auto; }
	.signout { display: inline-flex; align-items: center; gap: 0.45rem; min-height: 2.25rem; padding: 0 0.8rem; border: 1px solid rgba(255, 255, 255, 0.28); border-radius: var(--r); background: none; color: #fff; font: inherit; font-size: 0.85rem; cursor: pointer; white-space: nowrap; transition: border-color 0.15s, background-color 0.15s; }
	.signout:hover { border-color: #fff; background: rgba(255, 255, 255, 0.06); }
	.signout:focus-visible { outline-color: #fff; }
	.tabs + form { margin-left: 0; }

	/* Page */
	main { width: min(100% - 2rem, 76rem); margin: 2rem auto 5rem; }
	main.mid { width: min(100% - 2rem, 48rem); }
	main.narrow { width: min(100% - 2rem, 25rem); margin-top: max(2.5rem, 11vh); }
	.head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
	.head p { margin-top: 0.35rem; color: var(--ink-2); font-size: 0.92rem; }
	.back { display: inline-flex; align-items: center; gap: 0.4rem; margin-bottom: 0.9rem; font-size: 0.9rem; text-decoration: none; }
	.back:hover { text-decoration: underline; }
	.card { background: var(--card); border: 1px solid var(--rule); border-radius: var(--r-lg); box-shadow: var(--lift); }
	.pad { padding: 1.5rem; }
	.card + .card { margin-top: 1rem; }
	.hint { display: block; margin-top: 0.35rem; font-size: 0.82rem; color: var(--ink-2); }
	.muted { color: var(--ink-2); }

	/* Messages */
	.msg { display: flex; align-items: flex-start; gap: 0.6rem; margin: 0 0 1.25rem; padding: 0.8rem 1rem; border-radius: var(--r); background: var(--ok-bg); color: var(--ok); font-weight: 500; animation: drop 0.35s var(--ease); }
	.msg .i { margin-top: 0.18em; }
	.msg.bad { background: var(--bad-bg); color: var(--bad); }
	.msg ul { margin: 0.35rem 0 0; padding-left: 1.1rem; font-weight: 400; }
	@keyframes drop { from { opacity: 0; transform: translateY(-4px); } }

	/* Fields */
	label, .label { display: block; margin-bottom: 0.35rem; font-weight: 600; font-size: 0.85rem; }
	label .req { color: var(--bad); }
	input, select, textarea { width: 100%; min-height: 2.75rem; padding: 0.6rem 0.75rem; border: 1px solid var(--field); border-radius: var(--r); background: #fff; color: var(--ink); font: inherit; transition: border-color 0.15s, box-shadow 0.15s; }
	textarea { min-height: 5.5rem; resize: vertical; }
	select { cursor: pointer; }
	input::placeholder, textarea::placeholder { color: #737b75; }
	input:hover, select:hover, textarea:hover { border-color: #8f9891; }
	input:focus, select:focus, textarea:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px var(--ring); }
	input[readonly] { background: var(--panel); color: var(--ink-2); border-color: var(--rule); cursor: default; box-shadow: none; }
	input[type=file] { padding: 0.45rem; cursor: pointer; }
	input[type=file]::file-selector-button { margin-right: 0.75rem; padding: 0.45rem 0.8rem; border: 1px solid var(--rule); border-radius: 6px; background: var(--panel); color: var(--ink); font: inherit; font-weight: 600; cursor: pointer; }
	.upper { text-transform: uppercase; }
	.upper::placeholder { text-transform: none; }
	.with-btn { display: flex; gap: 0.5rem; }
	.with-btn input { flex: 1; min-width: 0; }

	/* Buttons */
	.btn { position: relative; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem; min-height: 2.75rem; padding: 0 1.1rem; border: 1px solid var(--blue); border-radius: var(--r); background: var(--blue); color: #fff; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; white-space: nowrap; transition: background-color 0.15s, border-color 0.15s, color 0.15s, transform 0.1s; }
	.btn:hover { background: var(--blue-deep); border-color: var(--blue-deep); text-decoration: none; }
	.btn:active { transform: translateY(1px); }
	.btn.ghost { background: #fff; color: var(--blue); border-color: #c3cbe6; }
	.btn.ghost:hover { background: var(--blue-wash); border-color: var(--blue); }
	.btn.quiet { background: transparent; border-color: transparent; color: var(--ink-2); padding: 0 0.7rem; }
	.btn.quiet:hover { background: var(--panel); color: var(--ink); }
	.btn.danger { background: #fff; border-color: #e3b4b0; color: var(--bad); }
	.btn.danger:hover { background: var(--bad-bg); border-color: var(--bad); }
	.btn.sm { min-height: 2.25rem; padding: 0 0.75rem; font-size: 0.88rem; }
	.btn.icon { padding: 0; width: 2.75rem; }
	.btn.sm.icon { width: 2.25rem; }
	.btn.wide { width: 100%; }
	.btn[disabled] { cursor: progress; opacity: 0.75; }
	.btn.is-busy > * { visibility: hidden; }
	.btn.is-busy::after { content: ""; position: absolute; width: 1.1em; height: 1.1em; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: spin 0.7s linear infinite; }
	@keyframes spin { to { transform: rotate(1turn); } }

	/* Login */
	.login { padding: 2rem; }
	.login .mark { display: block; width: 2.5rem; height: 2.5rem; margin-bottom: 1.25rem; }
	.login h1 { margin-bottom: 0.35rem; }
	.login > p { margin-bottom: 1.5rem; color: var(--ink-2); }
	.login .field + .field { margin-top: 1rem; }
	.login .btn.wide { margin-top: 1.5rem; }

	/* Installations: toolbar */
	.tools { display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center; margin-bottom: 1rem; }
	.search { position: relative; display: flex; flex: 1 1 20rem; }
	.search > .i { position: absolute; left: 0.85rem; top: 50%; translate: 0 -50%; color: var(--ink-3); pointer-events: none; }
	.search input { padding-left: 2.5rem; padding-right: 2.75rem; }
	.search .clear { position: absolute; right: 0.35rem; top: 50%; translate: 0 -50%; }
	.search kbd { position: absolute; right: 0.75rem; top: 50%; translate: 0 -50%; padding: 0.05rem 0.4rem; border: 1px solid var(--rule); border-radius: 4px; background: var(--panel); color: var(--ink-3); font: 600 0.75rem/1.4 inherit; pointer-events: none; }
	.search input:focus ~ kbd, .search input:not(:placeholder-shown) ~ kbd { display: none; }
	.tools select { flex: 0 1 15rem; width: auto; }
	.fbox { flex: 1 1 100%; min-width: 0; }
	.fbox > summary { display: none; list-style: none; }
	.fbox > summary::-webkit-details-marker { display: none; }
	.fbox .dot { width: 0.5rem; height: 0.5rem; border-radius: 50%; background: var(--blue); }
	.filters { flex: 1 1 100%; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.75rem; align-items: end; padding: 0.9rem 1rem 1rem; background: var(--card); border: 1px solid var(--rule); border-radius: var(--r-lg); }
	.fld { display: grid; gap: 0.3rem; min-width: 0; }
	.fld > span { color: var(--ink-2); font-size: 0.78rem; font-weight: 600; }
	.tools .fld select, .fld input { width: 100%; height: 2.75rem; min-width: 0; }
	.fbtns { display: flex; gap: 0.5rem; grid-column: -2 / -1; }
	.fbtns .btn { flex: 1; }
	.exports { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; margin: 0 0 1rem; color: var(--ink-2); font-size: 0.9rem; }
	.exports > span { margin-right: auto; }
	.import { margin-bottom: 1rem; }
	.import summary { display: inline-flex; list-style: none; }
	.import summary::-webkit-details-marker { display: none; }
	.import[open] summary { background: var(--blue-wash); border-color: var(--blue); }
	.import .card { margin-top: 0.75rem; animation: drop 0.25s var(--ease); }
	.import .card p { margin-bottom: 1rem; color: var(--ink-2); font-size: 0.9rem; max-width: 70ch; }
	.import form { display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center; }
	.import input[type=file] { flex: 1 1 18rem; width: auto; }

	/* Installations: table */
	.table { overflow: clip; } /* clip, not hidden: keeps the headers sticky */
	table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
	th, td { padding: 0.85rem 1rem; text-align: left; vertical-align: top; }
	th { position: sticky; top: 3.5rem; z-index: 1; background: var(--panel); border-bottom: 1px solid var(--rule); font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-2); white-space: nowrap; }
	td { border-bottom: 1px solid var(--rule); }
	tbody tr { transition: background-color 0.12s; }
	tbody tr:hover { background: #fafbf9; }
	tbody tr:last-child td { border-bottom: 0; }
	td small { display: block; margin-top: 0.15rem; color: var(--ink-2); font-size: 0.84rem; overflow-wrap: anywhere; }
	td .name { font-weight: 700; color: var(--ink); text-decoration: none; }
	td .name:hover { color: var(--blue); text-decoration: underline; }
	td.go { width: 1%; white-space: nowrap; text-align: right; }
	td.go .btn + .btn { margin-left: 0.25rem; }
	.pill { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.15rem 0.6rem; border-radius: 99px; font-size: 0.76rem; font-weight: 700; background: var(--ok-bg); color: var(--ok); white-space: nowrap; }
	.pill::before { content: ""; width: 0.45rem; height: 0.45rem; border-radius: 50%; background: currentColor; }
	.pill.soon { background: var(--warn-bg); color: var(--warn); }
	.pill.off { background: var(--bad-bg); color: var(--bad); }
	.empty { padding: 3.5rem 1.5rem; text-align: center; }
	.empty > .i { width: 2rem; height: 2rem; color: var(--ink-3); margin-bottom: 0.75rem; }
	.empty h2 { margin-bottom: 0.4rem; }
	.empty p { color: var(--ink-2); max-width: 42ch; margin: 0 auto; }
	.empty .row { justify-content: center; margin-top: 1.25rem; }
	.pages { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-top: 1rem; font-size: 0.9rem; color: var(--ink-2); }
	.pages > span { min-width: 6rem; }
	.pages > span:last-child { text-align: right; }

	/* Form */
	.form fieldset { margin: 0; padding: 1.5rem; border: 0; border-top: 1px solid var(--rule); min-width: 0; }
	.form fieldset:first-of-type { border-top: 0; }
	.form legend { float: left; width: 100%; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.1rem; padding: 0; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-2); }
	.form legend + * { clear: both; }
	.grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem 1.25rem; }
	.grid .full { grid-column: 1 / -1; }
	.savebar { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 1rem 1.5rem; border-top: 1px solid var(--rule); border-radius: 0 0 var(--r-lg) var(--r-lg); background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
	.savebar .hint { margin: 0; }
	.danger-zone { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-top: 1.5rem; padding: 1rem 1.25rem; border: 1px dashed #e3b4b0; border-radius: var(--r-lg); }
	.danger-zone p { color: var(--ink-2); font-size: 0.9rem; }

	/* Locations, companies, staff */
	.row { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; }
	.row > input, .row > select, .row > .with-btn { flex: 1 1 12rem; width: auto; }
	.add { padding: 1.25rem 1.5rem; }
	.add h2 { margin-bottom: 0.85rem; }
	.co-head { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem 0.75rem; padding: 1rem 1.25rem 1rem 1.5rem; }
	.co-head h2 { display: flex; align-items: center; gap: 0.55rem; font-size: 1.05rem; }
	.co-head h2 .i { color: var(--ink-3); }
	.co-head .count { color: var(--ink-2); font-size: 0.85rem; margin-right: auto; }
	.item { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem 0.75rem; padding: 0.7rem 1.25rem 0.7rem 1.5rem; border-top: 1px solid var(--rule); }
	.item .what { display: flex; flex-wrap: wrap; align-items: center; gap: 0.2rem 0.55rem; flex: 1 1 12rem; min-width: 0; }
	.item .what .i { color: var(--ink-3); }
	.item .what b { font-weight: 600; overflow-wrap: break-word; max-width: 100%; }
	.item .what small { color: var(--ink-2); font-size: 0.84rem; white-space: nowrap; }
	.item .acts, .co-head .acts { display: flex; flex-wrap: wrap; gap: 0.25rem; align-items: center; }
	.edit-in > summary { list-style: none; }
	.edit-in > summary::-webkit-details-marker { display: none; }
	.edit-in[open] > summary { background: var(--panel); color: var(--ink); }
	.acts:has(> .edit-in[open]) { flex-basis: 100%; }
	.acts:has(> .edit-in[open]) > form { display: none; }
	.edit-in[open] { flex: 1 1 100%; order: 9; }
	.edit-in[open] > summary { display: none; }
	.edit-in form { display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; padding: 0.75rem; border-radius: var(--r); background: var(--panel); animation: drop 0.2s var(--ease); }
	.edit-in form > input, .edit-in form > select, .edit-in form > .with-btn { flex: 1 1 12rem; width: auto; }
	.add-loc { padding: 0.8rem 1.25rem 1rem 1.5rem; border-top: 1px solid var(--rule); background: #fafbf9; border-radius: 0 0 var(--r-lg) var(--r-lg); }
	.add-loc form { display: flex; flex-wrap: wrap; gap: 0.5rem; }
	.add-loc input { flex: 1 1 14rem; width: auto; }
	.chip { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.1rem 0.55rem; border-radius: 99px; background: var(--blue-wash); color: var(--blue); font-size: 0.75rem; font-weight: 700; }

	.short { display: none; }
	@media (max-width: 760px) {
		/* Phones: the header scrolls away so the screen is the work; tabs split the width evenly. */
		.top { position: static; flex-wrap: wrap; padding: 0 1rem; gap: 0 1rem; min-height: 3rem; }
		.brand { flex: 1; min-width: 0; padding: 0.75rem 0; }
		.brand b { overflow: hidden; text-overflow: ellipsis; }
		.brand span { display: none; }
		.tabs { order: 3; display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; flex-basis: calc(100% + 2rem); margin: 0 -1rem; border-top: 1px solid rgba(255, 255, 255, 0.1); min-height: 3rem; overflow: visible; }
		.tabs a { justify-content: center; gap: 0.4rem; padding: 0 0.25rem; font-size: 0.85rem; }
		.long { display: none; }
		.short { display: inline; }
		.signout .lbl { display: none; }
		.signout { width: 2.5rem; min-height: 2.5rem; justify-content: center; padding: 0; }
		main, main.mid { width: calc(100% - 1.5rem); margin-top: 1.25rem; margin-bottom: 3rem; }
		h1 { font-size: 1.45rem; }
		.head { margin-bottom: 1.1rem; align-items: center; }
		.head .btn { min-height: 2.75rem; padding: 0 0.9rem; }
		/* 16px fields: iOS Safari zooms the page into anything smaller. */
		input, select, textarea { font-size: 16px; }
		.pad, .form fieldset { padding: 1.1rem 1rem; }
		.form legend { margin-bottom: 0.9rem; }
		.savebar { padding: 0.65rem 1rem calc(0.65rem + env(safe-area-inset-bottom)); }
		.savebar .savehint { display: none; }
		.savebar .btn { flex: 1; }
		.danger-zone { padding: 1rem; }
		.danger-zone .btn { width: 100%; }
		.grid { grid-template-columns: 1fr; gap: 1rem; }
		/* Add forms keep the field and its button on one line. */
		.add { padding: 1.1rem 1rem; }
		.add > .row, .add-loc form { flex-wrap: nowrap; }
		.add > .row > input, .add-loc input { flex: 1 1 0; min-width: 0; }
		.add-loc { padding: 0.75rem 1rem; }
		/* Rows: name left, icon actions right, on one line. */
		.co-head, .item { flex-wrap: nowrap; padding: 0.6rem 0.5rem 0.6rem 1rem; }
		.co-head h2 { min-width: 0; overflow-wrap: anywhere; }
		.co-head .count { white-space: nowrap; }
		.item .what { flex: 1 1 0; }
		.item .what small { white-space: normal; }
		.acts { flex: none; flex-wrap: nowrap; }
		.acts .lbl { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
		.acts summary.btn { width: 2.75rem; padding: 0; }
		.co-head:has(.edit-in[open]), .item:has(.edit-in[open]) { flex-wrap: wrap; }
		.edit-in form { padding: 0.6rem; }
		.edit-in form > input, .edit-in form > select, .edit-in form > .with-btn { flex-basis: 100%; }
		.edit-in form > .btn { flex: 1; }
		.empty { padding: 2.5rem 1.25rem; }
		.search { flex: 1 1 12rem; }
		.tools:has(select) .search { flex-basis: 100%; }
		.tools select { flex: 1 1 10rem; }
		.fbox > summary { display: flex; width: 100%; }
		.fbox[open] > summary { margin-bottom: 0.6rem; background: var(--blue-wash); border-color: var(--blue); }
		.filters { grid-template-columns: 1fr 1fr; gap: 0.6rem; padding: 0.75rem; }
		.fbtns { grid-column: 1 / -1; }
		.exports > span { flex-basis: 100%; }
		.exports .btn { flex: 1; }
		.search kbd { display: none; }
		th { top: 6.25rem; }
		table, tbody, tr, td { display: block; }
		thead { display: none; }
		tbody tr { position: relative; padding: 0.9rem 1rem; border-bottom: 1px solid var(--rule); }
		tbody tr:last-child { border-bottom: 0; }
		td { border: 0; padding: 0.15rem 0; }
		td.who { padding-right: 6rem; }
		td[data-label]:not(.who)::before { content: attr(data-label) "  "; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-3); }
		td[data-label]:not(.who) small { display: inline; margin-left: 0.4rem; }
		td.go { position: absolute; top: 0.6rem; right: 0.6rem; width: auto; }
	}
	@media (pointer: coarse) {
		.btn.sm { min-height: 2.75rem; }
		.btn.sm.icon { width: 2.75rem; }
	}
	@media (prefers-reduced-motion: reduce) {
		@view-transition { navigation: none; }
		*, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
		.btn.is-busy::after { animation-duration: 1.4s !important; }
	}
</style>
</head>
<body>
<header class="top">
	<div class="brand"><b><?php echo esc_html( $ss_brand ); ?></b><span><?php esc_html_e( 'Warranty desk', 'surface-shield' ); ?><?php echo ! empty( $desk['who'] ) ? ' · ' . esc_html( $desk['who'] ) : ''; ?></span></div>
	<?php if ( $ss_admin ) : ?>
		<nav class="tabs" aria-label="<?php esc_attr_e( 'Desk', 'surface-shield' ); ?>">
			<a href="<?php echo esc_url( $ss_url ); ?>"<?php echo in_array( $desk['view'], array( 'list', 'form' ), true ) ? ' aria-current="page"' : ''; ?>><?php $ss_icon( 'list' ); ?><span><?php esc_html_e( 'Installations', 'surface-shield' ); ?></span></a>
			<a href="<?php echo esc_url( surface_shield_desk_url( array( 'view' => 'places' ) ) ); ?>"<?php echo 'places' === $desk['view'] ? ' aria-current="page"' : ''; ?>><?php $ss_icon( 'building' ); ?><span class="long"><?php esc_html_e( 'Locations & companies', 'surface-shield' ); ?></span><span class="short"><?php esc_html_e( 'Locations', 'surface-shield' ); ?></span></a>
			<a href="<?php echo esc_url( surface_shield_desk_url( array( 'view' => 'staff' ) ) ); ?>"<?php echo 'staff' === $desk['view'] ? ' aria-current="page"' : ''; ?>><?php $ss_icon( 'users' ); ?><span class="long"><?php esc_html_e( 'Staff logins', 'surface-shield' ); ?></span><span class="short"><?php esc_html_e( 'Staff', 'surface-shield' ); ?></span></a>
		</nav>
	<?php endif; ?>
	<?php if ( $ss_token ) : ?>
		<form method="post" action="<?php echo esc_url( $ss_url ); ?>">
			<?php $ss_hidden( 'logout', $ss_token ); ?>
			<button class="signout" type="submit" aria-label="<?php esc_attr_e( 'Sign out', 'surface-shield' ); ?>"><?php $ss_icon( 'logout' ); ?><span class="lbl"><?php esc_html_e( 'Sign out', 'surface-shield' ); ?></span></button>
		</form>
	<?php endif; ?>
</header>

<?php if ( 'setup' === $desk['view'] ) : ?>
	<main class="narrow">
		<div class="card login">
			<img class="mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/icon.svg' ); ?>" alt="" width="40" height="40">
			<h1><?php esc_html_e( 'Not set up yet', 'surface-shield' ); ?></h1>
			<p><?php esc_html_e( 'The desk has no main login yet. A site administrator sets its username and password once in wp-admin, under Warranty desk; everything else is managed here.', 'surface-shield' ); ?></p>
		</div>
	</main>

<?php elseif ( 'login' === $desk['view'] ) : ?>
	<main class="narrow">
		<form class="card login" method="post" action="<?php echo esc_url( $ss_url ); ?>">
			<img class="mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/icon.svg' ); ?>" alt="" width="40" height="40">
			<h1><?php esc_html_e( 'Sign in', 'surface-shield' ); ?></h1>
			<p><?php esc_html_e( 'Use the username and password you were given for the warranty desk.', 'surface-shield' ); ?></p>
			<?php if ( $desk['error'] ) : ?>
				<?php $ss_msg( $desk['error'], true ); ?>
			<?php endif; ?>
			<input type="hidden" name="ss_do" value="login">
			<div class="field">
				<label for="ss-user"><?php esc_html_e( 'Username', 'surface-shield' ); ?></label>
				<input id="ss-user" name="ss_user" type="text" value="<?php echo esc_attr( isset( $_POST['ss_user'] ) ? sanitize_user( wp_unslash( $_POST['ss_user'] ), true ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- refilled after a failed sign-in. ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required<?php echo $desk['error'] ? '' : ' autofocus'; ?>>
			</div>
			<div class="field">
				<label for="ss-pass"><?php esc_html_e( 'Password', 'surface-shield' ); ?></label>
				<div class="with-btn">
					<input id="ss-pass" name="ss_pass" type="password" autocomplete="current-password" required<?php echo $desk['error'] ? ' autofocus' : ''; ?>>
					<button class="btn ghost icon" type="button" data-reveal="ss-pass" aria-label="<?php esc_attr_e( 'Show password', 'surface-shield' ); ?>" aria-pressed="false"><?php $ss_icon( 'eye' ); ?></button>
				</div>
			</div>
			<button class="btn wide" type="submit"><span><?php esc_html_e( 'Sign in', 'surface-shield' ); ?></span></button>
		</form>
	</main>

<?php elseif ( 'form' === $desk['view'] ) : ?>
	<?php
	$ss_r      = $desk['record'];
	$ss_groups = array(
		__( 'Car PPF', 'surface-shield' )          => surface_shield_products(),
		__( 'Surface coatings', 'surface-shield' ) => surface_shield_coatings(),
	);
	// Location → its companies, from Locations & companies.
	$ss_companies = array();
	foreach ( $ss_places as $ss_t ) {
		$ss_companies[ $ss_t->parent ][] = $ss_t;
	}
	$ss_place = null;
	foreach ( $ss_places as $ss_t ) {
		$ss_place = (int) $ss_r['place'] === $ss_t->term_id ? $ss_t : $ss_place;
	}
	$ss_today = current_time( 'Y-m-d' );
	?>
	<main class="mid">
		<a class="back" href="<?php echo esc_url( $ss_url ); ?>"><?php $ss_icon( 'left' ); ?><?php esc_html_e( 'All installations', 'surface-shield' ); ?></a>
		<div class="head">
			<div>
				<h1><?php echo esc_html( $ss_titles['form'] ); ?></h1>
				<?php if ( $ss_r['id'] && $ss_r['reference'] ) : ?>
					<?php /* translators: %s: warranty reference */ ?>
					<p><?php echo esc_html( sprintf( __( 'Warranty no. %s', 'surface-shield' ), $ss_r['reference'] ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $desk['error'] ) : ?>
			<?php $ss_msg( $desk['error'], true ); ?>
		<?php endif; ?>
		<form class="card form" method="post" action="<?php echo esc_url( $ss_url ); ?>" data-guard>
			<?php $ss_hidden( 'save', $ss_token ); ?>
			<input type="hidden" name="id" value="<?php echo (int) $ss_r['id']; ?>">

			<fieldset>
				<legend><?php esc_html_e( 'Customer', 'surface-shield' ); ?></legend>
				<div class="grid">
					<div class="full">
						<label for="ss-name"><?php esc_html_e( 'Customer name', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ss-name" name="ss_install[name]" type="text" value="<?php echo esc_attr( $ss_r['name'] ); ?>" autocomplete="off" required<?php echo $ss_r['id'] ? '' : ' autofocus'; ?>>
					</div>
					<div>
						<label for="ss-email"><?php esc_html_e( 'Email', 'surface-shield' ); ?></label>
						<input id="ss-email" name="ss_install[email]" type="email" inputmode="email" value="<?php echo esc_attr( $ss_r['email'] ); ?>" autocomplete="off" spellcheck="false" aria-describedby="ss-contact-hint">
					</div>
					<div>
						<label for="ss-phone"><?php esc_html_e( 'Phone', 'surface-shield' ); ?></label>
						<input id="ss-phone" name="ss_install[phone]" type="tel" inputmode="tel" value="<?php echo esc_attr( $ss_r['phone'] ); ?>" autocomplete="off" aria-describedby="ss-contact-hint">
					</div>
					<p class="full hint" id="ss-contact-hint" style="margin-top:-0.4rem"><?php esc_html_e( 'Email, phone or both — the customer checks their warranty with either one and the reference number. With an email, they are sent their certificate.', 'surface-shield' ); ?></p>
				</div>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( 'Product and fitting', 'surface-shield' ); ?></legend>
				<div class="grid">
					<div>
						<label for="ss-product"><?php esc_html_e( 'Product fitted', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<select id="ss-product" name="ss_install[product]" required>
							<option value=""><?php esc_html_e( 'Choose a product…', 'surface-shield' ); ?></option>
							<?php foreach ( $ss_groups as $ss_label => $ss_list ) : ?>
								<optgroup label="<?php echo esc_attr( $ss_label ); ?>">
									<?php foreach ( $ss_list as $ss_p ) : ?>
										<option value="<?php echo esc_attr( $ss_p['id'] ); ?>" <?php selected( $ss_r['product'], $ss_p['id'] ); ?>><?php echo esc_html( surface_shield_label( $ss_p ) ); ?></option>
									<?php endforeach; ?>
								</optgroup>
							<?php endforeach; ?>
						</select>
					</div>
					<div>
						<label for="ss-fit-date"><?php esc_html_e( 'Fitting date', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ss-fit-date" name="ss_install[fit_date]" type="date" value="<?php echo esc_attr( $ss_r['fit_date'] ? $ss_r['fit_date'] : ( $ss_r['id'] ? '' : $ss_today ) ); ?>" max="<?php echo esc_attr( $ss_today ); ?>" required>
					</div>
					<div>
						<label for="ss-coverage"><?php esc_html_e( 'Coverage area', 'surface-shield' ); ?></label>
						<input id="ss-coverage" name="ss_install[coverage]" type="text" value="<?php echo esc_attr( $ss_r['coverage'] ); ?>" placeholder="<?php esc_attr_e( 'Full body', 'surface-shield' ); ?>">
					</div>
					<div>
						<label for="ss-price"><?php esc_html_e( 'Price charged (₹)', 'surface-shield' ); ?></label>
						<input id="ss-price" name="ss_install[price]" type="text" inputmode="decimal" value="<?php echo esc_attr( $ss_r['price'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. 18500', 'surface-shield' ); ?>" autocomplete="off" aria-describedby="ss-price-hint">
						<span class="hint" id="ss-price-hint"><?php esc_html_e( 'Internal only — never shown to the customer or on the certificate.', 'surface-shield' ); ?></span>
					</div>
					<div>
						<label for="ss-reference"><?php esc_html_e( 'Reference number', 'surface-shield' ); ?></label>
						<input id="ss-reference" name="ss_install[reference]" type="text" value="<?php echo esc_attr( $ss_r['reference'] ); ?>" spellcheck="false" placeholder="<?php echo esc_attr( $ss_r['id'] ? surface_shield_install_reference( $ss_r['id'] ) : __( 'Made for you when left blank', 'surface-shield' ) ); ?>" aria-describedby="ss-ref-hint">
						<span class="hint" id="ss-ref-hint"><?php esc_html_e( 'Goes on the invoice and the certificate.', 'surface-shield' ); ?></span>
					</div>
				</div>
			</fieldset>

			<fieldset>
				<legend><?php $ss_icon( 'car' ); ?><?php esc_html_e( 'Vehicle details', 'surface-shield' ); ?></legend>
				<div class="grid">
					<div>
						<label for="ss-reg-no"><?php esc_html_e( 'Registration No / VIN', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ss-reg-no" class="upper" name="ss_install[reg_no]" type="text" value="<?php echo esc_attr( $ss_r['reg_no'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. TS09AB1234', 'surface-shield' ); ?>" autocapitalize="characters" autocomplete="off" spellcheck="false" maxlength="40" required data-upper>
					</div>
					<div>
						<label for="ss-colour"><?php esc_html_e( 'Vehicle colour', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ss-colour" name="ss_install[colour]" type="text" value="<?php echo esc_attr( $ss_r['colour'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. Pearl white', 'surface-shield' ); ?>" maxlength="60" required>
					</div>
					<div class="full">
						<label for="ss-model"><?php esc_html_e( 'Name and model', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ss-model" name="ss_install[model]" type="text" value="<?php echo esc_attr( $ss_r['model'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. Hyundai Creta SX(O)', 'surface-shield' ); ?>" maxlength="120" required>
					</div>
				</div>
			</fieldset>

			<?php if ( ! $ss_places ) : ?>
				<fieldset>
					<legend><?php $ss_icon( 'pin' ); ?><?php esc_html_e( 'Location', 'surface-shield' ); ?></legend>
					<?php $ss_msg( $ss_admin ? __( 'Add a location and its companies first — every installation is filed under one.', 'surface-shield' ) : __( 'This login has no company yet. Ask the admin to add one.', 'surface-shield' ), true ); ?>
					<?php if ( $ss_admin ) : ?><a class="btn ghost" href="<?php echo esc_url( surface_shield_desk_url( array( 'view' => 'places' ) ) ); ?>"><?php $ss_icon( 'building' ); ?><span><?php esc_html_e( 'Locations & companies', 'surface-shield' ); ?></span></a><?php endif; ?>
				</fieldset>
			<?php else : ?>
				<fieldset>
					<legend><?php $ss_icon( 'pin' ); ?><?php esc_html_e( 'Location', 'surface-shield' ); ?></legend>
					<div class="grid">
						<?php if ( count( $ss_places ) === 1 ) : ?>
							<div>
								<label for="ss-location"><?php esc_html_e( 'Location', 'surface-shield' ); ?></label>
								<input id="ss-location" type="text" value="<?php echo esc_attr( get_term( $ss_places[0]->parent, 'ss_place' )->name ); ?>" readonly>
							</div>
							<div>
								<label for="ss-place"><?php esc_html_e( 'Company', 'surface-shield' ); ?></label>
								<input id="ss-place" type="text" value="<?php echo esc_attr( $ss_places[0]->name ); ?>" readonly>
							</div>
						<?php else : ?>
							<div>
								<label for="ss-location"><?php esc_html_e( 'Location', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<select id="ss-location" required>
									<option value=""><?php esc_html_e( 'Choose a location…', 'surface-shield' ); ?></option>
									<?php foreach ( array_keys( $ss_companies ) as $ss_c ) : ?>
										<option value="<?php echo (int) $ss_c; ?>" <?php selected( $ss_place ? $ss_place->parent : ( 1 === count( $ss_companies ) ? $ss_c : 0 ), $ss_c ); ?>><?php echo esc_html( get_term( $ss_c, 'ss_place' )->name ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div>
								<label for="ss-place"><?php esc_html_e( 'Company', 'surface-shield' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<select id="ss-place" name="ss_install[place]" required>
									<option value=""><?php esc_html_e( 'Choose a company…', 'surface-shield' ); ?></option>
									<?php foreach ( $ss_companies as $ss_c => $ss_locs ) : ?>
										<optgroup label="<?php echo esc_attr( get_term( $ss_c, 'ss_place' )->name ); ?>" data-location="<?php echo (int) $ss_c; ?>">
											<?php foreach ( $ss_locs as $ss_t ) : ?>
												<option value="<?php echo (int) $ss_t->term_id; ?>" <?php selected( (int) $ss_r['place'], $ss_t->term_id ); ?>><?php echo esc_html( $ss_t->name ); ?></option>
											<?php endforeach; ?>
										</optgroup>
									<?php endforeach; ?>
								</select>
							</div>
						<?php endif; ?>
					</div>
				</fieldset>
			<?php endif; ?>

			<fieldset>
				<legend><?php esc_html_e( 'Notes', 'surface-shield' ); ?></legend>
				<label for="ss-remark"><?php esc_html_e( 'Description / remark', 'surface-shield' ); ?></label>
				<textarea id="ss-remark" name="ss_install[remark]" rows="3"><?php echo esc_textarea( $ss_r['remark'] ); ?></textarea>
			</fieldset>

			<div class="savebar">
				<span class="hint savehint"><?php echo esc_html( $ss_r['id'] ? __( 'Changes apply to the customer’s certificate straight away.', 'surface-shield' ) : __( 'Fields marked * are required.', 'surface-shield' ) ); ?></span>
				<button class="btn" type="submit" data-busy="<?php esc_attr_e( 'Saving…', 'surface-shield' ); ?>"><?php $ss_icon( 'check' ); ?><span><?php echo esc_html( $ss_r['id'] ? __( 'Save changes', 'surface-shield' ) : __( 'Add installation', 'surface-shield' ) ); ?></span></button>
			</div>
		</form>

		<?php if ( $ss_r['id'] ) : ?>
			<form class="danger-zone" method="post" action="<?php echo esc_url( $ss_url ); ?>" data-confirm="<?php esc_attr_e( 'Remove this installation? The customer will no longer find their warranty.', 'surface-shield' ); ?>">
				<?php $ss_hidden( 'delete', $ss_token ); ?>
				<input type="hidden" name="id" value="<?php echo (int) $ss_r['id']; ?>">
				<p><?php esc_html_e( 'Removing it takes the warranty off the customer’s check page.', 'surface-shield' ); ?></p>
				<button class="btn danger sm" type="submit"><?php $ss_icon( 'trash' ); ?><span><?php esc_html_e( 'Remove installation', 'surface-shield' ); ?></span></button>
			</form>
		<?php endif; ?>
	</main>

<?php elseif ( 'places' === $desk['view'] ) : ?>
	<?php
	$ss_companies = $desk['locations'];
	/**
	 * Rename (opens in place) and remove, for a location or a company.
	 *
	 * @param WP_Term $t Location or company.
	 */
	$ss_place_acts = function ( $t ) use ( $ss_hidden, $ss_token, $ss_icon, $ss_url ) {
		?>
		<div class="acts">
			<details class="edit-in">
				<summary class="btn quiet sm"><?php $ss_icon( 'edit' ); ?><span class="lbl"><?php esc_html_e( 'Rename', 'surface-shield' ); ?></span></summary>
				<form method="post" action="<?php echo esc_url( $ss_url ); ?>">
					<?php $ss_hidden( 'place_rename', $ss_token ); ?>
					<input type="hidden" name="term" value="<?php echo (int) $t->term_id; ?>">
					<input name="name" type="text" value="<?php echo esc_attr( $t->name ); ?>" required aria-label="<?php esc_attr_e( 'New name', 'surface-shield' ); ?>">
					<button class="btn sm" type="submit"><span><?php esc_html_e( 'Save', 'surface-shield' ); ?></span></button>
					<button class="btn quiet sm" type="button" data-close><?php esc_html_e( 'Cancel', 'surface-shield' ); ?></button>
				</form>
			</details>
			<form method="post" action="<?php echo esc_url( $ss_url ); ?>" data-confirm="<?php echo esc_attr( sprintf( /* translators: %s: name */ __( 'Remove %s?', 'surface-shield' ), $t->name ) ); ?>">
				<?php $ss_hidden( 'place_delete', $ss_token ); ?>
				<input type="hidden" name="term" value="<?php echo (int) $t->term_id; ?>">
				<button class="btn quiet sm icon" type="submit" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: name */ __( 'Remove %s', 'surface-shield' ), $t->name ) ); ?>" title="<?php esc_attr_e( 'Remove', 'surface-shield' ); ?>"><?php $ss_icon( 'trash' ); ?></button>
			</form>
		</div>
		<?php
	};
	?>
	<main class="mid">
		<div class="head">
			<div>
				<h1><?php echo esc_html( $ss_titles['places'] ); ?></h1>
				<p><?php esc_html_e( 'Every installation is filed under a company, and staff logins see only their own.', 'surface-shield' ); ?></p>
			</div>
		</div>
		<?php if ( $desk['error'] ) : ?>
			<?php $ss_msg( $desk['error'], true ); ?>
		<?php elseif ( 'saved' === $desk['done'] ) : ?>
			<?php $ss_msg( __( 'Saved.', 'surface-shield' ) ); ?>
		<?php endif; ?>

		<div class="card add">
			<h2><label for="ss-new-co"><?php esc_html_e( 'Add a location', 'surface-shield' ); ?></label></h2>
			<form class="row" method="post" action="<?php echo esc_url( $ss_url ); ?>">
				<?php $ss_hidden( 'place_add', $ss_token ); ?>
				<input id="ss-new-co" name="name" type="text" required placeholder="<?php esc_attr_e( 'Location name', 'surface-shield' ); ?>"<?php echo $ss_companies ? '' : ' autofocus'; ?>>
				<button class="btn" type="submit"><?php $ss_icon( 'plus' ); ?><span class="long"><?php esc_html_e( 'Add location', 'surface-shield' ); ?></span><span class="short"><?php esc_html_e( 'Add', 'surface-shield' ); ?></span></button>
			</form>
		</div>

		<?php if ( ! $ss_companies ) : ?>
			<div class="card empty">
				<?php $ss_icon( 'building' ); ?>
				<h2><?php esc_html_e( 'No locations yet', 'surface-shield' ); ?></h2>
				<p><?php esc_html_e( 'Add the first location above, then its companies. After that, give each company’s staff their own login.', 'surface-shield' ); ?></p>
			</div>
		<?php endif; ?>

		<?php foreach ( $ss_companies as $ss_c ) : ?>
			<?php $ss_locs = get_terms( array( 'taxonomy' => 'ss_place', 'hide_empty' => false, 'parent' => $ss_c->term_id, 'orderby' => 'name' ) ); ?>
			<section class="card" aria-labelledby="ss-co-<?php echo (int) $ss_c->term_id; ?>">
				<div class="co-head">
					<h2 id="ss-co-<?php echo (int) $ss_c->term_id; ?>"><?php $ss_icon( 'building' ); ?><?php echo esc_html( $ss_c->name ); ?></h2>
					<?php /* translators: %d: number of companies */ ?>
					<span class="count"><?php echo esc_html( sprintf( _n( '%d company', '%d companies', count( $ss_locs ), 'surface-shield' ), count( $ss_locs ) ) ); ?></span>
					<?php $ss_place_acts( $ss_c ); ?>
				</div>
				<?php foreach ( $ss_locs as $ss_l ) : ?>
					<div class="item">
						<div class="what">
							<?php $ss_icon( 'pin' ); ?>
							<b><?php echo esc_html( $ss_l->name ); ?></b>
							<?php /* translators: %d: number of installations */ ?>
							<small><?php echo esc_html( sprintf( _n( '%d installation', '%d installations', $ss_l->count, 'surface-shield' ), $ss_l->count ) ); ?></small>
						</div>
						<?php $ss_place_acts( $ss_l ); ?>
					</div>
				<?php endforeach; ?>
				<div class="add-loc">
					<form method="post" action="<?php echo esc_url( $ss_url ); ?>">
						<?php $ss_hidden( 'place_add', $ss_token ); ?>
						<input type="hidden" name="parent" value="<?php echo (int) $ss_c->term_id; ?>">
						<?php /* translators: %s: location */ ?>
						<input name="name" type="text" required placeholder="<?php echo esc_attr( sprintf( __( 'New company for %s', 'surface-shield' ), $ss_c->name ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'New company for %s', 'surface-shield' ), $ss_c->name ) ); ?>">
						<button class="btn ghost" type="submit"><?php $ss_icon( 'plus' ); ?><span class="long"><?php esc_html_e( 'Add company', 'surface-shield' ); ?></span><span class="short"><?php esc_html_e( 'Add', 'surface-shield' ); ?></span></button>
					</form>
				</div>
			</section>
		<?php endforeach; ?>
	</main>

<?php elseif ( 'staff' === $desk['view'] ) : ?>
	<?php $ss_main = (string) get_option( 'ss_desk_user' ); ?>
	<main class="mid">
		<div class="head">
			<div>
				<h1><?php echo esc_html( $ss_titles['staff'] ); ?></h1>
				<p><?php esc_html_e( 'Each login sees and adds installations for its own company, or for every company of a location.', 'surface-shield' ); ?></p>
			</div>
		</div>
		<?php if ( $desk['error'] ) : ?>
			<?php $ss_msg( $desk['error'], true ); ?>
		<?php elseif ( 'saved' === $desk['done'] ) : ?>
			<?php $ss_msg( __( 'Saved.', 'surface-shield' ) ); ?>
		<?php endif; ?>

		<?php if ( ! $desk['locations'] ) : ?>
			<div class="card empty">
				<?php $ss_icon( 'building' ); ?>
				<h2><?php esc_html_e( 'Add a location first', 'surface-shield' ); ?></h2>
				<p><?php esc_html_e( 'Every staff login belongs to a location or one of its companies.', 'surface-shield' ); ?></p>
				<div class="row"><a class="btn" href="<?php echo esc_url( surface_shield_desk_url( array( 'view' => 'places' ) ) ); ?>"><?php $ss_icon( 'building' ); ?><span><?php esc_html_e( 'Locations & companies', 'surface-shield' ); ?></span></a></div>
			</div>
		<?php else : ?>
			<form class="card add" method="post" action="<?php echo esc_url( $ss_url ); ?>">
				<h2><?php esc_html_e( 'New staff login', 'surface-shield' ); ?></h2>
				<?php $ss_hidden( 'staff_add', $ss_token ); ?>
				<div class="grid">
					<div>
						<label for="ss-new-login"><?php esc_html_e( 'Username', 'surface-shield' ); ?></label>
						<input id="ss-new-login" name="login" type="text" required minlength="3" autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="<?php esc_attr_e( 'e.g. banjarahills', 'surface-shield' ); ?>">
					</div>
					<div>
						<label for="ss-new-pass"><?php esc_html_e( 'Password', 'surface-shield' ); ?></label>
						<div class="with-btn">
							<input id="ss-new-pass" name="pass" type="text" required minlength="10" autocomplete="new-password" spellcheck="false" placeholder="<?php esc_attr_e( '10 characters or more', 'surface-shield' ); ?>">
							<button class="btn ghost icon" type="button" data-generate="ss-new-pass" aria-label="<?php esc_attr_e( 'Make a strong password', 'surface-shield' ); ?>" title="<?php esc_attr_e( 'Make a strong password', 'surface-shield' ); ?>"><?php $ss_icon( 'dice' ); ?></button>
							<button class="btn ghost icon" type="button" data-copy="ss-new-pass" aria-label="<?php esc_attr_e( 'Copy password', 'surface-shield' ); ?>" title="<?php esc_attr_e( 'Copy', 'surface-shield' ); ?>"><?php $ss_icon( 'copy' ); ?></button>
						</div>
					</div>
					<div class="full">
						<label for="ss-new-place"><?php esc_html_e( 'Access', 'surface-shield' ); ?></label>
						<?php $ss_place_select( 'place', 0, $desk['locations'], 'ss-new-place' ); ?>
						<span class="hint"><?php esc_html_e( 'Copy the password before adding — it is not shown again. Send the username and password to the staff member.', 'surface-shield' ); ?></span>
					</div>
				</div>
				<div class="row" style="margin-top:1.25rem">
					<button class="btn" type="submit"><?php $ss_icon( 'plus' ); ?><span><?php esc_html_e( 'Add login', 'surface-shield' ); ?></span></button>
				</div>
			</form>
		<?php endif; ?>

		<section class="card" aria-labelledby="ss-logins" style="margin-top:1rem">
			<div class="co-head"><h2 id="ss-logins"><?php $ss_icon( 'key' ); ?><?php esc_html_e( 'Logins', 'surface-shield' ); ?></h2><span class="count"><?php echo esc_html( count( $desk['staff'] ) + 1 ); ?></span></div>
			<div class="item">
				<div class="what">
					<b><?php echo esc_html( $ss_main ); ?></b>
					<span class="chip"><?php esc_html_e( 'You', 'surface-shield' ); ?></span>
					<small><?php esc_html_e( 'Main login · everything', 'surface-shield' ); ?></small>
				</div>
				<div class="acts">
					<details class="edit-in">
						<summary class="btn quiet sm"><?php $ss_icon( 'key' ); ?><span class="lbl"><?php esc_html_e( 'Change password', 'surface-shield' ); ?></span></summary>
						<form method="post" action="<?php echo esc_url( $ss_url ); ?>">
							<?php $ss_hidden( 'staff_update', $ss_token ); ?>
							<input type="hidden" name="login" value="<?php echo esc_attr( $ss_main ); ?>">
							<input name="current" type="password" required autocomplete="current-password" placeholder="<?php esc_attr_e( 'Current password', 'surface-shield' ); ?>" aria-label="<?php esc_attr_e( 'Current password', 'surface-shield' ); ?>">
							<input name="pass" type="password" required minlength="10" autocomplete="new-password" placeholder="<?php esc_attr_e( 'New password, 10+ characters', 'surface-shield' ); ?>" aria-label="<?php esc_attr_e( 'New password', 'surface-shield' ); ?>">
							<button class="btn sm" type="submit"><span><?php esc_html_e( 'Change and sign in again', 'surface-shield' ); ?></span></button>
							<button class="btn quiet sm" type="button" data-close><?php esc_html_e( 'Cancel', 'surface-shield' ); ?></button>
						</form>
					</details>
				</div>
			</div>
			<?php foreach ( $desk['staff'] as $ss_login => $ss_s ) : ?>
				<?php
				$ss_login = (string) $ss_login;
				$ss_where = surface_shield_place_label( get_term( (int) $ss_s['place'], 'ss_place' ) );
				$ss_pid   = 'ss-pw-' . md5( $ss_login );
				?>
				<div class="item">
					<div class="what">
						<b><?php echo esc_html( $ss_login ); ?></b>
						<small><?php echo esc_html( $ss_where ? $ss_where : __( 'No access — choose a company', 'surface-shield' ) ); ?></small>
					</div>
					<div class="acts">
						<details class="edit-in">
							<summary class="btn quiet sm"><?php $ss_icon( 'edit' ); ?><span class="lbl"><?php esc_html_e( 'Edit', 'surface-shield' ); ?></span></summary>
							<form method="post" action="<?php echo esc_url( $ss_url ); ?>">
								<?php $ss_hidden( 'staff_update', $ss_token ); ?>
								<input type="hidden" name="login" value="<?php echo esc_attr( $ss_login ); ?>">
								<?php $ss_place_select( 'place', (int) $ss_s['place'], $desk['locations'] ); ?>
								<div class="with-btn">
									<input id="<?php echo esc_attr( $ss_pid ); ?>" name="pass" type="text" minlength="10" autocomplete="new-password" spellcheck="false" placeholder="<?php esc_attr_e( 'New password (optional)', 'surface-shield' ); ?>" aria-label="<?php esc_attr_e( 'New password', 'surface-shield' ); ?>">
									<button class="btn ghost sm icon" type="button" data-generate="<?php echo esc_attr( $ss_pid ); ?>" aria-label="<?php esc_attr_e( 'Make a strong password', 'surface-shield' ); ?>" title="<?php esc_attr_e( 'Make a strong password', 'surface-shield' ); ?>"><?php $ss_icon( 'dice' ); ?></button>
									<button class="btn ghost sm icon" type="button" data-copy="<?php echo esc_attr( $ss_pid ); ?>" aria-label="<?php esc_attr_e( 'Copy password', 'surface-shield' ); ?>" title="<?php esc_attr_e( 'Copy', 'surface-shield' ); ?>"><?php $ss_icon( 'copy' ); ?></button>
								</div>
								<button class="btn sm" type="submit"><span><?php esc_html_e( 'Save', 'surface-shield' ); ?></span></button>
								<button class="btn quiet sm" type="button" data-close><?php esc_html_e( 'Cancel', 'surface-shield' ); ?></button>
							</form>
						</details>
						<form method="post" action="<?php echo esc_url( $ss_url ); ?>" data-confirm="<?php echo esc_attr( sprintf( /* translators: %s: username */ __( 'Remove the login %s? They are signed out at once.', 'surface-shield' ), $ss_login ) ); ?>">
							<?php $ss_hidden( 'staff_delete', $ss_token ); ?>
							<input type="hidden" name="login" value="<?php echo esc_attr( $ss_login ); ?>">
							<button class="btn quiet sm icon" type="submit" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: username */ __( 'Remove %s', 'surface-shield' ), $ss_login ) ); ?>" title="<?php esc_attr_e( 'Remove', 'surface-shield' ); ?>"><?php $ss_icon( 'trash' ); ?></button>
						</form>
					</div>
				</div>
			<?php endforeach; ?>
		</section>
	</main>

<?php else : ?>
	<?php
	$ss_list   = $desk['list'];
	$ss_done   = array(
		'saved'   => __( 'Installation saved.', 'surface-shield' ),
		'deleted' => __( 'Installation removed.', 'surface-shield' ),
	);
	$ss_import = $desk['import'];
	$ss_filter = isset( $desk['filter'] ) ? (int) $desk['filter'] : 0;
	$ss_f      = $desk['filters'];
	$ss_fargs  = surface_shield_desk_filter_args( $ss_f );
	$ss_args   = array_filter( array( 'q' => $desk['q'], 'place' => $ss_filter ) ) + $ss_fargs;
	$ss_stamp  = get_option( 'date_format' ) . ', ' . get_option( 'time_format' );
	$ss_many   = count( $ss_places ) > 1;
	$ss_now    = strtotime( current_time( 'Y-m-d' ) );
	// The filter: locations (main login) and companies, grouped.
	$ss_by_co = array();
	foreach ( $ss_places as $ss_t ) {
		$ss_by_co[ $ss_t->parent ][] = $ss_t;
	}
	?>
	<main>
		<div class="head">
			<div>
				<h1><?php esc_html_e( 'Installations', 'surface-shield' ); ?></h1>
				<p>
					<?php
					/* translators: %d: number of installations */
					echo esc_html( sprintf( _n( '%d installation', '%d installations', $ss_list->found_posts, 'surface-shield' ), $ss_list->found_posts ) );
					echo '' !== $desk['q'] || $ss_filter || array_diff_key( $ss_fargs, array( 'sort' => 1 ) ) ? ' ' . esc_html__( 'match', 'surface-shield' ) : '';
					?>
				</p>
			</div>
			<a class="btn" href="<?php echo esc_url( surface_shield_desk_url( array( 'edit' => 1 ) ) ); ?>"><?php $ss_icon( 'plus' ); ?><span><?php esc_html_e( 'New installation', 'surface-shield' ); ?></span></a>
		</div>

		<?php if ( $desk['error'] ) : ?>
			<?php $ss_msg( $desk['error'], true ); ?>
		<?php elseif ( isset( $ss_done[ $desk['done'] ] ) ) : ?>
			<?php $ss_msg( $ss_done[ $desk['done'] ] ); ?>
		<?php endif; ?>
		<?php if ( $ss_import ) : ?>
			<div class="msg<?php echo $ss_import['errors'] ? ' bad' : ''; ?>" role="status">
				<?php $ss_icon( $ss_import['errors'] ? 'alert' : 'check' ); ?>
				<div>
					<?php /* translators: 1: installations added, 2: rows skipped as already recorded */ ?>
					<strong><?php echo esc_html( sprintf( __( '%1$d added, %2$d already recorded and skipped.', 'surface-shield' ), $ss_import['added'], count( $ss_import['skipped'] ) ) ); ?></strong>
					<?php if ( $ss_import['errors'] || $ss_import['skipped'] ) : ?>
						<ul>
							<?php foreach ( array_merge( $ss_import['errors'], $ss_import['skipped'] ) as $ss_line ) : ?>
								<li><?php echo esc_html( $ss_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<form class="tools" method="get" action="<?php echo esc_url( $ss_url ); ?>" role="search">
			<?php if ( ! get_option( 'permalink_structure' ) ) : ?>
				<input type="hidden" name="ss_desk" value="1">
			<?php endif; ?>
			<div class="search">
				<?php $ss_icon( 'search' ); ?>
				<input id="ss-q" type="search" name="q" value="<?php echo esc_attr( $desk['q'] ); ?>" placeholder="<?php esc_attr_e( 'Name, phone, reference or reg. no.', 'surface-shield' ); ?>" aria-label="<?php esc_attr_e( 'Search installations', 'surface-shield' ); ?>" autocomplete="off" spellcheck="false" enterkeyhint="search">
				<?php if ( '' !== $desk['q'] ) : ?>
					<a class="btn quiet sm icon clear" href="<?php echo esc_url( surface_shield_desk_url( array_filter( array( 'place' => $ss_filter ) ) ) ); ?>" aria-label="<?php esc_attr_e( 'Clear search', 'surface-shield' ); ?>"><?php $ss_icon( 'x' ); ?></a>
				<?php else : ?>
					<kbd aria-hidden="true">/</kbd>
				<?php endif; ?>
			</div>
			<?php if ( $ss_many ) : ?>
				<select name="place" aria-label="<?php esc_attr_e( 'Location or company', 'surface-shield' ); ?>" data-autosubmit>
					<option value=""><?php esc_html_e( 'All locations', 'surface-shield' ); ?></option>
					<?php foreach ( $ss_by_co as $ss_c => $ss_locs ) : ?>
						<?php $ss_cname = get_term( $ss_c, 'ss_place' )->name; ?>
						<optgroup label="<?php echo esc_attr( $ss_cname ); ?>">
							<?php if ( $ss_admin ) : ?>
								<?php /* translators: %s: location */ ?>
								<option value="<?php echo (int) $ss_c; ?>" <?php selected( $ss_filter, $ss_c ); ?>><?php echo esc_html( sprintf( __( 'All of %s', 'surface-shield' ), $ss_cname ) ); ?></option>
							<?php endif; ?>
							<?php foreach ( $ss_locs as $ss_t ) : ?>
								<option value="<?php echo (int) $ss_t->term_id; ?>" <?php selected( $ss_filter, $ss_t->term_id ); ?>><?php echo esc_html( $ss_t->name ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>
			<details class="fbox" open<?php echo array_diff_key( $ss_fargs, array( 'sort' => 1, 'by' => 1 ) ) ? ' data-active' : ''; ?>>
				<summary class="btn ghost"><?php $ss_icon( 'filter' ); ?><span><?php esc_html_e( 'Filters & sort', 'surface-shield' ); ?></span><?php if ( array_diff_key( $ss_fargs, array( 'sort' => 1, 'by' => 1 ) ) ) : ?><span class="dot" aria-label="<?php esc_attr_e( 'active', 'surface-shield' ); ?>"></span><?php endif; ?></summary>
			<div class="filters">
				<label class="fld"><span><?php esc_html_e( 'Date', 'surface-shield' ); ?></span>
				<select name="by">
					<option value="fit" <?php selected( $ss_f['by'], 'fit' ); ?>><?php esc_html_e( 'Date fitted', 'surface-shield' ); ?></option>
					<option value="added" <?php selected( $ss_f['by'], '' ); ?>><?php esc_html_e( 'Date added', 'surface-shield' ); ?></option>
				</select>
				</label>
				<label class="fld"><span><?php esc_html_e( 'Period', 'surface-shield' ); ?></span>
				<select name="period" id="ss-period" data-autosubmit>
					<?php foreach ( surface_shield_desk_periods() as $ss_k => $ss_l ) : ?>
						<option value="<?php echo esc_attr( $ss_k ); ?>" <?php selected( $ss_f['period'], $ss_k ); ?>><?php echo esc_html( $ss_l ); ?></option>
					<?php endforeach; ?>
				</select>
				</label>
				<label class="fld"><span><?php esc_html_e( 'Date or from', 'surface-shield' ); ?></span><input type="date" name="from" value="<?php echo esc_attr( $ss_f['from'] ); ?>" data-custom></label>
				<label class="fld"><span><?php esc_html_e( 'To (optional)', 'surface-shield' ); ?></span><input type="date" name="to" value="<?php echo esc_attr( $ss_f['to'] ); ?>" data-custom></label>
				<label class="fld"><span><?php esc_html_e( 'Warranty', 'surface-shield' ); ?></span>
				<select name="status" data-autosubmit>
					<?php foreach ( surface_shield_desk_statuses() as $ss_k => $ss_l ) : ?>
						<option value="<?php echo esc_attr( $ss_k ); ?>" <?php selected( $ss_f['status'], $ss_k ); ?>><?php echo esc_html( $ss_l ); ?></option>
					<?php endforeach; ?>
				</select>
				</label>
				<label class="fld"><span><?php esc_html_e( 'Product', 'surface-shield' ); ?></span>
				<select name="product" data-autosubmit>
					<option value=""><?php esc_html_e( 'All products', 'surface-shield' ); ?></option>
					<?php foreach ( array_merge( surface_shield_products(), surface_shield_coatings() ) as $ss_l ) : ?>
						<option value="<?php echo esc_attr( $ss_l['id'] ); ?>" <?php selected( $ss_f['product'], $ss_l['id'] ); ?>><?php echo esc_html( surface_shield_label( $ss_l ) ); ?></option>
					<?php endforeach; ?>
				</select>
				</label>
				<label class="fld"><span><?php esc_html_e( 'Sort by', 'surface-shield' ); ?></span>
				<select name="sort" data-autosubmit>
					<?php foreach ( surface_shield_desk_sorts() as $ss_k => $ss_l ) : ?>
						<option value="<?php echo esc_attr( $ss_k ); ?>" <?php selected( $ss_f['sort'], $ss_k ); ?>><?php echo esc_html( $ss_l[0] ); ?></option>
					<?php endforeach; ?>
				</select>
				</label>
				<div class="fbtns">
					<button class="btn" type="submit"><span><?php esc_html_e( 'Apply', 'surface-shield' ); ?></span></button>
			<?php if ( $ss_args ) : ?>
					<a class="btn ghost" href="<?php echo esc_url( $ss_url ); ?>"><?php $ss_icon( 'x' ); ?><span><?php esc_html_e( 'Reset', 'surface-shield' ); ?></span></a>
					<?php endif; ?>
				</div>
			</div>
			</details>
		</form>

		<?php if ( $ss_list->found_posts ) : ?>
			<div class="exports">
				<span>
					<?php
					/* translators: %d: number of installations */
					echo esc_html( sprintf( _n( 'Export this %d installation:', 'Export these %d installations:', $ss_list->found_posts, 'surface-shield' ), $ss_list->found_posts ) );
					?>
				</span>
				<a class="btn ghost sm" href="<?php echo esc_url( surface_shield_desk_url( $ss_args + array( 'export' => 'xlsx' ) ) ); ?>"><?php $ss_icon( 'file' ); ?><span><?php esc_html_e( 'Excel', 'surface-shield' ); ?></span></a>
				<a class="btn ghost sm" href="<?php echo esc_url( surface_shield_desk_url( $ss_args + array( 'export' => 'csv' ) ) ); ?>"><?php $ss_icon( 'file' ); ?><span><?php esc_html_e( 'CSV', 'surface-shield' ); ?></span></a>
				<a class="btn ghost sm" href="<?php echo esc_url( surface_shield_desk_url( $ss_args + array( 'export' => 'pdf' ) ) ); ?>" target="_blank" rel="noopener"><?php $ss_icon( 'file' ); ?><span><?php esc_html_e( 'PDF', 'surface-shield' ); ?></span></a>
			</div>
		<?php endif; ?>

		<details class="import"<?php echo $ss_import ? ' open' : ''; ?>>
			<summary class="btn quiet sm"><?php $ss_icon( 'upload' ); ?><span><?php esc_html_e( 'Import from Excel', 'surface-shield' ); ?></span></summary>
			<div class="card pad">
				<p>
					<?php esc_html_e( 'Upload an .xlsx workbook or a .csv file. The first row holds the headings; each row after it is one installation. Name, Product, Date of installation, an Email or Phone, Registration No/VIN, Vehicle colour and Name and model are required. Rows already recorded are skipped, so the same sheet can be uploaded again safely.', 'surface-shield' ); ?>
					<?php if ( $ss_many ) : ?>
						<?php esc_html_e( 'The Location and Company columns say where each one was fitted, spelt as on the form.', 'surface-shield' ); ?>
					<?php endif; ?>
					<a href="<?php echo esc_attr( 'data:text/csv;charset=utf-8,' . rawurlencode( implode( ',', $ss_import_heads ) . "\n" ) ); ?>" download="installations-template.csv"><?php esc_html_e( 'Download a blank template', 'surface-shield' ); ?></a>
				</p>
				<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( $ss_url ); ?>">
					<?php $ss_hidden( 'import', $ss_token ); ?>
					<input type="file" name="ss_sheet" accept=".xlsx,.csv" required aria-label="<?php esc_attr_e( 'Spreadsheet', 'surface-shield' ); ?>">
					<button class="btn" type="submit" data-busy><?php $ss_icon( 'upload' ); ?><span><?php esc_html_e( 'Import', 'surface-shield' ); ?></span></button>
				</form>
			</div>
		</details>

		<?php if ( ! $ss_list->have_posts() ) : ?>
			<div class="card empty">
				<?php if ( $ss_args ) : ?>
					<?php $ss_icon( 'search' ); ?>
					<h2><?php esc_html_e( 'Nothing matches', 'surface-shield' ); ?></h2>
					<p><?php esc_html_e( 'Try part of the name, the last digits of the phone number, or the registration number.', 'surface-shield' ); ?></p>
					<div class="row"><a class="btn ghost" href="<?php echo esc_url( $ss_url ); ?>"><?php $ss_icon( 'x' ); ?><span><?php esc_html_e( 'Clear search', 'surface-shield' ); ?></span></a></div>
				<?php else : ?>
					<?php $ss_icon( 'list' ); ?>
					<h2><?php esc_html_e( 'No installations yet', 'surface-shield' ); ?></h2>
					<p><?php esc_html_e( 'Add each job as it is finished, or import the ones already done from a spreadsheet.', 'surface-shield' ); ?></p>
					<div class="row"><a class="btn" href="<?php echo esc_url( surface_shield_desk_url( array( 'edit' => 1 ) ) ); ?>"><?php $ss_icon( 'plus' ); ?><span><?php esc_html_e( 'New installation', 'surface-shield' ); ?></span></a></div>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<div class="card table">
				<table>
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Customer', 'surface-shield' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Vehicle', 'surface-shield' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Product', 'surface-shield' ); ?></th>
							<?php if ( $ss_many || $ss_admin ) : ?>
								<th scope="col"><?php esc_html_e( 'Location', 'surface-shield' ); ?></th>
							<?php endif; ?>
							<th scope="col"><?php esc_html_e( 'Warranty', 'surface-shield' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Added', 'surface-shield' ); ?></th>
							<th scope="col"><span class="sr"><?php esc_html_e( 'Actions', 'surface-shield' ); ?></span></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $ss_list->posts as $ss_post ) : ?>
							<?php
							$ss_w       = surface_shield_warranty_for( $ss_post );
							$ss_email   = (string) get_post_meta( $ss_post->ID, '_ss_email', true );
							$ss_phone   = (string) get_post_meta( $ss_post->ID, '_ss_phone', true );
							$ss_ref     = (string) get_post_meta( $ss_post->ID, '_ss_reference', true );
							$ss_model   = (string) get_post_meta( $ss_post->ID, '_ss_model', true );
							$ss_reg     = (string) get_post_meta( $ss_post->ID, '_ss_reg_no', true );
							$ss_model   = '' === $ss_model . $ss_reg ? (string) get_post_meta( $ss_post->ID, '_ss_vehicle', true ) : $ss_model;
							$ss_cert    = surface_shield_cert_url( $ss_post );
							$ss_edit    = surface_shield_desk_url( array( 'edit' => 1, 'id' => $ss_post->ID ) );
							$ss_state   = surface_shield_desk_status( $ss_w );
							$ss_by      = (string) get_post_meta( $ss_post->ID, '_ss_created_by', true );
							?>
							<tr>
								<td class="who" data-label="<?php esc_attr_e( 'Customer', 'surface-shield' ); ?>">
									<a class="name" href="<?php echo esc_url( $ss_edit ); ?>"><?php echo esc_html( '' !== $ss_post->post_title ? $ss_post->post_title : __( '(no name)', 'surface-shield' ) ); ?></a>
									<small><?php echo esc_html( implode( ' · ', array_filter( array( $ss_ref, $ss_email, $ss_phone ) ) ) ); ?></small>
								</td>
								<td data-label="<?php esc_attr_e( 'Vehicle', 'surface-shield' ); ?>">
									<?php echo esc_html( '' !== $ss_model ? $ss_model : '—' ); ?>
									<?php if ( '' !== $ss_reg ) : ?>
										<small><?php echo esc_html( $ss_reg ); ?></small>
									<?php endif; ?>
								</td>
								<td data-label="<?php esc_attr_e( 'Product', 'surface-shield' ); ?>">
									<?php echo esc_html( $ss_w ? $ss_w['product'] : '—' ); ?>
									<?php if ( $ss_w ) : ?>
										<?php /* translators: %s: fitting date */ ?>
										<small><?php echo esc_html( sprintf( __( 'Fitted %s', 'surface-shield' ), $ss_w['fit_date'] ) ); ?></small>
									<?php endif; ?>
								</td>
								<?php if ( $ss_many || $ss_admin ) : ?>
									<td data-label="<?php esc_attr_e( 'Location', 'surface-shield' ); ?>"><?php echo esc_html( (string) get_post_meta( $ss_post->ID, '_ss_location', true ) ?: '—' ); ?></td>
								<?php endif; ?>
								<td data-label="<?php esc_attr_e( 'Warranty', 'surface-shield' ); ?>">
									<?php if ( $ss_w ) : ?>
										<?php if ( 'expired' === $ss_state ) : ?>
											<span class="pill off"><?php esc_html_e( 'Expired', 'surface-shield' ); ?></span>
										<?php elseif ( 'soon' === $ss_state ) : ?>
											<span class="pill soon"><?php esc_html_e( 'Ends soon', 'surface-shield' ); ?></span>
										<?php else : ?>
											<span class="pill"><?php esc_html_e( 'Active', 'surface-shield' ); ?></span>
										<?php endif; ?>
										<?php /* translators: %s: expiry date */ ?>
										<small><?php echo esc_html( sprintf( __( 'until %s', 'surface-shield' ), $ss_w['expires'] ) ); ?></small>
									<?php else : ?>
										—
									<?php endif; ?>
								</td>
								<td data-label="<?php esc_attr_e( 'Added', 'surface-shield' ); ?>">
									<?php echo esc_html( get_the_date( $ss_stamp, $ss_post ) ); ?>
									<?php /* translators: %s: desk username */ ?>
									<small><?php echo esc_html( '' !== $ss_by ? sprintf( __( 'by %s', 'surface-shield' ), $ss_by ) : __( 'Creator not recorded', 'surface-shield' ) ); ?></small>
								</td>
								<td class="go">
									<a class="btn quiet sm icon" href="<?php echo esc_url( $ss_edit ); ?>" title="<?php esc_attr_e( 'Edit', 'surface-shield' ); ?>"><?php $ss_icon( 'edit' ); ?><span class="sr"><?php /* translators: %s: customer */ echo esc_html( sprintf( __( 'Edit %s', 'surface-shield' ), $ss_post->post_title ) ); ?></span></a>
									<?php if ( $ss_cert ) : ?>
										<a class="btn quiet sm icon" href="<?php echo esc_url( $ss_cert ); ?>" target="_blank" rel="noopener" title="<?php esc_attr_e( 'Certificate', 'surface-shield' ); ?>"><?php $ss_icon( 'file' ); ?><span class="sr"><?php /* translators: %s: customer */ echo esc_html( sprintf( __( 'Certificate for %s (opens in a new tab)', 'surface-shield' ), $ss_post->post_title ) ); ?></span></a>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php if ( $ss_list->max_num_pages > 1 ) : ?>
				<nav class="pages" aria-label="<?php esc_attr_e( 'Pages', 'surface-shield' ); ?>">
					<span><?php if ( $desk['page'] > 1 ) : ?><a class="btn ghost sm" href="<?php echo esc_url( surface_shield_desk_url( $ss_args + array( 'pg' => $desk['page'] - 1 ) ) ); ?>"><?php $ss_icon( 'left' ); ?><span><?php esc_html_e( 'Newer', 'surface-shield' ); ?></span></a><?php endif; ?></span>
					<?php /* translators: 1: page number, 2: number of pages */ ?>
					<span><?php echo esc_html( sprintf( __( 'Page %1$d of %2$d', 'surface-shield' ), $desk['page'], $ss_list->max_num_pages ) ); ?></span>
					<span><?php if ( $desk['page'] < $ss_list->max_num_pages ) : ?><a class="btn ghost sm" href="<?php echo esc_url( surface_shield_desk_url( $ss_args + array( 'pg' => $desk['page'] + 1 ) ) ); ?>"><span><?php esc_html_e( 'Older', 'surface-shield' ); ?></span><?php $ss_icon( 'right' ); ?></a><?php endif; ?></span>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
	</main>
<?php endif; ?>

<script>
( function () {
	var dirty = false;

	// Every submit: ask first where asked, then show the button busy and block a
	// second click, so a slow connection never saves the same job twice.
	document.addEventListener( 'submit', function ( e ) {
		var form = e.target, ask = form.getAttribute( 'data-confirm' );
		if ( ask && ! window.confirm( ask ) ) {
			e.preventDefault();
			return;
		}
		if ( form.dataset.sent ) {
			e.preventDefault();
			return;
		}
		form.dataset.sent = '1';
		dirty = false;
		var btn = e.submitter || form.querySelector( '[type=submit]' );
		if ( btn && 'GET' !== form.method.toUpperCase() ) {
			setTimeout( function () {
				btn.disabled = true;
				btn.classList.add( 'is-busy' );
				btn.setAttribute( 'aria-busy', 'true' );
			} );
		}
	} );
	// Back/forward cache: a restored page must be usable again.
	window.addEventListener( 'pageshow', function () {
		document.querySelectorAll( 'form[data-sent]' ).forEach( function ( f ) {
			delete f.dataset.sent;
			f.querySelectorAll( '.is-busy' ).forEach( function ( b ) {
				b.disabled = false;
				b.classList.remove( 'is-busy' );
				b.removeAttribute( 'aria-busy' );
			} );
		} );
	} );

	// Unsaved changes on the installation form.
	var guard = document.querySelector( 'form[data-guard]' );
	if ( guard ) {
		guard.addEventListener( 'input', function () { dirty = true; } );
		window.addEventListener( 'beforeunload', function ( e ) {
			if ( dirty ) {
				e.preventDefault();
				e.returnValue = '';
			}
		} );
	}

	document.addEventListener( 'click', function ( e ) {
		var t = e.target.closest( 'button' );
		if ( ! t ) {
			return;
		}
		var field = document.getElementById( t.dataset.reveal || t.dataset.generate || t.dataset.copy || '' );
		if ( t.dataset.reveal && field ) {
			var show = 'password' === field.type;
			field.type = show ? 'text' : 'password';
			t.setAttribute( 'aria-pressed', show );
			t.setAttribute( 'aria-label', show ? <?php echo wp_json_encode( __( 'Hide password', 'surface-shield' ) ); ?> : <?php echo wp_json_encode( __( 'Show password', 'surface-shield' ) ); ?> );
		} else if ( t.dataset.generate && field ) {
			// 14 characters without look-alikes (0/O, 1/l/I), easy to read out.
			var set = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789', out = '', r = new Uint32Array( 14 );
			crypto.getRandomValues( r );
			r.forEach( function ( n ) { out += set[ n % set.length ]; } );
			field.value = out;
			field.focus();
			field.select();
		} else if ( t.dataset.copy && field && field.value ) {
			navigator.clipboard.writeText( field.value ).then( function () {
				var label = t.getAttribute( 'aria-label' );
				t.classList.add( 'is-copied' );
				t.setAttribute( 'aria-label', <?php echo wp_json_encode( __( 'Copied', 'surface-shield' ) ); ?> );
				t.title = <?php echo wp_json_encode( __( 'Copied', 'surface-shield' ) ); ?>;
				setTimeout( function () { t.setAttribute( 'aria-label', label ); t.title = label; }, 1600 );
			} );
		} else if ( t.hasAttribute( 'data-close' ) ) {
			var d = t.closest( 'details' );
			d.open = false;
			d.querySelector( 'summary' ).focus();
		}
	} );

	// An opened in-place editor focuses its first field; Escape closes it.
	document.querySelectorAll( 'details.edit-in' ).forEach( function ( d ) {
		d.addEventListener( 'toggle', function () {
			if ( d.open ) {
				var f = d.querySelector( 'input:not([type=hidden]), select' );
				if ( f ) {
					f.focus();
					if ( f.select && 'text' === f.type && f.value ) { f.select(); }
				}
			}
		} );
		d.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				d.open = false;
				d.querySelector( 'summary' ).focus();
			}
		} );
	} );

	// Registration numbers in capitals.
	document.querySelectorAll( '[data-upper]' ).forEach( function ( f ) {
		f.addEventListener( 'change', function () { f.value = f.value.toUpperCase().trim(); } );
	} );

	// The list filter applies as soon as it is picked.
	// Phones: the filter panel starts folded unless a filter is in use.
	var fbox = document.querySelector( '.fbox' );
	if ( fbox && ! fbox.hasAttribute( 'data-active' ) && window.matchMedia( '(max-width: 760px)' ).matches ) {
		fbox.open = false;
	}
	// Typing a date makes the period "Custom dates".
	document.querySelectorAll( '[data-custom]' ).forEach( function ( d ) {
		d.addEventListener( 'change', function () { document.getElementById( 'ss-period' ).value = 'custom'; } );
	} );
	// Leaving "Custom dates": empty the From/To boxes so old dates are not sent along.
	var per = document.getElementById( 'ss-period' );
	if ( per ) {
		per.addEventListener( 'change', function () {
			if ( 'custom' !== per.value ) {
				document.querySelectorAll( '[data-custom]' ).forEach( function ( d ) { d.value = ''; } );
			}
		} );
	}
	document.querySelectorAll( '[data-autosubmit]' ).forEach( function ( s ) {
		s.addEventListener( 'change', function () { s.form.requestSubmit(); } );
	} );

	// "/" jumps to search.
	var q = document.getElementById( 'ss-q' );
	if ( q ) {
		document.addEventListener( 'keydown', function ( e ) {
			if ( '/' === e.key && ! /INPUT|TEXTAREA|SELECT/.test( document.activeElement.tagName ) ) {
				e.preventDefault();
				q.focus();
				q.select();
			}
		} );
	}

	// The Company list shows only the chosen location's companies.
	var city = document.getElementById( 'ss-location' ), place = document.getElementById( 'ss-place' );
	if ( city && place && 'SELECT' === city.tagName ) {
		var only = function () {
			place.querySelectorAll( 'optgroup' ).forEach( function ( g ) {
				g.hidden = g.disabled = g.getAttribute( 'data-location' ) !== city.value;
			} );
			var picked = place.options[ place.selectedIndex ];
			if ( picked && picked.parentNode.disabled ) {
				place.value = '';
			}
			var open = place.querySelectorAll( 'optgroup:not([disabled]) option' );
			if ( 1 === open.length && ! place.value ) {
				place.value = open[0].value;
			}
		};
		city.addEventListener( 'change', only );
		only();
	}

	// Errors come back with the page: take the reader to them.
	var bad = document.querySelector( '.msg.bad' );
	if ( bad && bad.getBoundingClientRect().top > window.innerHeight * 0.6 ) {
		bad.scrollIntoView( { block: 'center' } );
	}
} )();
</script>
</body>
</html>
