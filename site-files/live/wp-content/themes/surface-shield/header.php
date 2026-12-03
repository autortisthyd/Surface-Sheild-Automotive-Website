<?php
/**
 * Document head and the top bar.
 *
 * @package surface-shield
 */

$ss_front = is_front_page();
$ss_uri   = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#e7eae5">
	<link rel="preload" as="font" type="font/woff2" crossorigin href="<?php echo esc_url( $ss_uri . '/assets/fonts/archivo-latin.woff2' ); ?>">
	<?php if ( $ss_front ) : ?>
		<script>
			(function (r) {
				// Phones and data-saver visitors get the plain page: the 3D scene is about 2.4 MB of
				// script and model, which blocked Google's phone speed test for 30+ seconds.
				if (matchMedia('(max-width: 860px)').matches || (navigator.connection && navigator.connection.saveData)) {
					window.SS_SKIP3D = 1;
					r.className += ' ss-no3d';
					return;
				}
				r.className += ' ss-3d ss-loading';
				var pl = document.createElement('link');
				pl.rel = 'preload'; pl.as = 'fetch'; pl.crossOrigin = ''; pl.href = <?php echo wp_json_encode( $ss_uri . '/assets/models/ferrari.glb' ); ?>;
				document.head.appendChild(pl);
				// If the stage never reports in (script blocked, network dead), give the page back.
				setTimeout(function () {
					if (!/\bss-ready\b/.test(r.className)) r.className = r.className.replace(/\bss-(3d|loading)\b/g, '') + ' ss-no3d';
				}, 30000);
			})(document.documentElement);
		</script>
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ss-skip" href="#ss-main"><?php esc_html_e( 'Skip to content', 'surface-shield' ); ?></a>

<header class="ss-top<?php echo $ss_front ? ' ss-top--stage' : ''; ?>">
	<a class="ss-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( surface_shield_brand() ); ?></a>
	<nav class="ss-nav" aria-label="<?php esc_attr_e( 'Main', 'surface-shield' ); ?>">
		<?php surface_shield_menu(); ?>
	</nav>
	<?php if ( ! is_page( 'book' ) ) : // No point offering the page you are on. ?>
		<a class="ss-btn ss-top__cta" href="<?php echo esc_url( surface_shield_book_url() ); ?>"><?php echo esc_html( surface_shield_text( 'book_cta' ) ); ?></a>
	<?php endif; ?>
	<button class="ss-menu-btn" type="button" popovertarget="ss-menu" aria-label="<?php esc_attr_e( 'Open menu', 'surface-shield' ); ?>">
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8h18M3 16h18"/></svg>
	</button>
</header>

<div class="ss-menu" id="ss-menu" popover>
	<div class="ss-menu__bar">
		<a class="ss-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( surface_shield_brand() ); ?></a>
		<button class="ss-menu-btn" type="button" popovertarget="ss-menu" popovertargetaction="hide" aria-label="<?php esc_attr_e( 'Close menu', 'surface-shield' ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg>
		</button>
	</div>
	<nav class="ss-menu__nav" aria-label="<?php esc_attr_e( 'Main', 'surface-shield' ); ?>">
		<?php surface_shield_menu(); ?>
	</nav>
	<a class="ss-btn ss-btn--lg" href="<?php echo esc_url( surface_shield_book_url() ); ?>"><?php echo esc_html( surface_shield_text( 'book_cta' ) ); ?></a>
</div>
