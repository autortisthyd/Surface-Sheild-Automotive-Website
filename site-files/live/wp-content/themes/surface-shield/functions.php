<?php
/**
 * Surface Shield theme bootstrap.
 *
 * @package surface-shield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SURFACE_SHIELD_VERSION', '3.12.0' );

// Everything editable in wp-admin: the product screens, the Customizer and
// the one-time seeding of the catalogue.
require_once get_template_directory() . '/admin.php';

/* ------------------------------------------------------------- catalogue */

/**
 * The two ranges, as post types: Car PPF films and Surface coatings. Both are
 * edited in wp-admin like any other content — added, removed, reordered and
 * rewritten — and products.json is only the catalogue they are seeded from.
 *
 * @return array
 */
function surface_shield_types() {
	return array(
		'ss_film'    => array(
			'key'    => 'products',
			'plural' => __( 'Car PPF', 'surface-shield' ),
			'single' => __( 'Film', 'surface-shield' ),
			'icon'   => 'dashicons-shield',
		),
		'ss_coating' => array(
			'key'    => 'coatings',
			'plural' => __( 'Surface coatings', 'surface-shield' ),
			'single' => __( 'Coating', 'surface-shield' ),
			'icon'   => 'dashicons-art',
		),
	);
}

/**
 * Every editable field on a product, in the order it appears on the edit
 * screen: key => array( type, label, help, default ).
 *
 * Types: text, textarea, lines (one item per line), number, range (0-100),
 * colour. The whole edit screen, the sanitising and the seeding are generated
 * from this, so a new field is one line here.
 *
 * @param string $type Post type.
 * @return array
 */
function surface_shield_fields( $type ) {
	$film = 'ss_film' === $type;

	$fields = array(
		'code'     => array( 'text', __( 'Reference', 'surface-shield' ), __( 'The small code above the name, e.g. SS-01.', 'surface-shield' ), '' ),
		'series'   => array(
			'text',
			$film ? __( 'Variant type', 'surface-shield' ) : __( 'Surface', 'surface-shield' ),
			$film ? __( 'e.g. Matte PPF. Shown under the name, on the stage and in the booking form.', 'surface-shield' ) : __( 'The surface it is made for, e.g. Glass. The card reads "Glass protection".', 'surface-shield' ),
			'',
		),
		'blurb'    => array( 'textarea', __( 'Description', 'surface-shield' ), __( 'The paragraph under the name.', 'surface-shield' ), '' ),
		'benefits' => array( 'lines', __( 'Key benefits', 'surface-shield' ), __( 'One per line.', 'surface-shield' ), '' ),
		'warranty' => array( 'number', __( 'Warranty (years)', 'surface-shield' ), __( 'Shown large on the card and in the compare strip. 0 hides it.', 'surface-shield' ), '0' ),
		'compare'  => array( 'text', __( 'Compare line', 'surface-shield' ), __( 'The one-line summary in the compare strip at the foot of the page.', 'surface-shield' ), '' ),
		'accent'   => array( 'colour', __( 'Accent colour', 'surface-shield' ), __( 'Tints the film sheet on the stage, the benefit bullets and the compare marker.', 'surface-shield' ), '#9fb3c8' ),
	);

	if ( $film ) {
		$fields['ideal']      = array( 'textarea', __( 'Ideal for', 'surface-shield' ), __( 'Who the film suits. Shown on the card.', 'surface-shield' ), '' );
		$fields['appearance'] = array( 'text', __( 'Finish, in words', 'surface-shield' ), __( 'e.g. Stealth / Matte. Shown on the card.', 'surface-shield' ), '' );
		$fields['specs']      = array( 'lines', __( 'Stage figures', 'surface-shield' ), __( 'One per line: label | value | unit. e.g. Warranty | 5 | yr', 'surface-shield' ), '' );
	} else {
		$fields['suitable'] = array( 'lines', __( 'Suitable for', 'surface-shield' ), __( 'One surface per line.', 'surface-shield' ), '' );
	}

	$fields['gloss'] = array( 'range', __( 'Gloss', 'surface-shield' ), __( 'How the surface looks in 3D: 0 is dead matte, 100 a mirror.', 'surface-shield' ), '60' );
	$fields['flake'] = array( 'range', __( 'Metallic flake', 'surface-shield' ), __( '0 is flat colour, 100 full metallic.', 'surface-shield' ), '50' );
	$fields['paint'] = array( 'colour', __( 'Colour override', 'surface-shield' ), __( 'Leave empty to use the car colour set under Appearance → Customize → 3D stage.', 'surface-shield' ), '' );

	if ( ! $film ) {
		$fields['opacity'] = array( 'range', __( 'Opacity', 'surface-shield' ), __( 'Only for see-through surfaces such as glass. 100 is solid.', 'surface-shield' ), '100' );
	}

	// ponytail: the default figures are placeholders, not supplier data; the
	// sheet is marked "sample figures" until this field is saved.
	$fields['datasheet'] = array(
		'lines',
		__( 'Technical data sheet figures', 'surface-shield' ),
		__( 'One per line: label | value. Printed on the product\'s technical data sheet. The figures the theme ships with are placeholders — replace them with the supplier\'s. Uploading a PDF under Appearance → Customize → Technical data sheets replaces the whole sheet.', 'surface-shield' ),
		$film
			? "Construction | TPU film, clear-coat topcoat, acrylic adhesive\nTotal thickness | 190 µm (7.5 mil) ±10%\nTensile strength | ≥ 25 MPa\nElongation at break | ≥ 300%\nPeel adhesion (24 h) | ≥ 10 N/25 mm\nSelf-healing | Light swirls recover with heat (sun or warm water)\nUV stability | No yellowing after 3000 h accelerated weathering\nService temperature | −40 °C to +90 °C"
			: "Chemistry | SiO₂-based nano-ceramic, solvent carrier\nCured thickness | 1–2 µm per layer\nHardness | 9H (pencil, on glass test panel)\nWater contact angle | ≥ 105°\nTouch-dry / full cure | 1 hour / 7 days\nChemical resistance | pH 2–12\nCoverage | 20–30 m² per 50 ml, depending on the surface\nService temperature | −30 °C to +120 °C",
	);

	return apply_filters( 'surface_shield_fields', $fields, $type );
}

/**
 * The car's paint colour, from Appearance → Customize → 3D stage.
 *
 * @return string
 */
function surface_shield_car_colour() {
	$colour = get_theme_mod( 'ss_car_colour', '#b00d18' );
	return $colour ? $colour : '#b00d18';
}

/**
 * The 3D material for a product, from the two sliders on its edit screen.
 * One mapping, so nobody editing this site has to think in roughness and
 * clearcoat to make a film look matte.
 *
 * @param int|string $gloss   0-100, matte to mirror.
 * @param int|string $flake   0-100, flat colour to full metallic.
 * @param string     $colour  Hex colour.
 * @param int|string $opacity 0-100, see-through to solid.
 * @return array
 */
function surface_shield_finish( $gloss, $flake, $colour, $opacity = 100 ) {
	$g = min( 1, max( 0, (float) $gloss / 100 ) );
	$f = min( 1, max( 0, (float) $flake / 100 ) );

	return array(
		'color'              => $colour,
		// Flake alone decides how metallic the surface reads: flat colour is
		// near-zero metal, full flake is near mirror-metal.
		'metalness'          => round( 0.03 + 0.95 * $f, 3 ),
		// Gloss alone decides how smooth the base coat is: dead flat at 0,
		// glass-smooth at 100. Gloss and flake both high is what makes a finish
		// read as chrome rather than brushed metal or wet paint.
		'roughness'          => round( 0.92 - 0.90 * $g, 3 ),
		// The lacquer layer sits on top of the base coat: strongest on a glossy
		// non-metal paint, muted on a metallic finish where the base coat is
		// already doing the reflecting — stacking a full clearcoat on chrome
		// just glazes it.
		'clearcoat'          => round( ( 0.03 + 0.97 * $g ) * ( 1 - 0.5 * $f ), 3 ),
		'clearcoatRoughness' => round( 0.85 * pow( 1 - $g, 2 ), 3 ),
		'opacity'            => round( min( 1, max( 0, (float) $opacity / 100 ) ), 3 ),
	);
}

/**
 * The same mapping backwards: the sliders that reproduce a finish from
 * products.json. Used once, when the catalogue is seeded.
 *
 * @param array $finish Finish from products.json.
 * @return array gloss and flake, 0-100.
 */
function surface_shield_sliders( $finish ) {
	$finish = is_array( $finish ) ? $finish : array();
	$rough  = isset( $finish['roughness'] ) ? (float) $finish['roughness'] : 0.3;
	$metal  = isset( $finish['metalness'] ) ? (float) $finish['metalness'] : 0.6;

	return array(
		'gloss' => (string) (int) round( min( 100, max( 0, ( 0.92 - $rough ) / 0.90 * 100 ) ) ),
		'flake' => (string) (int) round( min( 100, max( 0, ( $metal - 0.03 ) / 0.95 * 100 ) ) ),
	);
}

/**
 * A textarea holding one item per line, as a list.
 *
 * @param string $text Raw field value.
 * @return array
 */
function surface_shield_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * The stage figures field: "label | value | unit" per line.
 *
 * @param string $text Raw field value.
 * @return array
 */
function surface_shield_specs( $text ) {
	$out = array();
	foreach ( surface_shield_lines( $text ) as $line ) {
		$cell  = array_map( 'trim', explode( '|', $line ) );
		$out[] = array(
			'label' => isset( $cell[0] ) ? $cell[0] : '',
			'value' => isset( $cell[1] ) ? $cell[1] : '',
			'unit'  => isset( $cell[2] ) ? $cell[2] : '',
		);
	}
	return $out;
}

/**
 * One product post, in the shape the templates and the 3D stage read.
 *
 * @param WP_Post $post Product post.
 * @return array
 */
function surface_shield_product( $post ) {
	$film = 'ss_film' === $post->post_type;
	$meta = array();
	foreach ( surface_shield_fields( $post->post_type ) as $key => $field ) {
		$value        = get_post_meta( $post->ID, '_ss_' . $key, true );
		$meta[ $key ] = ( '' === $value || null === $value ) ? $field[3] : $value;
	}

	$label = $post->post_title;
	$p     = array(
		'id'       => $post->post_name ? $post->post_name : sanitize_title( $label ),
		'label'    => $label,
		// The wordmark on the stage placards and the cards is the name in caps.
		'name'     => function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $label, 'UTF-8' ) : strtoupper( $label ),
		'code'     => $meta['code'],
		'series'   => $meta['series'],
		'blurb'    => $meta['blurb'],
		'benefits' => surface_shield_lines( $meta['benefits'] ),
		'warranty' => (int) $meta['warranty'],
		'compare'  => $meta['compare'],
		'accent'   => $meta['accent'] ? $meta['accent'] : '#9fb3c8',
		// The featured image, shown on the card; empty means the sample image.
		'image'    => (string) get_the_post_thumbnail_url( $post, 'large' ),
		// Set means this product keeps its own colour, whatever the car wears.
		'paintFixed' => (bool) $meta['paint'],
		'finish'   => surface_shield_finish(
			$meta['gloss'],
			$meta['flake'],
			$meta['paint'] ? $meta['paint'] : surface_shield_car_colour(),
			isset( $meta['opacity'] ) ? $meta['opacity'] : 100
		),
	);

	if ( $film ) {
		$p['ideal']      = $meta['ideal'];
		$p['appearance'] = $meta['appearance'];
		$p['specs']      = surface_shield_specs( $meta['specs'] );
	} else {
		$p['suitable'] = surface_shield_lines( $meta['suitable'] );
	}
	$p['datasheet'] = $meta['datasheet'];

	return $p;
}

/**
 * A product's data sheet figures as rows, and whether they are still the
 * placeholders the theme ships with.
 *
 * @param array  $p    Product.
 * @param string $kind 'ppf' or 'coating'.
 * @return array array( rows, is_sample ).
 */
function surface_shield_datasheet( $p, $kind ) {
	$fields  = surface_shield_fields( 'ppf' === $kind ? 'ss_film' : 'ss_coating' );
	$default = $fields['datasheet'][3];
	$text    = isset( $p['datasheet'] ) && '' !== trim( $p['datasheet'] ) ? $p['datasheet'] : $default;
	$rows    = array();
	foreach ( surface_shield_lines( $text ) as $line ) {
		$cell   = array_map( 'trim', explode( '|', $line, 2 ) );
		$rows[] = array( $cell[0], isset( $cell[1] ) ? $cell[1] : '' );
	}
	return array( $rows, surface_shield_lines( $text ) === surface_shield_lines( $default ) );
}

/**
 * Published products of one type, in the order set under Page Attributes.
 *
 * @param string $type Post type.
 * @return array
 */
function surface_shield_posts( $type ) {
	if ( ! function_exists( 'get_posts' ) || ! post_type_exists( $type ) ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
		)
	);
}

/**
 * The catalogue that ships with the theme: what the post types are seeded
 * from, and the fallback until they are.
 *
 * @return array
 */
function surface_shield_seed_data() {
	static $seed = null;

	if ( null === $seed ) {
		$file = get_template_directory() . '/products.json';
		$raw  = is_readable( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = json_decode( $raw, true );
		$seed = is_array( $data ) ? $data : array();
	}

	return $seed;
}

/**
 * Product catalogue: both ranges, from wp-admin.
 *
 * @return array
 */
function surface_shield_data() {
	static $cache = null;

	if ( null === $cache ) {
		$cache = surface_shield_seed_data();
		foreach ( surface_shield_types() as $type => $range ) {
			$posts = surface_shield_posts( $type );
			if ( $posts ) {
				$cache[ $range['key'] ] = array_map( 'surface_shield_product', $posts );
			}
		}
	}

	return apply_filters( 'surface_shield_data', $cache );
}

/**
 * One catalogue list, normalised so templates can trust the keys.
 *
 * @param string $key 'products' (the car films) or 'coatings' (the surfaces).
 * @return array
 */
function surface_shield_list( $key ) {
	$data = surface_shield_data();
	$list = isset( $data[ $key ] ) && is_array( $data[ $key ] ) ? $data[ $key ] : array();

	return array_values(
		array_filter(
			$list,
			static function ( $p ) {
				return is_array( $p ) && ! empty( $p['name'] ) && ! empty( $p['id'] );
			}
		)
	);
}

/**
 * The car PPF films. These are the films on the front-page stage, in the
 * order they are arranged under Car PPF.
 *
 * @return array
 */
function surface_shield_products() {
	return surface_shield_list( 'products' );
}

/**
 * The surface protection coatings: paint, glass, fabric, metal and whatever
 * else is added. Not limited to cars, so they never appear on the car stage.
 *
 * @return array
 */
function surface_shield_coatings() {
	return surface_shield_list( 'coatings' );
}

/**
 * Register the two product types. Not public on their own: a product is a row
 * in the catalogue, shown on its range's page, not a page of its own.
 */
function surface_shield_post_types() {
	foreach ( surface_shield_types() as $type => $range ) {
		register_post_type(
			$type,
			array(
				'labels'          => array(
					'name'               => $range['plural'],
					'singular_name'      => $range['single'],
					/* translators: %s: Film or Coating */
					'add_new_item'       => sprintf( __( 'Add %s', 'surface-shield' ), $range['single'] ),
					/* translators: %s: Film or Coating */
					'edit_item'          => sprintf( __( 'Edit %s', 'surface-shield' ), $range['single'] ),
					/* translators: %s: Car PPF or Surface coatings */
					'all_items'          => $range['plural'],
					'search_items'       => __( 'Search products', 'surface-shield' ),
					'not_found'          => __( 'No products yet.', 'surface-shield' ),
					'menu_name'          => $range['plural'],
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => $range['icon'],
				'supports'        => array( 'title', 'page-attributes', 'thumbnail' ), // thumbnail: the card image
				'has_archive'     => false,
				'rewrite'         => false,
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);
	}
}
add_action( 'init', 'surface_shield_post_types' );

/**
 * Register installations: one record per completed fitting, entered by the
 * studio on the warranty desk once a job is done. This is the source of truth
 * a customer's warranty check is looked up against — not public, not a catalogue item.
 * The title is the customer's name.
 */
function surface_shield_install_post_type() {
	register_post_type(
		'ss_install',
		array(
			'labels'          => array(
				'name'          => __( 'Installations', 'surface-shield' ),
				'singular_name' => __( 'Installation', 'surface-shield' ),
				'add_new_item'  => __( 'Add Installation', 'surface-shield' ),
				'edit_item'     => __( 'Edit Installation', 'surface-shield' ),
				'all_items'     => __( 'Installations', 'surface-shield' ),
				'search_items'  => __( 'Search installations', 'surface-shield' ),
				'not_found'     => __( 'No installations yet.', 'surface-shield' ),
				'menu_name'     => __( 'Installations', 'surface-shield' ),
			),
			'public'          => false,
			// Entered on the warranty desk (/warranty-desk/), not in wp-admin.
			'show_ui'         => false,
			'supports'        => array( 'title' ),
			'has_archive'     => false,
			'rewrite'         => false,
			'capability_type' => 'page',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'surface_shield_install_post_type' );

/**
 * Locations and their companies, set up on the warranty desk by its main
 * login: a location is a top-level term, each of its companies a child. Every
 * installation is filed under one company, and a staff login sees only the
 * installations of its own location or company.
 */
function surface_shield_place_taxonomy() {
	register_taxonomy(
		'ss_place',
		'ss_install',
		array(
			'labels'       => array(
				'name'              => __( 'Locations & companies', 'surface-shield' ),
				'singular_name'     => __( 'Location or company', 'surface-shield' ),
				'add_new_item'      => __( 'Add location or company', 'surface-shield' ),
				'edit_item'         => __( 'Edit location or company', 'surface-shield' ),
				'update_item'       => __( 'Update', 'surface-shield' ),
				'parent_item'       => __( 'Location', 'surface-shield' ),
				'parent_item_colon' => __( 'Location:', 'surface-shield' ),
				'search_items'      => __( 'Search locations & companies', 'surface-shield' ),
				'not_found'         => __( 'No locations or companies yet.', 'surface-shield' ),
				'back_to_items'     => __( '&larr; Back to locations & companies', 'surface-shield' ),
			),
			'public'       => false,
			'show_ui'      => false, // Managed on the warranty desk, not in wp-admin.
			'hierarchical' => true,
			'rewrite'      => false,
		)
	);
}
add_action( 'init', 'surface_shield_place_taxonomy' );

/**
 * "Company — Location", or just the location for a top-level term.
 *
 * @param WP_Term|mixed $term Location or company.
 * @return string
 */
function surface_shield_place_label( $term ) {
	if ( ! $term instanceof WP_Term ) {
		return '';
	}
	$parent = $term->parent ? get_term( $term->parent, 'ss_place' ) : null;
	return $parent instanceof WP_Term ? $term->name . ' — ' . $parent->name : $term->name;
}

/* ------------------------------------------------------------------ copy */

/**
 * Every line of writing the templates hold, as editable settings:
 * key => array( section, type, label, default ). Sections are the Customizer
 * panels under Appearance → Customize.
 *
 * Adding a line of copy to the site is one entry here plus one
 * surface_shield_text() call in the template.
 *
 * @return array
 */
function surface_shield_copy() {
	static $copy = null;

	if ( null !== $copy ) {
		return $copy;
	}

	$copy = array(
		// Front page.
		'hero_title'      => array( 'front', 'text', __( 'Headline', 'surface-shield' ), __( 'Cut to every panel.', 'surface-shield' ) ),
		'hero_text'       => array( 'front', 'textarea', __( 'Under the headline', 'surface-shield' ), __( 'Paint protection film cut to the shape of each panel on your car, then fitted one panel at a time.', 'surface-shield' ) ),
		'hero_link'       => array( 'front', 'text', __( 'Second link', 'surface-shield' ), __( 'See the films', 'surface-shield' ) ),
		'loader_note'     => array( 'front', 'text', __( 'Loading screen line', 'surface-shield' ), __( 'Cutting the film', 'surface-shield' ) ),
		'hint'            => array( 'front', 'text', __( 'Scroll hint', 'surface-shield' ), __( 'Scroll to fit the film', 'surface-shield' ) ),
		'sheet_title'     => array( 'front', 'text', __( 'Coverage sheet heading', 'surface-shield' ), __( 'Coverage sheet', 'surface-shield' ) ),
		'sheet_bonded'    => array( 'front', 'text', __( 'Coverage sheet counter', 'surface-shield' ), __( 'Bonded', 'surface-shield' ) ),

		// Car PPF page.
		'ppf_kicker'      => array( 'ppf', 'text', __( 'Kicker above the title', 'surface-shield' ), __( 'Paint protection film', 'surface-shield' ) ),
		'ppf_cross'       => array( 'ppf', 'text', __( 'Cross-link line', 'surface-shield' ), __( 'Protecting glass, fabric or metal as well?', 'surface-shield' ) ),
		'ppf_cross_link'  => array( 'ppf', 'text', __( 'Cross-link label', 'surface-shield' ), __( 'Nano-coatings', 'surface-shield' ) ),
		'ppf_what_title'  => array( 'ppf', 'text', __( '"What PPF is" heading', 'surface-shield' ), __( 'What paint protection film is', 'surface-shield' ) ),
		'ppf_what_body'   => array( 'ppf', 'textarea', __( '"What PPF is" text', 'surface-shield' ), __( "PPF is a film applied over painted surfaces to help protect the original paint from stone chips, road debris, minor scratches, environmental contaminants, UV exposure and everyday wear.\n\nA film and a coating are not the same thing. PPF is a physical layer over the paint. A surface protection coating is made for a particular surface and gives it properties such as hydrophobic performance, gloss, water repellency, stain resistance, contaminant resistance or easier cleaning, depending on the product. Where the two are compatible they can be used together.", 'surface-shield' ) ),
		'ppf_what_link'   => array( 'ppf', 'text', __( 'Link to the coatings', 'surface-shield' ), __( 'See the coatings', 'surface-shield' ) ),
		'ppf_cover_title' => array( 'ppf', 'text', __( 'Coverage heading', 'surface-shield' ), __( 'How much of the car you cover', 'surface-shield' ) ),
		'ppf_cover_rows'  => array( 'ppf', 'textarea', __( 'Coverage options', 'surface-shield' ), __( "Full car | Every painted panel on the outside of the car.\nFront protection | Front bumper, bonnet, front fenders, mirrors, headlights and A-pillars — the panels the road hits first.\nHigh-impact protection | Door edges, door cups, mirrors, rocker panels and the rear luggage loading area.\nCustom coverage | Pick the panels you want covered, to suit the car and the budget.", 'surface-shield' ) ),
		'ppf_steps_title' => array( 'ppf', 'text', __( 'Fitting steps heading', 'surface-shield' ), __( 'How a fitting runs', 'surface-shield' ) ),
		'ppf_steps_rows'  => array( 'ppf', 'textarea', __( 'Fitting steps', 'surface-shield' ), __( "Vehicle inspection | We go over the paint and record the scratches and chips already there.\nCleaning and decontamination | The car is washed and decontaminated so nothing is sealed under the film.\nPaint preparation | Each panel is prepared for the film to adhere properly.\nDigital pattern selection | The pattern for your exact model is selected in the cutting software.\nPrecision cutting | The film is cut panel by panel to that pattern.\nInstallation | Each piece is laid onto the panel it was cut for.\nEdge finishing | Edges, corners and complex curves are worked in by hand.\nQuality inspection | A final check for alignment, bubbles, contamination, edges and finish.\nDelivery | Final clean, walk-round and warranty documentation.", 'surface-shield' ) ),
		'ppf_care_link'   => array( 'ppf', 'text', __( 'Aftercare link', 'surface-shield' ), __( 'Looking after the film afterwards', 'surface-shield' ) ),
		'ppf_compare'     => array( 'ppf', 'text', __( 'Compare strip heading', 'surface-shield' ), __( 'Which Surface Shield Automotive PPF is right for your vehicle?', 'surface-shield' ) ),
		'ppf_book_title'  => array( 'ppf', 'text', __( 'Booking heading', 'surface-shield' ), __( 'Get a quote.', 'surface-shield' ) ),
		'ppf_book_text'   => array( 'ppf', 'textarea', __( 'Booking text', 'surface-shield' ), __( 'Tell us what you drive and which film you have in mind. We reply to arrange an inspection and a fitting date.', 'surface-shield' ) ),

		// Surface protection page.
		'coat_kicker'     => array( 'coat', 'text', __( 'Kicker above the title', 'surface-shield' ), __( 'Nano-coatings', 'surface-shield' ) ),
		'coat_cross'      => array( 'coat', 'text', __( 'Cross-link line', 'surface-shield' ), __( 'Protecting the paintwork of a car?', 'surface-shield' ) ),
		'coat_cross_link' => array( 'coat', 'text', __( 'Cross-link label', 'surface-shield' ), __( 'Paint protection film', 'surface-shield' ) ),
		'coat_combine'    => array( 'coat', 'text', __( '"Combine" heading', 'surface-shield' ), __( 'Take one, or combine them', 'surface-shield' ) ),
		'coat_combine_b'  => array( 'coat', 'textarea', __( '"Combine" text', 'surface-shield' ), __( "You do not have to take all four. Each coating protects its own surface, so you can have just the one you need, or combine several — paint and glass, or every surface of an interior — and we quote for what you pick.\n\nThese coatings are not limited to the outside of a car. Depending on the product they suit vehicle interiors and other compatible objects and surfaces, so bring us the surface and we will tell you which one fits.", 'surface-shield' ) ),
		'coat_compare'    => array( 'coat', 'text', __( 'Compare strip heading', 'surface-shield' ), __( 'Choose your surface', 'surface-shield' ) ),
		'coat_book_title' => array( 'coat', 'text', __( 'Booking heading', 'surface-shield' ), __( 'Find the right protection.', 'surface-shield' ) ),
		'coat_book_text'  => array( 'coat', 'textarea', __( 'Booking text', 'surface-shield' ), __( 'Tell us what you want protected and we will confirm which coating suits the surface, what it covers and what it costs.', 'surface-shield' ) ),

		// Buttons, labels and the forms.
		'book_cta'        => array( 'ui', 'text', __( 'Book button', 'surface-shield' ), __( 'Book a fitting', 'surface-shield' ) ),
		'quote_cta'       => array( 'ui', 'text', __( 'Film card button', 'surface-shield' ), __( 'Get a quote', 'surface-shield' ) ),
		'coat_cta'        => array( 'ui', 'text', __( 'Coating card button', 'surface-shield' ), __( 'Protect your surface', 'surface-shield' ) ),
		'benefits_title'  => array( 'ui', 'text', __( 'Card: benefits heading', 'surface-shield' ), __( 'Key benefits', 'surface-shield' ) ),
		'ideal_title'     => array( 'ui', 'text', __( 'Card: "ideal for" heading', 'surface-shield' ), __( 'Ideal for', 'surface-shield' ) ),
		'suitable_title'  => array( 'ui', 'text', __( 'Card: "suitable for" heading', 'surface-shield' ), __( 'Suitable for', 'surface-shield' ) ),
		'finish_label'    => array( 'ui', 'text', __( 'Card: finish label', 'surface-shield' ), __( 'Finish', 'surface-shield' ) ),
		'tds_label'       => array( 'ui', 'text', __( 'Card: data sheet link', 'surface-shield' ), __( 'Technical data sheet', 'surface-shield' ) ),
		'book_title'      => array( 'ui', 'text', __( 'Booking heading (front page)', 'surface-shield' ), __( 'Enter your car.', 'surface-shield' ) ),
		'book_text'       => array( 'ui', 'textarea', __( 'Booking text (front page)', 'surface-shield' ), __( 'Tell us what you drive and which film you have in mind. We reply to arrange an inspection and a fitting date.', 'surface-shield' ) ),
		'form_name'       => array( 'ui', 'text', __( 'Form: name', 'surface-shield' ), __( 'Name', 'surface-shield' ) ),
		'form_email'      => array( 'ui', 'text', __( 'Form: email', 'surface-shield' ), __( 'Email', 'surface-shield' ) ),
		'form_phone'      => array( 'ui', 'text', __( 'Form: phone', 'surface-shield' ), __( 'Phone', 'surface-shield' ) ),
		'form_car'        => array( 'ui', 'text', __( 'Form: car', 'surface-shield' ), __( 'Car', 'surface-shield' ) ),
		'form_car_hint'   => array( 'ui', 'text', __( 'Form: car placeholder', 'surface-shield' ), __( 'Make, model and year', 'surface-shield' ) ),
		'form_product'    => array( 'ui', 'text', __( 'Form: product', 'surface-shield' ), __( 'Product', 'surface-shield' ) ),
		'form_unsure'     => array( 'ui', 'text', __( 'Form: first product option', 'surface-shield' ), __( 'Not sure — recommend one', 'surface-shield' ) ),
		'form_complete'   => array( 'ui', 'text', __( 'Form: all-coatings option', 'surface-shield' ), __( 'Complete surface protection', 'surface-shield' ) ),
		'form_notes'      => array( 'ui', 'text', __( 'Form: notes', 'surface-shield' ), __( 'Anything we should know', 'surface-shield' ) ),
		'form_message'    => array( 'ui', 'text', __( 'Form: message', 'surface-shield' ), __( 'Message', 'surface-shield' ) ),
		'form_optional'   => array( 'ui', 'text', __( 'Form: "optional"', 'surface-shield' ), __( 'optional', 'surface-shield' ) ),
		'form_send_book'  => array( 'ui', 'text', __( 'Form: booking button', 'surface-shield' ), __( 'Request a fitting', 'surface-shield' ) ),
		'form_send_msg'   => array( 'ui', 'text', __( 'Form: message button', 'surface-shield' ), __( 'Send message', 'surface-shield' ) ),
		'form_reference'  => array( 'ui', 'text', __( 'Form: reference number', 'surface-shield' ), __( 'Reference number', 'surface-shield' ) ),
		'form_contact'    => array( 'ui', 'text', __( 'Form: email or phone', 'surface-shield' ), __( 'Email or phone', 'surface-shield' ) ),
		'form_check'      => array( 'ui', 'text', __( 'Form: warranty check button', 'surface-shield' ), __( 'Check warranty', 'surface-shield' ) ),
		'form_privacy'    => array( 'ui', 'text', __( 'Form: privacy line', 'surface-shield' ), __( 'We use these details only to reply to you.', 'surface-shield' ) ),
		'form_privacy_link' => array( 'ui', 'text', __( 'Form: privacy link', 'surface-shield' ), __( 'Privacy Policy', 'surface-shield' ) ),
		'contact_ready'   => array( 'ui', 'text', __( 'Contact page: booking line', 'surface-shield' ), __( 'Ready to book?', 'surface-shield' ) ),

		'nf_title'        => array( 'ui', 'text', __( 'Not found: heading', 'surface-shield' ), __( 'Page not found.', 'surface-shield' ) ),
		'nf_text'         => array( 'ui', 'text', __( 'Not found: line', 'surface-shield' ), __( 'This page has moved or never existed.', 'surface-shield' ) ),
		'nf_link'         => array( 'ui', 'text', __( 'Not found: link back', 'surface-shield' ), __( 'Back to the films', 'surface-shield' ) ),
		'det_email'       => array( 'ui', 'text', __( 'Details: email label', 'surface-shield' ), __( 'Email', 'surface-shield' ) ),
		'det_phone'       => array( 'ui', 'text', __( 'Details: phone label', 'surface-shield' ), __( 'Phone', 'surface-shield' ) ),
		'det_studio'      => array( 'ui', 'text', __( 'Details: address label', 'surface-shield' ), __( 'Office', 'surface-shield' ) ),
		'det_hours'       => array( 'ui', 'text', __( 'Details: hours label', 'surface-shield' ), __( 'Hours', 'surface-shield' ) ),
		'det_cities'      => array( 'ui', 'text', __( 'Details: cities label', 'surface-shield' ), __( 'Cities we serve', 'surface-shield' ) ),
		'det_social'      => array( 'ui', 'text', __( 'Details: social links label', 'surface-shield' ), __( 'Follow us', 'surface-shield' ) ),

		// Footer.
		'foot_line'       => array( 'foot', 'textarea', __( 'Closing line', 'surface-shield' ), __( 'Paint protection film, cut to every panel. Coatings for every other surface.', 'surface-shield' ) ),
		'foot_films'      => array( 'foot', 'text', __( 'Name of the film range', 'surface-shield' ), __( 'Paint Protection Film', 'surface-shield' ) ),
		'foot_coatings'   => array( 'foot', 'text', __( 'Name of the coating range', 'surface-shield' ), __( 'Nano-Coatings', 'surface-shield' ) ),
		'foot_studio'     => array( 'foot', 'text', __( 'Office column heading', 'surface-shield' ), __( 'Office', 'surface-shield' ) ),
		'foot_visit'      => array( 'foot', 'text', __( 'Contact column heading', 'surface-shield' ), __( 'Visit', 'surface-shield' ) ),

		// Warranty certificates and data sheets. Long fields: "# Heading" starts a
		// section, "- " starts a point, any other line is the section's intro.
		'cert_trust_film' => array( 'cert', 'textarea', __( 'Film certificate: thank-you line', 'surface-shield' ), __( 'We appreciate your trust in our film, designed to safeguard and enhance the appearance of your vehicle.', 'surface-shield' ) ),
		'cert_trust_coat' => array( 'cert', 'textarea', __( 'Coating certificate: thank-you line', 'surface-shield' ), __( 'We appreciate your trust in our coating, designed to protect the surface it is applied to and keep it easier to clean.', 'surface-shield' ) ),
		'cert_note'       => array( 'cert', 'textarea', __( 'Certificate: boxed note', 'surface-shield' ), __( 'Follow the care and maintenance guidelines in this certificate to get the most out of your protection for its full term.', 'surface-shield' ) ),
		'cert_care_film' => array( 'cert', 'textarea', __( 'Film certificate: after-care page', 'surface-shield' ), __( "# Washing\n- Wait at least 7 days after installation before the first wash.\n- Wash every two weeks so contamination does not build up, with a neutral pH, mild car shampoo only.\n- Never wash with petrol, diesel or kerosene, coarse brushes, or old and dirty cloths — they streak and abrade the film.\n- Avoid washing in direct sunlight to limit streaks and water spots.\n- Wash from the top down, leaving the dirtiest sections for last; use a separate mitt and towel for the wheels.\n- Keep pressure washers away from the edges of the film — they can lift or damage it.\n\n# Washing at home\n- Do: use the two-bucket method — one to wash, one to rinse.\n- Do: use a mild, pH-controlled shampoo without wax, a microfibre wash mitt, and a microfibre towel (over 400 GSM) to dry.\n- Don’t: wash in sunlight, use old or dirty cloths, or wax or polish the film.\n\n# Drying and spot removal\n- Always dry completely; never let the car air-dry. Mineral water spots come off with a 50/50 vinegar solution or a water-spot remover.\n- Use quality microfibre towels and let them absorb the water rather than wiping hard.\n- Do not wax the film or coating: it is unnecessary and the wax will not bond.\n- Never polish the film with aggressive products or use force on spots. Remove bird droppings, tar and sap as soon as possible.\n\n# Periodic inspection and maintenance\nAn inspection at the studio every six months from the date of installation keeps the warranty in force.\n- The studio recommends the maintenance the film needs for its condition — cleaning, claying, finishing or a ceramic top coat — on a chargeable basis.\n- A ceramic top coat on the film is recommended once a year to hold its gloss and protect light colours from fading.\n- Missing the periodic inspection or the recommended maintenance voids the warranty.", 'surface-shield' ) ),
		'cert_care_coat' => array( 'cert', 'textarea', __( 'Coating certificate: after-care page', 'surface-shield' ), __( "# Curing\nA nano-coating keeps hardening for days after it is applied. Treat it gently while it cures.\n- Keep the coated surface dry for 24 hours after application.\n- Do not wash it for the first 7 days, and avoid parking under trees or near sprinklers in that week.\n- Do not apply wax, sealants or quick detailers on top: the coating does that job, and they will not bond.\n\n# Washing\n- Wash every two weeks with a neutral pH, mild shampoo, using the two-bucket method and a microfibre mitt.\n- Never use brush car washes, coarse cloths, or petrol, diesel or kerosene — they scour the coating.\n- Avoid washing in direct sunlight, and dry completely with a clean microfibre towel.\n- Remove bird droppings, tar and sap as soon as possible.\n\n# Glass, fabric and metal\n- Glass: do not run the wipers on dry glass; clean with an ammonia-free glass cleaner.\n- Fabric: blot spills straight away instead of rubbing, vacuum regularly, and avoid solvent-based cleaners.\n- Metal: wipe with a soft, damp microfibre cloth; never use abrasive metal polish.\n\n# Periodic inspection and maintenance\nAn inspection at the studio every six months from the date of application keeps the warranty in force.\n- A maintenance service once a year — a decontamination wash and a coating top-up — is recommended to keep the surface beading and glossy, on a chargeable basis.\n- Missing the periodic inspection or the recommended maintenance voids the warranty.", 'surface-shield' ) ),
		'cert_terms_film' => array( 'cert', 'textarea', __( 'Film certificate: terms page', 'surface-shield' ), __( "# Warranty terms and conditions\n- The warranty runs from the date the installation is registered with {brand} and is valid only with this certificate.\n- The initial application, and any re-treatment, repair or other work on the protected surface, must be carried out by {brand} or its authorized channel partner. Work done elsewhere without prior written approval voids the warranty.\n- After damage or a repair to the surface, the car must be brought back for re-treatment of the repaired area, at the owner’s expense, within 30 days.\n- Any claim for a failure of the product must be reported within 30 days of it occurring; later damage is excluded.\n- Cars older than two months need a paint correction before application; newer cars may need one when the studio advises it.\n- The warranty is in the vehicle owner’s name. It transfers to a new owner on written request, after an inspection and an administration fee; a transfer without an annual service reduces the remaining cover to one year from the last service.\n- Vehicles used, now or previously, for commercial purposes are excluded. The vehicle must stay registered in India for the whole term.\n\n# Not covered\n- Workmanship marks such as high spots, low spots and streaks, and anything covered by the vehicle manufacturer’s warranty or caused by a manufacturer’s defect.\n- Swirl marks, marring, scratches, scuffs, scrapes and chips to the paint, hard water spots, and damage that existed before application.\n- Damage from wash brushes, dirty or abrasive cloths, abrasive compounds and polishes, third-party products, stone chips and other impacts.\n- Collisions and accident damage not repaired and re-treated under this warranty, racing, misuse or willful abuse, alterations to the vehicle surfaces, and normal wear and tear.\n- Fire, flood, extreme weather and any other force majeure.\n- Natural ageing from the climate: a slight, gradual change in clarity and brightness and slight lifting at the edges are normal and not defects.\n- Neglecting the care and maintenance set out above, or any other breach of these terms.\n\n# Making a claim\n- Contact the studio within 30 days of the problem appearing, with this certificate.\n- Approved claims are settled by repairing and re-applying the product, or by a payment of no more than the cost of the original application, at the studio’s option.\n- No claim can exceed the price paid for the product concerned. {brand} is not liable for indirect or consequential loss, including loss of use, time or revenue.", 'surface-shield' ) ),
		'cert_terms_coat' => array( 'cert', 'textarea', __( 'Coating certificate: terms page', 'surface-shield' ), __( "# Warranty terms and conditions\n- The warranty runs from the date the installation is registered with {brand} and is valid only with this certificate.\n- The initial application, and any re-treatment, repair or other work on the protected surface, must be carried out by {brand} or its authorized channel partner. Work done elsewhere without prior written approval voids the warranty.\n- After damage or a repair to the surface, the car must be brought back for re-treatment of the repaired area, at the owner’s expense, within 30 days.\n- Any claim for a failure of the product must be reported within 30 days of it occurring; later damage is excluded.\n- Painted surfaces older than two months need a paint correction before a coating is applied; newer ones may need one when the studio advises it.\n- The warranty is in the vehicle owner’s name. It transfers to a new owner on written request, after an inspection and an administration fee; a transfer without an annual service reduces the remaining cover to one year from the last service.\n- Vehicles used, now or previously, for commercial purposes are excluded. The vehicle must stay registered in India for the whole term.\n\n# Not covered\n- Workmanship marks such as high spots, low spots and streaks, and anything covered by the vehicle manufacturer’s warranty or caused by a manufacturer’s defect.\n- Swirl marks, marring, scratches, scuffs, scrapes and chips to the paint, hard water spots, and damage that existed before application.\n- Damage from wash brushes, dirty or abrasive cloths, abrasive compounds and polishes, third-party products, stone chips and other impacts.\n- Collisions and accident damage not repaired and re-treated under this warranty, racing, misuse or willful abuse, alterations to the vehicle surfaces, and normal wear and tear.\n- Fire, flood, extreme weather and any other force majeure.\n- Natural wear: a gradual reduction in gloss and water beading over the coating’s life, and beading masked by contamination that a decontamination wash restores, are normal and not defects.\n- Neglecting the care and maintenance set out above, or any other breach of these terms.\n\n# Making a claim\n- Contact the studio within 30 days of the problem appearing, with this certificate.\n- Approved claims are settled by repairing and re-applying the product, or by a payment of no more than the cost of the original application, at the studio’s option.\n- No claim can exceed the price paid for the product concerned. {brand} is not liable for indirect or consequential loss, including loss of use, time or revenue.", 'surface-shield' ) ),
		'cert_care_ceramic'  => array( 'cert', 'textarea', __( 'Ceramic & glass coating certificate: after-care pages', 'surface-shield' ), __( "# Curing\nThe coating takes 2–3 weeks to cure fully, depending on humidity and temperature. While it cures:\n- Keep water off the coated surface. Once cured the coating protects against water spots, but while it cures it can spot, and those spots can be costly to remove.\n- Do not park under a shedding tree, where bird droppings, sap or pollen can sit on the car and bake in the sun.\n- Do not wash, rub or polish the coated surface.\n- If water spots, bird droppings or tree sap do land on it in the first two weeks, remove them straight away as described under Removing spots. The coating is still soft, so be gentle.\n# Washing\n- Wash every two weeks so contamination does not build up, with a neutral pH, mild car shampoo only.\n- Never wash with petrol, diesel or kerosene, coarse-bristled brushes, or old and dirty cloths — they leave streaks and fine scratches.\n- Avoid washing in direct sunlight, to keep streaks and water spots down.\n- Wash from the top down and leave the dirtiest sections for last, so dirt is not dragged across clean panels.\n- Use a separate shampoo, mitt and towel for the wheels.\n# Washing at home: do's and don'ts\n- Do use the two-bucket method: one bucket to wash, one to rinse.\n- Do use a mild, pH-controlled car shampoo without wax.\n- Do use a microfibre wash mitt, and a microfibre cloth of more than 320 GSM to dry.\n- Do use {brand} care products for the best results.\n- Don't wash in direct sunlight.\n- Don't use old or dirty cloths.\n- Don't wax or polish.\n# Drying\n- Always dry the car completely; never leave it to air-dry. Tap water leaves mineral deposits that become water spots — remove them with a 50/50 vinegar solution or a water-spot remover.\n- Use good-quality microfibre towels and let them soak up the water rather than wiping hard.\n# After washing\n- Do not wax the coating. It does not need it, and wax will not bond to it.\n- Maintain the car with products recommended by {brand}; ask the studio which ones you need.\n# Removing spots\n- Never use aggressive products to polish the coating or remove contamination, and never use force.\n- Remove bird droppings, tar and sap as soon as possible so they do not stain or harden on the coating. Light staining left by bird droppings breaks down over a few days without harming the coating.\n# Periodic inspection\n- To keep the warranty, have the coating inspected by {brand} or its authorized application partner within 30 days before or after every 6 months since the last service.\n- The inspection is charged at the studio's rate and includes an exterior wash, decontamination, gloss renewal and the inspection itself.\n- Each inspection must be recorded within 30 days of the service.", 'surface-shield' ) ),
		'cert_terms_ceramic' => array( 'cert', 'textarea', __( 'Ceramic & glass coating certificate: terms pages', 'surface-shield' ), __( "# Warranty terms and conditions\nThese terms apply to every {brand} ceramic and glass coating warranty.\n- The warranty term begins on the date the warranty is registered with {brand}, and is valid only with this certificate.\n- The first application must be carried out by {brand} or its authorized application partner.\n- Any treatment or re-treatment with {brand} products must be applied or re-applied by an authorized applicator.\n- If any treatment, cleaning, repair or other work is carried out on the vehicle without {brand} products, or without prior written authorization from {brand} or its authorized applicator, the warranty is void.\n- After damage or a repair to the surface, the vehicle must be taken to an authorized applicator to re-treat the repaired area, at the owner's expense, within 30 days.\n- Any claim for a failure of the product must be reported to {brand} or its authorized application partner within 30 days of it occurring. Damage arising after that period is excluded.\n- Before a coating is applied to paint, vehicles more than 2 months old need a paint correction by an authorized application partner; newer vehicles may also need one if the applicator advises it.\n- The warranty is in the name of the vehicle owner. It can be transferred on written request, after an inspection by an authorized application partner and an administration fee, when the new owner attends the annual service.\n- If the warranty is not transferred through an annual service within the required period, cover after the transfer is reduced to 1 year from the date of the last service.\n- Any application, re-application, repair or other work on the coated surface must be carried out by an agent authorized by {brand}.\n- Vehicles used, now or previously, for commercial purposes are excluded.\n- The vehicle must remain registered in India for the whole warranty term.\n- On paint, the warranty covers factory two- and three-stage clear-coated body panels only, not matte finishes. The coating is not suitable for single-stage or non-clear-coated finishes.\n===\n# What is not covered\n{brand} and its authorized application partners accept no liability for:\n- Workmanship marks such as high spots, low spots and streaks.\n- Anything covered by the vehicle manufacturer's warranty.\n- Deterioration of factory-fitted equipment, or of any treated part, caused by substandard specification, materials or workmanship of the vehicle manufacturer, its dealer, a third-party supplier or modifier, or an applicator not authorized by {brand}.\n- Swirl marks, marring, scratches, scuffs, scrapes and chips to the painted surface, and hard water spots.\n- Damage or deterioration that existed before the coating was applied.\n- Damage from manual or automatic wash brushes, contaminated or abrasive cloths and sponges, untreated areas left by accident damage or its repair, and impacts from foreign objects such as stone chips.\n- Non-clear-coated or matte paint finishes.\n# When the warranty becomes void\n- The vehicle is not maintained to the standards and methods {brand} recommends.\n- Damage from normal wear and tear, misuse or misapplication.\n- Damage from abrasive compounds and polishes, or third-party products.\n- Damage from a collision or any other accident.\n- Damage or failure resulting from racing or wilful abuse.\n- Accidental or malicious damage, including fire, flood, extreme weather and their after-effects, or any other force majeure.\n- Surfaces damaged in an accident are not repaired and re-treated as this warranty requires.\n- Any alteration or modification to the vehicle surfaces.\n- Manufacturer's defects.\n- Damage to the vehicle before the coating was applied.\n- Any other failure to follow these terms and conditions.\n# Making a claim\n- Report any failure of the product to {brand} or its authorized application partner within 30 days of it occurring.\n- Once {brand} approves the claim, any application, re-application or repair on the coated surface must be carried out by an authorized application partner.\n# Limit of liability\nUnder a warranty claim, the warranty is limited, at the option of {brand} or its authorized application partner, to:\n- Arranging the approvals for the warranty repair and re-application of the coating; or\n- Paying the owner of the vehicle no more than the cost of the application, in full and final settlement of the claim.\n- No claim of any kind, including claims for indemnification, can exceed the purchase price of the products concerned. {brand} is not liable in contract, tort or otherwise for any special, indirect, incidental, consequential, reliance, statutory, punitive or exemplary damages — including lost profits, loss of use, time or revenue, inconvenience, lost business opportunities, damage to goodwill or reputation, or loss of data — even if such damages could have been foreseen.", 'surface-shield' ) ),
		'tds_footer'      => array( 'cert', 'textarea', __( 'Data sheet: small print', 'surface-shield' ), __( 'Professional installation by {brand} or its authorized channel partner. Specifications are typical values, not guarantees.', 'surface-shield' ) ),
	);

	return apply_filters( 'surface_shield_copy', $copy );
}

/**
 * One line of copy: what the site owner wrote, or what the theme ships with.
 *
 * @param string $key Copy key.
 * @return string
 */
function surface_shield_text( $key ) {
	$copy = surface_shield_copy();
	if ( ! isset( $copy[ $key ] ) ) {
		return '';
	}
	return (string) get_theme_mod( 'ss_t_' . $key, $copy[ $key ][3] );
}

/**
 * A block of copy as paragraphs.
 *
 * @param string $key Copy key.
 * @return string HTML.
 */
function surface_shield_prose( $key ) {
	return wp_kses_post( wpautop( surface_shield_text( $key ) ) );
}

/**
 * A copy field written as "Heading | Body" rows.
 *
 * @param string $key Copy key.
 * @return array
 */
function surface_shield_rows( $key ) {
	$out = array();
	foreach ( surface_shield_lines( surface_shield_text( $key ) ) as $line ) {
		$cell  = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( $cell[0], isset( $cell[1] ) ? $cell[1] : '' );
	}
	return $out;
}

/**
 * A long copy field written as sections: "# Heading" starts one, "- " starts
 * a point, any other line is the section's intro. {brand} is the brand name.
 *
 * @param string $key Copy key.
 * @return array array( heading, intro, points ) per section.
 */
function surface_shield_blocks( $key ) {
	$out = array();
	foreach ( surface_shield_lines( str_replace( '{brand}', surface_shield_brand(), surface_shield_text( $key ) ) ) as $line ) {
		if ( '===' === trim( $line ) ) {
			$out[] = null; // A new page.
		} elseif ( 0 === strpos( $line, '#' ) ) {
			$out[] = array( trim( ltrim( $line, '#' ) ), '', array() );
		} elseif ( ! $out || null === end( $out ) ) {
			continue; // text before the first heading of a page has nowhere to go
		} elseif ( 0 === strpos( $line, '-' ) ) {
			$out[ count( $out ) - 1 ][2][] = trim( substr( $line, 1 ) );
		} else {
			$out[ count( $out ) - 1 ][1] = trim( $out[ count( $out ) - 1 ][1] . ' ' . $line );
		}
	}
	return $out;
}

/**
 * Technical data sheet for a product, uploaded under Appearance > Customize >
 * Technical data sheets.
 *
 * @param string $id Product id.
 * @return string URL, or '' until a sheet has been uploaded.
 */
function surface_shield_tds( $id ) {
	return esc_url_raw( (string) get_theme_mod( 'ss_tds_' . $id, '' ) );
}

/**
 * The printable data sheet the theme builds from a product's fields, for
 * products without an uploaded PDF.
 *
 * @param string $id Product id.
 * @return string
 */
function surface_shield_tds_page( $id ) {
	return add_query_arg( 'ss_tds', $id, home_url( '/' ) );
}

/**
 * Serve /?ss_tds=<id>: the product's data sheet as a printable A4 page,
 * built from its fields. "Download as PDF" is the browser's print-to-PDF.
 */
function surface_shield_tds_render() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only page.
	$id = isset( $_GET['ss_tds'] ) ? sanitize_key( wp_unslash( $_GET['ss_tds'] ) ) : '';
	if ( '' === $id ) {
		return;
	}
	foreach ( array( 'ppf' => surface_shield_products(), 'coating' => surface_shield_coatings() ) as $kind => $items ) {
		foreach ( $items as $product ) {
			if ( $product['id'] === $id ) {
				require get_template_directory() . '/datasheet.php';
				exit;
			}
		}
	}
}
add_action( 'template_redirect', 'surface_shield_tds_render' );

/**
 * The sample image a card shows until the product has a featured image: the
 * product's accent over a car silhouette (films) or water beads (coatings).
 *
 * @param array  $p    Product.
 * @param string $kind 'ppf' or 'coating'.
 * @return string data: URI.
 */
function surface_shield_sample_image( $p, $kind ) {
	$accent = preg_match( '/^#[0-9a-f]{3,8}$/i', $p['accent'] ) ? $p['accent'] : '#9fb3c8';
	if ( 'ppf' === $kind ) {
		$art = '<path d="M90 300c20-40 90-55 160-60l70-50c30-20 80-30 150-30l70 2c50 3 90 28 130 63l70 15c30 8 45 30 42 60v15H90z" fill="#0d1510" opacity=".85"/>'
			. '<path d="M330 196c26-18 70-26 132-26l46 2c38 3 66 20 92 46H330z" fill="' . $accent . '" opacity=".55"/>'
			. '<circle cx="230" cy="318" r="42" fill="#0d1510"/><circle cx="230" cy="318" r="18" fill="' . $accent . '" opacity=".6"/>'
			. '<circle cx="640" cy="318" r="42" fill="#0d1510"/><circle cx="640" cy="318" r="18" fill="' . $accent . '" opacity=".6"/>';
	} else {
		$art = '';
		foreach ( array( array( 210, 170, 46 ), array( 330, 250, 30 ), array( 470, 180, 58 ), array( 600, 270, 36 ), array( 380, 120, 18 ), array( 560, 110, 22 ), array( 260, 300, 20 ), array( 690, 170, 26 ) ) as $b ) {
			$art .= '<circle cx="' . $b[0] . '" cy="' . $b[1] . '" r="' . $b[2] . '" fill="' . $accent . '" opacity=".45"/>'
				. '<circle cx="' . ( $b[0] - $b[2] / 3 ) . '" cy="' . ( $b[1] - $b[2] / 3 ) . '" r="' . ( $b[2] / 4 ) . '" fill="#fff" opacity=".7"/>';
		}
	}
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450">'
		. '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1b2e21"/><stop offset="1" stop-color="' . $accent . '"/></linearGradient></defs>'
		. '<rect width="800" height="450" fill="url(#g)"/>' . $art
		. '<text x="28" y="424" font-family="Arial,sans-serif" font-size="14" letter-spacing="3" fill="#fff" opacity=".7">SAMPLE IMAGE</text></svg>';
	return 'data:image/svg+xml;charset=utf-8,' . rawurlencode( $svg );
}

/**
 * The auto-generated reference an installation falls back to when the studio
 * leaves the field blank: the post id, so it is unique for free.
 *
 * @param int $post_id Installation post id.
 * @return string
 */
function surface_shield_install_reference( $post_id ) {
	return 'SS-' . str_pad( (string) $post_id, 6, '0', STR_PAD_LEFT );
}

/**
 * A phone number as it is stored and compared: its last ten digits, so
 * "+91 98765 43210", "098765 43210" and "9876543210" are the same number.
 *
 * ponytail: last-10-digits assumes Indian mobiles; store full E.164 if the
 * studio ever registers numbers from countries with other lengths.
 *
 * @param string $phone Phone as typed.
 * @return string Digits, or '' when there are too few to be a number.
 */
function surface_shield_phone( $phone ) {
	$digits = preg_replace( '/\D/', '', (string) $phone );
	return strlen( $digits ) >= 7 ? substr( $digits, -10 ) : '';
}

/**
 * Keep this response out of every cache. nocache_headers() alone is not
 * enough here: the LiteSpeed Cache plugin ignores Cache-Control and needs its
 * own signal, or it stores a signed-in page and serves it to anyone who
 * opens the same address (found 2026-10-16).
 */
function surface_shield_private_page() {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	do_action( 'litespeed_control_set_nocache', 'private page' );
	nocache_headers();
	if ( ! headers_sent() ) {
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
	}
}

/**
 * Who is asking, for rate limits. Hostinger's CDN hands PHP the visitor's
 * own address in REMOTE_ADDR (checked 2026-10-16), so forwarded headers —
 * which anyone can forge — are never read. An IPv6 address counts by its
 * /64: one connection owns the whole block and could rotate through it.
 *
 * @return string
 */
function surface_shield_client() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$bin = '' !== $ip ? @inet_pton( $ip ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- a malformed address is just "unknown".
	return $bin && 16 === strlen( $bin ) ? bin2hex( substr( $bin, 0, 8 ) ) . '::/64' : $ip;
}

/**
 * Rate limits: a count per bucket and caller in a fixed window, kept in a
 * transient that expires with the window.
 *
 * ponytail: transients live in wp_options without an object cache — one
 * small write per counted attempt, fine at a studio's volume.
 *
 * @param string $bucket What is limited.
 * @param string $who    Who it is counted for.
 * @return string
 */
function surface_shield_rate_key( $bucket, $who ) {
	return 'ss_rl_' . md5( $bucket . '|' . $who );
}

/**
 * Has this caller used up the bucket?
 *
 * @param string $bucket What is limited.
 * @param string $who    Who.
 * @param int    $max    Attempts allowed per window.
 * @return bool
 */
function surface_shield_rate_over( $bucket, $who, $max ) {
	$hits = get_transient( surface_shield_rate_key( $bucket, $who ) );
	return is_array( $hits ) && $hits['until'] > time() && $hits['n'] >= $max;
}

/**
 * Count one attempt.
 *
 * @param string $bucket What is limited.
 * @param string $who    Who.
 * @param int    $window Seconds the window lasts from its first attempt.
 */
function surface_shield_rate_hit( $bucket, $who, $window ) {
	$key  = surface_shield_rate_key( $bucket, $who );
	$hits = get_transient( $key );
	$hits = is_array( $hits ) && $hits['until'] > time() ? $hits : array( 'n' => 0, 'until' => time() + $window );
	++$hits['n'];
	set_transient( $key, $hits, max( 1, $hits['until'] - time() ) );
}

/**
 * Forget a caller's count (after a successful sign-in).
 *
 * @param string $bucket What is limited.
 * @param string $who    Who.
 */
function surface_shield_rate_clear( $bucket, $who ) {
	delete_transient( surface_shield_rate_key( $bucket, $who ) );
}

/**
 * Find an installation by email or phone, plus reference, and work out where
 * its warranty stands. Both must match — a reference alone should not turn
 * up someone else's fitting.
 *
 * @param string $contact   Customer email or phone.
 * @param string $reference Reference number from the invoice.
 * @return array|null
 */
function surface_shield_warranty_lookup( $contact, $reference ) {
	$contact   = trim( (string) $contact );
	$reference = sanitize_text_field( $reference );
	$match     = false !== strpos( $contact, '@' )
		? array( 'key' => '_ss_email', 'value' => sanitize_email( $contact ) )
		: array( 'key' => '_ss_phone', 'value' => surface_shield_phone( $contact ) );
	if ( ! $match['value'] || ! $reference || ! post_type_exists( 'ss_install' ) ) {
		return null;
	}

	$posts = get_posts(
		array(
			'post_type'   => 'ss_install',
			'post_status' => 'publish',
			'numberposts' => 1,
			'meta_query'  => array(
				$match,
				array( 'key' => '_ss_reference', 'value' => $reference ),
			),
		)
	);
	return $posts ? surface_shield_warranty_for( $posts[0] ) : null;
}

/**
 * Where an installation's warranty stands.
 *
 * @param WP_Post $install Installation.
 * @return array|null Null when it has no fitting date.
 */
function surface_shield_warranty_for( $install ) {
	$fit_time = strtotime( (string) get_post_meta( $install->ID, '_ss_fit_date', true ) );
	if ( ! $fit_time ) {
		return null;
	}

	$catalogue = array();
	foreach ( array( 'ppf' => surface_shield_products(), 'coating' => surface_shield_coatings() ) as $kind => $items ) {
		foreach ( $items as $item ) {
			$catalogue[ $item['id'] ] = $item + array( 'kind' => $kind );
		}
	}
	$product_id = get_post_meta( $install->ID, '_ss_product', true );
	$product    = isset( $catalogue[ $product_id ] ) ? $catalogue[ $product_id ] : null;
	$years      = $product ? (int) $product['warranty'] : 0;
	$expires    = strtotime( '+' . $years . ' years', $fit_time );
	// Warranties run by calendar date, and the fit date is stored as one: compare
	// dates, not the clock, or a job fitted today reads "4 years 11 months".
	$now = strtotime( current_time( 'Y-m-d' ) );

	// Time left as figures: "4 years 11 months", or days in the last month.
	$left = array();
	if ( $expires >= $now ) { // the last day is still covered: "1 day left"
		$diff = date_create( '@' . $now )->diff( date_create( '@' . $expires ) );
		if ( $diff->y ) {
			$left[] = array( $diff->y, _n( 'year', 'years', $diff->y, 'surface-shield' ) );
		}
		if ( $diff->m ) {
			$left[] = array( $diff->m, _n( 'month', 'months', $diff->m, 'surface-shield' ) );
		}
		if ( ! $left ) {
			$days   = max( 1, $diff->d );
			$left[] = array( $days, _n( 'day', 'days', $days, 'surface-shield' ) );
		}
	}

	return array(
		'name'      => get_the_title( $install ),
		'product'   => $product ? surface_shield_label( $product ) : __( 'Unknown product', 'surface-shield' ),
		'series'    => $product ? $product['series'] : '',
		// Which certificate: a film's or a coating's. Their care and terms differ.
		'kind'      => $product ? $product['kind'] : 'ppf',
		'product_id' => $product ? $product['id'] : '',
		'accent'    => $product ? $product['accent'] : '#9fb3c8',
		'years'     => $years,
		'reference' => get_post_meta( $install->ID, '_ss_reference', true ),
		'vehicle'   => get_post_meta( $install->ID, '_ss_vehicle', true ),
		'coverage'  => get_post_meta( $install->ID, '_ss_coverage', true ),
		'location'  => get_post_meta( $install->ID, '_ss_location', true ),
		'remark'    => get_post_meta( $install->ID, '_ss_remark', true ),
		'fit_date'  => date_i18n( get_option( 'date_format' ), $fit_time ),
		'expires'   => date_i18n( get_option( 'date_format' ), $expires ),
		'expires_on' => gmdate( 'Y-m-d', $expires ),
		'active'    => $expires >= $now,
		'left'      => $left,
		// How much of the term has run, 0-1: the coverage bar's fill.
		'elapsed'   => $expires > $fit_time ? min( 1, max( 0, ( $now - $fit_time ) / ( $expires - $fit_time ) ) ) : 1,
	);
}

/* ------------------------------------------------------- warranty emails */

/**
 * Email the customer about their warranty, once per address:
 * 'issued'  — the certificate link, when an installation is entered;
 * 'expired' — a closing note, on the day the warranty ends.
 *
 * The meta flag holds the address it went to, so fixing a typo in the email
 * sends again, and saving the installation again does not.
 *
 * ponytail: the certificate is linked, not attached — it is an HTML page the
 * customer saves as PDF. Attach a real PDF only with a PDF library.
 *
 * @param int    $post_id Installation.
 * @param string $kind    'issued' or 'expired'.
 * @return bool Sent.
 */
function surface_shield_warranty_mail( $post_id, $kind ) {
	$install = get_post( $post_id );
	$email   = (string) get_post_meta( $post_id, '_ss_email', true );
	$flag    = '_ss_mail_' . $kind;
	if ( ! $install || 'publish' !== $install->post_status || ! is_email( $email ) || get_post_meta( $post_id, $flag, true ) === $email ) {
		return false;
	}
	$w = surface_shield_warranty_for( $install );
	// A certificate only while covered: an old, lapsed job entered late gets none.
	// The closing note's timing is surface_shield_expiry_mails()'s call.
	if ( ! $w || ( 'issued' === $kind && ! $w['active'] ) ) {
		return false;
	}

	$brand  = surface_shield_brand();
	$studio = surface_shield_studio();
	$page   = surface_shield_page_url( 'warranty-check' );
	$link   = $page ? add_query_arg( array( 'contact' => rawurlencode( $email ), 'reference' => rawurlencode( $w['reference'] ), 'certificate' => 1 ), $page ) : '';
	$name   = $w['name'] ? $w['name'] : __( 'customer', 'surface-shield' );
	$period = surface_shield_warranty_label( array( 'warranty' => $w['years'] ) );
	$fit    = strtotime( (string) get_post_meta( $post_id, '_ss_fit_date', true ) );

	if ( 'issued' === $kind ) {
		/* translators: 1: brand name, 2: product name */
		$subject = sprintf( __( 'Your %1$s warranty certificate — %2$s', 'surface-shield' ), $brand, $w['product'] );
		/* translators: %s: brand name */
		$heading = sprintf( __( 'Welcome to %s protection', 'surface-shield' ), $brand );
		$intro   = array(
			/* translators: 1: brand name, 2: product name, 3: fitting date, 4: warranty length, 5: expiry date */
			sprintf( __( 'Thank you for choosing %1$s. Your %2$s, fitted on %3$s, is now registered and covered for %4$s — until %5$s.', 'surface-shield' ), $brand, $w['product'], $w['fit_date'], $period, $w['expires'] ),
			__( 'Your warranty certificate is ready. It includes the full after-care guide and the warranty terms; open it below and save or print a copy for your records.', 'surface-shield' ),
		);
		$list_title = __( 'Keeping your warranty in force', 'surface-shield' );
		$list       = array(
			__( 'Wait at least 7 days before the first wash, then wash every two weeks with a mild, pH-neutral shampoo and clean microfibre.', 'surface-shield' ),
			/* translators: %s: date of the first inspection */
			sprintf( __( 'Bring the car in for an inspection every six months. Your first one is due around %s.', 'surface-shield' ), date_i18n( get_option( 'date_format' ), strtotime( '+6 months', $fit ) ) ),
			/* translators: %s: brand name */
			sprintf( __( 'Any repair, re-treatment or other work on the protected surface must be done by %s or its authorized channel partner.', 'surface-shield' ), $brand ),
			__( 'Report any problem within 30 days of it appearing, quoting your warranty number.', 'surface-shield' ),
		);
		$buttons = array( array( $link, __( 'View and download your certificate', 'surface-shield' ) ) );
	} else {
		/* translators: %s: brand name */
		$subject = sprintf( __( 'Your %s warranty has come to an end', 'surface-shield' ), $brand );
		$heading = __( 'Your warranty has come to an end', 'surface-shield' );
		$intro   = array(
			/* translators: 1: product name, 2: fitting date, 3: expiry date */
			sprintf( __( 'The warranty on your %1$s, fitted on %2$s, ends on %3$s.', 'surface-shield' ), $w['product'], $w['fit_date'], $w['expires'] ),
			/* translators: %s: warranty length */
			sprintf( __( 'Thank you for trusting us with your car for the last %s. Here is what we recommend to keep it protected.', 'surface-shield' ), $period ),
		);
		$list_title = __( 'What we recommend next', 'surface-shield' );
		$list       = array(
			__( 'Inspection: we check the film or coating for clarity, gloss, edge lift and wear, and tell you honestly what it needs.', 'surface-shield' ),
			__( 'Refresh: a decontamination wash and a ceramic top coat bring back gloss and water beading where the protection is still sound.', 'surface-shield' ),
			__( 'Renewal: a new application, with a fresh warranty, where the protection has worn through.', 'surface-shield' ),
		);
		$buttons = array(
			array( surface_shield_book_url(), __( 'Book an inspection', 'surface-shield' ) ),
			array( $link, __( 'View your warranty record', 'surface-shield' ) ),
		);
	}

	$rows = array(
		__( 'Warranty no', 'surface-shield' )     => $w['reference'],
		__( 'Product', 'surface-shield' )         => $w['product'] . ( $w['series'] ? ' (' . $w['series'] . ')' : '' ),
		__( 'Coverage area', 'surface-shield' )   => $w['coverage'],
		__( 'Applied at', 'surface-shield' )      => $w['location'],
		__( 'Vehicle', 'surface-shield' )         => $w['vehicle'],
		__( 'Remark', 'surface-shield' )          => $w['remark'],
		__( 'Fitted on', 'surface-shield' )       => $w['fit_date'],
		__( 'Warranty period', 'surface-shield' ) => $period,
		__( 'Covered until', 'surface-shield' )   => $w['expires'],
	);

	// Tables and inline styles: the only layout every mail client agrees on.
	// Full width up to 600px, so a phone gets the same email; the one media
	// query only trims the side padding where a client supports it.
	$h2   = 'margin:28px 0 12px;font-size:13px;font-weight:bold;letter-spacing:.1em;text-transform:uppercase;color:#123c3d';
	$body = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
		. '<style>@media (max-width:480px){.ss-px{padding-left:18px!important;padding-right:18px!important}}</style></head>'
		. '<body style="margin:0;padding:0;background:#eef1ef">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1ef"><tr><td align="center" style="padding:16px 8px">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-top:4px solid #9a7650;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.55;color:#303438">'
		. '<tr><td class="ss-px" style="padding:18px 32px;background:#123c3d;color:#fff;font-weight:bold;letter-spacing:.14em;text-transform:uppercase">' . esc_html( $brand ) . '</td></tr>'
		. '<tr><td class="ss-px" style="padding:28px 32px 32px">'
		. '<h1 style="margin:0 0 18px;font-size:22px;line-height:1.25;color:#111">' . esc_html( $heading ) . '</h1>'
		/* translators: %s: customer name */
		. '<p style="margin:0 0 14px">' . esc_html( sprintf( __( 'Dear %s,', 'surface-shield' ), $name ) ) . '</p>';
	foreach ( $intro as $line ) {
		$body .= '<p style="margin:0 0 14px">' . esc_html( $line ) . '</p>';
	}

	$body .= '<h2 style="' . $h2 . '">' . esc_html__( 'Your warranty details', 'surface-shield' ) . '</h2>'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px">';
	foreach ( $rows as $label => $value ) {
		if ( '' !== (string) $value ) {
			$body .= '<tr><td style="width:40%;padding:9px 12px 9px 0;border-bottom:1px solid #dfe3e1;font-size:12px;font-weight:bold;letter-spacing:.05em;text-transform:uppercase;color:#123c3d;vertical-align:top">' . esc_html( $label ) . '</td>'
				. '<td style="padding:9px 0;border-bottom:1px solid #dfe3e1;vertical-align:top;word-break:break-word">' . esc_html( $value ) . '</td></tr>';
		}
	}
	$body .= '</table>';

	// First button full width (a big thumb target), the rest as plain links.
	foreach ( $buttons as $i => $button ) {
		if ( $button[0] ) {
			$body .= 0 === $i
				? '<p style="margin:28px 0 0"><a href="' . esc_url( $button[0] ) . '" style="display:block;padding:14px 20px;background:#9a7650;color:#fff;text-align:center;text-decoration:none;font-weight:bold">' . esc_html( $button[1] ) . '</a></p>'
				: '<p style="margin:14px 0 0;text-align:center"><a href="' . esc_url( $button[0] ) . '" style="color:#123c3d;font-weight:bold">' . esc_html( $button[1] ) . '</a></p>';
		}
	}

	$body .= '<h2 style="' . $h2 . '">' . esc_html( $list_title ) . '</h2><ul style="margin:0;padding-left:20px">';
	foreach ( $list as $item ) {
		$body .= '<li style="margin:0 0 8px">' . esc_html( $item ) . '</li>';
	}
	$body .= '</ul>';

	if ( $studio ) {
		$labels = array(
			'phone'   => __( 'Phone', 'surface-shield' ),
			'email'   => __( 'Email', 'surface-shield' ),
			'address' => __( 'Office', 'surface-shield' ),
			'hours'   => __( 'Hours', 'surface-shield' ),
		);
		$body  .= '<div style="margin:28px 0 0;padding:16px 18px;background:#eef1ef;font-size:14px">'
			. '<p style="margin:0 0 6px;font-weight:bold;color:#123c3d">' . esc_html__( 'Questions? We are happy to help.', 'surface-shield' ) . '</p>';
		foreach ( $labels as $key => $label ) {
			// The mail leaves out the weekend line ("Sunday by appointment").
			$value = isset( $studio[ $key ] ) ? trim( preg_replace( '/^.*sunday.*$/mi', '', $studio[ $key ] ) ) : '';
			if ( '' !== $value ) {
				$body .= '<p style="margin:0">' . esc_html( $label ) . ': ' . nl2br( esc_html( $value ) ) . '</p>';
			}
		}
		$body .= '</div>';
	}

	$body .= '</td></tr>'
		/* translators: %s: brand name */
		. '<tr><td class="ss-px" style="padding:16px 32px;border-top:1px solid #dfe3e1;font-size:12px;color:#6b7378">' . esc_html( sprintf( __( 'You are receiving this because your installation is registered with %s. Keep this email: your warranty number and this email address let you check your warranty at any time.', 'surface-shield' ), $brand ) ) . '</td></tr>'
		. '</table></td></tr></table></body></html>';

	$sent = wp_mail( $email, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	if ( $sent ) {
		update_post_meta( $post_id, $flag, $email );
	}
	return $sent;
}

/**
 * Should the end-of-warranty email go today? On the expiry day or within a
 * week after it (a missed cron day still sends); older expiries are stale —
 * e.g. an old job imported from a sheet — and are marked without mailing.
 *
 * @param string $expires_on Last covered day, Y-m-d.
 * @param string $today      Y-m-d.
 * @return string 'send', 'stale' or '' (not yet).
 */
function surface_shield_expiry_due( $expires_on, $today ) {
	$days = ( strtotime( $today ) - strtotime( $expires_on ) ) / DAY_IN_SECONDS;
	return $days < 0 ? '' : ( $days <= 7 ? 'send' : 'stale' );
}

/**
 * Daily: end-of-warranty emails for installations not yet told.
 *
 * ponytail: WP-Cron runs on site visits; on a quiet site set a real cron to
 * hit wp-cron.php. Loops every unmailed installation — fine to thousands.
 */
function surface_shield_expiry_mails() {
	$ids   = get_posts(
		array(
			'post_type'   => 'ss_install',
			'post_status' => 'publish',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_query'  => array( array( 'key' => '_ss_mail_expired', 'compare' => 'NOT EXISTS' ) ),
		)
	);
	$today = current_time( 'Y-m-d' );
	foreach ( $ids as $id ) {
		$w   = surface_shield_warranty_for( get_post( $id ) );
		$due = $w ? surface_shield_expiry_due( $w['expires_on'], $today ) : '';
		if ( 'send' === $due ) {
			// The last day is still covered, so the lookup says active: send directly.
			surface_shield_warranty_mail( $id, 'expired' );
		} elseif ( 'stale' === $due ) {
			update_post_meta( $id, '_ss_mail_expired', 'stale' );
		}
	}
}
add_action( 'surface_shield_daily', 'surface_shield_expiry_mails' );

/**
 * Keep the daily job scheduled while the theme is active; drop it on switch.
 */
function surface_shield_schedule_daily() {
	if ( ! wp_next_scheduled( 'surface_shield_daily' ) ) {
		wp_schedule_event( time(), 'daily', 'surface_shield_daily' );
	}
}
add_action( 'init', 'surface_shield_schedule_daily' );
add_action(
	'switch_theme',
	function () {
		wp_clear_scheduled_hook( 'surface_shield_daily' );
	}
);

/**
 * Brand name: products.json first, site title otherwise.
 *
 * @return string
 */
function surface_shield_brand() {
	$data    = surface_shield_seed_data();
	$default = isset( $data['brand'] ) ? $data['brand'] : get_bloginfo( 'name' );
	$brand   = trim( (string) get_theme_mod( 'ss_brand', $default ) );
	return '' !== $brand ? $brand : $default;
}

/**
 * The studio's contact details and social links, as Customizer fields:
 * key => array( label, control type, sanitiser, default ).
 *
 * ponytail: the defaults are placeholders so the site never ships without a
 * way to reach the studio — replace every one under Appearance → Customize →
 * Office details before launch. Clearing a field hides it.
 *
 * @return array
 */
function surface_shield_studio_fields() {
	return array(
		'email'     => array( __( 'Email', 'surface-shield' ), 'email', 'sanitize_email', 'support@surfaceshieldautomotive.com' ),
		'phone'     => array( __( 'Phone', 'surface-shield' ), 'text', 'sanitize_text_field', '+91 98765 43210' ),
		'address'   => array( __( 'Address', 'surface-shield' ), 'textarea', 'sanitize_textarea_field', "Unit 4, Example Industrial Estate\nAndheri East, Mumbai 400069" ),
		'hours'     => array( __( 'Opening hours', 'surface-shield' ), 'textarea', 'sanitize_textarea_field', "Mon–Sat, 10:00–19:00\nSunday by appointment" ),
		'cities'    => array( __( 'Cities we serve', 'surface-shield' ), 'textarea', 'sanitize_textarea_field', 'Mumbai, Pune, Bengaluru and Hyderabad' ),
		'whatsapp'  => array( __( 'WhatsApp number', 'surface-shield' ), 'text', 'sanitize_text_field', '+91 98765 43210' ),
		'instagram' => array( __( 'Instagram URL', 'surface-shield' ), 'url', 'esc_url_raw', 'https://www.instagram.com/' ),
		'facebook'  => array( __( 'Facebook URL', 'surface-shield' ), 'url', 'esc_url_raw', 'https://www.facebook.com/' ),
		'youtube'   => array( __( 'YouTube URL', 'surface-shield' ), 'url', 'esc_url_raw', 'https://www.youtube.com/' ),
	);
}

/**
 * Studio contact details from Appearance → Customize → Office details.
 * Only filled-in fields are returned.
 *
 * @return array
 */
function surface_shield_studio() {
	$out = array();
	foreach ( surface_shield_studio_fields() as $key => $field ) {
		$value = trim( (string) get_theme_mod( 'ss_' . $key, $field[3] ) );
		if ( '' !== $value ) {
			$out[ $key ] = $value;
		}
	}
	return $out;
}

/**
 * Published page URL by slug, or a fallback.
 *
 * @param string $slug     Page slug.
 * @param string $fallback URL when the page is missing or unpublished.
 * @return string
 */
function surface_shield_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : $fallback;
}

/**
 * Where every "Book a fitting" and quote button goes: the book page, from
 * every page alike, so the same button always does the same thing. A product
 * card passes its product, which the form then has selected.
 *
 * @param string $product Product id to preselect, or ''.
 * @return string
 */
function surface_shield_book_url( $product = '' ) {
	$url = surface_shield_page_url( 'book', home_url( '/#book' ) );
	return $product ? add_query_arg( 'product', $product, $url ) : $url;
}

/* ------------------------------------------------------------------ setup */

/**
 * Theme supports.
 */
function surface_shield_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'post-thumbnails' ); // a blog post's featured image
	register_nav_menus( array( 'primary' => __( 'Primary', 'surface-shield' ) ) );
}
add_action( 'after_setup_theme', 'surface_shield_setup' );

// The emoji shim pulls a script and images from s.w.org; the privacy policy
// promises everything is served from this site.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Styles everywhere; the 3D stage and its data only on the front page.
 */
function surface_shield_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'surface-shield', get_stylesheet_uri(), array(), SURFACE_SHIELD_VERSION );

	// The front page is the stage, and the only page that needs the 3D: the
	// product pages carry the catalogue as cards.
	if ( ! is_front_page() ) {
		return;
	}
	$list = surface_shield_products();

	wp_enqueue_script( 'surface-shield', $uri . '/assets/js/shield.min.js', array(), SURFACE_SHIELD_VERSION, true );

	$payload = array(
		'products' => $list,
		'assets'   => array(
			'model' => $uri . '/assets/models/ferrari.glb',
			'ao'    => $uri . '/assets/models/ferrari_ao.png',
			'draco' => $uri . '/assets/draco/',
		),
	);

	// wp_localize_script() stringifies every value, which breaks the float
	// material params — JSON keeps the types intact.
	wp_add_inline_script( 'surface-shield', 'window.SS_DATA = ' . wp_json_encode( $payload ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'surface_shield_assets' );

/**
 * Load the 3D script only when the header script decided this visitor gets the 3D scene
 * (window.SS_SKIP3D is set for phones and data-saver mode).
 */
add_filter( 'script_loader_tag', function ( $tag, $handle, $src ) {
	if ( 'surface-shield' !== $handle ) {
		return $tag;
	}
	$loader = '<script id="surface-shield-js">if(!window.SS_SKIP3D){var s=document.createElement("script");s.src=' . wp_json_encode( $src ) . ';document.body.appendChild(s);}</script>' . "\n";
	// Swap only the <script src> element: $tag also carries the SS_DATA inline script printed before it.
	return preg_replace( '#<script[^>]*\ssrc=[^>]*></script>#', $loader, $tag, 1 );
}, 10, 3 );

/* ------------------------------------------------------------------ pages */

/**
 * Create the pages the theme links to. Existing pages are left alone; on
 * activation a draft privacy page gets the starter text and is published.
 *
 * @param bool $only_new Skip every page that already exists, draft or not.
 *                       True after an update, so nobody's draft is clobbered.
 */
function surface_shield_create_pages( $only_new = false ) {
	$brand = ucwords( strtolower( surface_shield_brand() ) ); // prose, not a wordmark
	$pages = array(
		'book'                 => array( __( 'Book a fitting', 'surface-shield' ), '<p>' . __( 'Tell us what you drive and which film you have in mind. We reply to arrange an inspection and a fitting date.', 'surface-shield' ) . '</p>' ),
		'contact'              => array( __( 'Contact', 'surface-shield' ), '<p>' . __( 'Questions about a film, a finish or a car you are about to collect? Send us a message and we will reply by email.', 'surface-shield' ) . '</p>' ),
		'warranty-check'       => array( __( 'Check your warranty', 'surface-shield' ), '<p>' . __( 'Enter the email address or phone number and the reference number from your invoice to see what is fitted, when, and how long it is covered for.', 'surface-shield' ) . '</p>' ),
		'blog'                 => array( __( 'Blog', 'surface-shield' ), '<p>' . __( 'Notes from the studio on paint protection film, coatings and looking after them.', 'surface-shield' ) . '</p>' ),
		'car-ppf-variants'     => array( __( 'Choose the right car PPF for your vehicle', 'surface-shield' ), '<p>' . __( 'Five paint protection films for the painted body of your car. Every one is cut to your car&rsquo;s own panels and fitted panel by panel; what changes between them is the finish you end up with and how long it is warranted.', 'surface-shield' ) . '</p>' ),
		'surface-protection-coatings' => array( __( 'Protection for every surface', 'surface-shield' ), '<p>' . __( 'Four coatings for four materials: paint, glass, fabric and metal. Protect one surface or combine several. They are not limited to the outside of a car, and you do not have to take all four.', 'surface-shield' ) . '</p>' ),
		'faq'                  => array( __( 'FAQ', 'surface-shield' ), surface_shield_starter_faq() ),
		'aftercare'            => array( __( 'Aftercare', 'surface-shield' ), surface_shield_starter_aftercare() ),
		'privacy-policy'       => array( __( 'Privacy Policy', 'surface-shield' ), surface_shield_starter_privacy( $brand ) ),
		'terms-and-conditions' => array( __( 'Terms and Conditions', 'surface-shield' ), surface_shield_starter_terms( $brand ) ),
	);

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing && ( $only_new || 'publish' === $existing->post_status ) ) {
			continue;
		}
		$args = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $page[0],
			'post_content' => $page[1],
		);
		if ( $existing ) {
			$args['ID'] = $existing->ID;
			$id         = wp_update_post( $args );
		} else {
			$id = wp_insert_post( $args );
		}
		if ( 'privacy-policy' === $slug && $id && ! is_wp_error( $id ) ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
	}
}
add_action( 'after_switch_theme', 'surface_shield_create_pages' );

/**
 * A theme that is already active never fires after_switch_theme, so an update
 * that adds a page would link to nothing. Catch up on the next admin load.
 *
 * ponytail: an option holding the version, not a migration runner — the page
 * list is the whole migration.
 */
function surface_shield_update_pages() {
	if ( SURFACE_SHIELD_VERSION === get_option( 'surface_shield_pages' ) ) {
		return;
	}
	surface_shield_create_pages( true );
	surface_shield_seed_posts();
	update_option( 'surface_shield_pages', SURFACE_SHIELD_VERSION );
}
add_action( 'admin_init', 'surface_shield_update_pages' );

/**
 * The site always has a published Privacy Policy, linked in the footer and
 * under every form. Checked on each admin load: when there is none — never
 * created, trashed, or still WordPress's own "Suggested text" draft — the
 * theme's policy is written and published. A draft someone is writing is left
 * alone.
 */
function surface_shield_ensure_privacy() {
	if ( get_privacy_policy_url() ) {
		return;
	}
	$page = get_page_by_path( 'privacy-policy' );
	if ( $page && 'publish' === $page->post_status ) {
		update_option( 'wp_page_for_privacy_policy', $page->ID );
		return;
	}
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => 'privacy-policy',
		'post_title'   => __( 'Privacy Policy', 'surface-shield' ),
		'post_content' => surface_shield_starter_privacy( ucwords( strtolower( surface_shield_brand() ) ) ),
	);
	if ( $page && 'trash' !== $page->post_status ) {
		if ( false === strpos( $page->post_content, 'privacy-policy-tutorial' ) ) {
			return;
		}
		$args['ID'] = $page->ID;
	}
	$id = isset( $args['ID'] ) ? wp_update_post( $args ) : wp_insert_post( $args );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'wp_page_for_privacy_policy', $id );
	}
}
add_action( 'admin_init', 'surface_shield_ensure_privacy' );
add_action( 'after_switch_theme', 'surface_shield_ensure_privacy', 20 );

/**
 * Favicon: the shield mark, until a Site Icon is uploaded under Appearance →
 * Customize → Site Identity (WordPress then prints every size itself).
 */
function surface_shield_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	// ponytail: SVG only; a Site Icon upload adds the PNG sizes iOS and old browsers want.
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/icon.svg' ) . '" type="image/svg+xml">' . "\n";
}
add_action( 'wp_head', 'surface_shield_favicon' );
add_action( 'admin_head', 'surface_shield_favicon' );
add_action( 'login_head', 'surface_shield_favicon' );

/**
 * What on the site is still the theme's demo content, in plain words, with
 * where to change it. Empty once everything is the studio's own.
 *
 * @return array label => edit URL.
 */
function surface_shield_demo_content() {
	$out    = array();
	$fields = array();
	foreach ( surface_shield_studio_fields() as $key => $field ) {
		if ( false === get_theme_mod( 'ss_' . $key, false ) ) {
			$fields[] = $field[0];
		}
	}
	if ( $fields ) {
		/* translators: %s: list of fields */
		$out[ sprintf( __( 'Office details still show placeholders: %s', 'surface-shield' ), implode( ', ', $fields ) ) ] = admin_url( 'customize.php?autofocus[section]=surface_shield_studio' );
	}
	foreach ( array( 'ppf' => surface_shield_products(), 'coating' => surface_shield_coatings() ) as $kind => $items ) {
		$images = array();
		$sheets = array();
		foreach ( $items as $p ) {
			if ( empty( $p['image'] ) ) {
				$images[] = surface_shield_label( $p );
			}
			list( , $sample ) = surface_shield_datasheet( $p, $kind );
			if ( $sample && ! surface_shield_tds( $p['id'] ) ) {
				$sheets[] = surface_shield_label( $p );
			}
		}
		$list = admin_url( 'edit.php?post_type=' . ( 'ppf' === $kind ? 'ss_film' : 'ss_coating' ) );
		if ( $images ) {
			/* translators: %s: product names */
			$out[ sprintf( __( 'Sample images (set a Featured image on the product): %s', 'surface-shield' ), implode( ', ', $images ) ) ] = $list;
		}
		if ( $sheets ) {
			/* translators: %s: product names */
			$out[ sprintf( __( 'Sample data sheet figures (edit "Technical data sheet figures" on the product, or upload a PDF): %s', 'surface-shield' ), implode( ', ', $sheets ) ) ] = $list;
		}
	}
	return $out;
}

/**
 * Tell whoever runs the site what is still demo content, until none is.
 */
function surface_shield_demo_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$items = surface_shield_demo_content();
	if ( ! $items ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Surface Shield: demo content still on the site', 'surface-shield' ) . '</strong></p><ul style="list-style:disc;padding-left:1.5em">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul></div>';
}
add_action( 'admin_notices', 'surface_shield_demo_notice' );

/**
 * Swap WordPress's "Hello world!" for the starter articles, once. The default
 * post is trashed (restorable) only while nobody has edited it; the articles
 * are published only on a blog with nothing else on it.
 */
function surface_shield_seed_posts() {
	if ( get_option( 'ss_posts_seeded' ) ) {
		return;
	}
	update_option( 'ss_posts_seeded', SURFACE_SHIELD_VERSION );

	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && $hello->post_modified_gmt === $hello->post_date_gmt ) {
		wp_trash_post( $hello->ID );
	}
	if ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		return;
	}
	foreach ( surface_shield_starter_posts() as $i => $post ) {
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $post[0],
				'post_excerpt' => $post[1],
				'post_content' => $post[2],
				// A day apart, newest first in the order below.
				'post_date'    => gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - $i * DAY_IN_SECONDS ),
			)
		);
	}
}
add_action( 'after_switch_theme', 'surface_shield_seed_posts' );

/**
 * Starter blog articles: general guidance, true to what the studio offers.
 * array( title, excerpt, content ). Edit or delete them under Posts.
 *
 * @return array
 */
function surface_shield_starter_posts() {
	return array(
		array(
			__( 'PPF or nano-coating: which does your car need?', 'surface-shield' ),
			__( 'A film and a coating do different jobs. Here is how to tell which one your car needs — and when to have both.', 'surface-shield' ),
			<<<HTML
<p>Paint protection film and nano-coatings are often sold as if they were rivals. They are not: they protect against different things, and many cars are best served by both.</p>
<h2>What a film does</h2>
<p>Paint protection film is a physical layer laid over the paint. It takes the stone chips, road debris, light scratches and contaminants that would otherwise reach the clear coat. If something hits the car hard enough to mark it, the film takes the mark instead of the paint.</p>
<h2>What a coating does</h2>
<p>A nano-coating bonds to a surface and changes how it behaves: water beads and runs off, dirt struggles to stick, and the surface is easier to clean and holds its gloss for longer. It does not stop a stone chip — it is microns thin, not a physical barrier.</p>
<h2>When to choose which</h2>
<ul>
<li><strong>Mostly motorway miles, or a car you want to keep perfect:</strong> film on the front end at least — bumper, bonnet, wings and mirrors.</li>
<li><strong>Mostly town driving, and you want easier washing:</strong> a paint coating may be all you need.</li>
<li><strong>Both:</strong> film on the panels the road hits, a coating over the film and the rest of the car. Where the two are compatible, the coating makes the film easier to keep clean.</li>
</ul>
<p>Not sure? Book an inspection and we will look at the car and how you use it before recommending anything.</p>
HTML
		),
		array(
			__( 'How to wash a car with paint protection film', 'surface-shield' ),
			__( 'Seven days to wait, two buckets, one pH-neutral shampoo: the washing routine that keeps a film clear for its whole warranty.', 'surface-shield' ),
			<<<HTML
<p>Film protects the paint, but it still needs washing — and washed the wrong way, it wears faster than it should. This is the routine we recommend to every customer.</p>
<h2>The first week</h2>
<p>Wait at least seven days after fitting before the first wash. The adhesive is still settling, and a pressure washer near a fresh edge can lift it.</p>
<h2>Every wash after that</h2>
<ol>
<li>Rinse the car to take off loose grit before anything touches it.</li>
<li>Use two buckets — one with a pH-neutral shampoo, one with clean water to rinse the mitt.</li>
<li>Wash from the top down with a microfibre mitt, leaving the dirtiest sections for last.</li>
<li>Dry with a clean, soft microfibre towel. Blot rather than drag.</li>
</ol>
<h2>What to avoid</h2>
<ul>
<li>Brush car washes, old or gritty cloths, and abrasive polishes.</li>
<li>Petrol, diesel or solvent cleaners on the film.</li>
<li>Holding a pressure-washer nozzle close to the film's edges.</li>
</ul>
<p>Bird droppings, tree sap and tar should come off as soon as you see them. The longer they sit, the harder they are to remove without marking the surface.</p>
HTML
		),
		array(
			__( 'Matte, clear or colour: choosing a PPF finish', 'surface-shield' ),
			__( 'Every film we fit protects the paint. What changes is how the car looks afterwards — here is how to choose the finish.', 'surface-shield' ),
			<<<HTML
<p>All of our films protect the painted body against chips, scratches and UV. The decision you are really making is about appearance: keep the car looking exactly as it left the factory, or change it.</p>
<h2>Clear</h2>
<p>A clear film is close to invisible once fitted. It is the choice for a car whose paint you love as it is — the protection is there, the look does not change.</p>
<h2>Matte</h2>
<p>A matte film turns a gloss paint into a satin, stealth finish, and protects it at the same time. It is a transformation you can reverse: take the film off and the original gloss paint is underneath.</p>
<h2>Colour</h2>
<p>A colour film changes the colour of the car and protects the paint underneath. It is a way to change the look without a respray, and without losing the original paint.</p>
<h2>Gloss and hydrophobic top coats</h2>
<p>Some films carry a top layer that sheds water and dirt more readily. They cost more, but they stay cleaner between washes and keep their gloss for longer.</p>
<p>Compare all five films side by side on the paint protection film page, or book an inspection and see samples on the car.</p>
HTML
		),
	);
}

/**
 * Starter privacy policy, true to what this theme does. Review before launch.
 *
 * @param string $brand Brand name.
 * @return string
 */
function surface_shield_starter_privacy( $brand ) {
	$b       = esc_html( $brand );
	$contact = surface_shield_page_url( 'contact' );
	$reach   = $contact ? '<a href="' . esc_url( $contact ) . '">' . esc_html__( 'our contact page', 'surface-shield' ) . '</a>' : esc_html__( 'the contact details at the foot of every page', 'surface-shield' );
	return <<<HTML
<p>This policy explains what personal information {$b} collects through this website and when we fit a product to your car, why we collect it, how long we keep it, and the rights you have over it. It is written to meet India&rsquo;s Digital Personal Data Protection Act, 2023.</p>
<h2>Who we are</h2>
<p>{$b} fits paint protection film and nano-coatings. We decide how the information described here is used, and you can reach us about it through {$reach}.</p>
<h2>What we collect</h2>
<h3>When you send a booking request or a message</h3>
<p>Your name, email address, phone number if you give one, your car, the product you are interested in, and anything you write in the message field.</p>
<h3>When we fit a product</h3>
<p>To register your warranty we record your name, email address and phone number, your vehicle details, the product fitted, the area covered, the date of fitting and a warranty reference number.</p>
<h3>When you check a warranty</h3>
<p>The email address or phone number and the reference number you type are used only to find your warranty record. We do not keep them, although, like any website, our server may log the address of the page you requested.</p>
<h2>How we use it</h2>
<ul>
<li>To reply to your enquiry and arrange an inspection, a quote or a fitting.</li>
<li>To register your warranty, show it to you on the warranty check page, and email you your warranty certificate.</li>
<li>To email you once when your warranty is about to end, with what we recommend next.</li>
<li>To handle a warranty claim.</li>
</ul>
<p>We do not send marketing emails, and we do not sell or rent your information to anyone.</p>
<h2>Where it is kept</h2>
<p>Booking requests and messages are delivered to the studio by email; the website does not store them. Warranty records are stored in this website&rsquo;s database, which only the studio can access. Our web hosting and email providers process this information on our behalf and for no other purpose. We will disclose information only where the law requires us to.</p>
<h2>How long we keep it</h2>
<p>Enquiries are kept for as long as we need them to deal with your request. Warranty records are kept for the length of the warranty and for a reasonable period afterwards, so that we can deal with claims and meet our legal and tax obligations; after that they are deleted.</p>
<h2>Cookies and tracking</h2>
<p>This website does not use advertising or analytics tracking, and it sets no cookies for visitors. Its fonts, images and 3D model are served from our own server. If you sign in to the site&rsquo;s administration area, WordPress sets the cookies it needs to keep you signed in.</p>
<h2>Links to other services</h2>
<p>Links to WhatsApp, Instagram, Facebook and YouTube take you to those services, whose own privacy policies apply once you are there.</p>
<h2>Keeping it safe</h2>
<p>The website is served over an encrypted connection, the administration area is protected by passwords, and access to warranty records is limited to the studio.</p>
<h2>Your rights</h2>
<p>You can ask us what personal information we hold about you and how we use it, ask us to correct, complete or update it, or ask us to delete it where we no longer need it. You can withdraw your consent to us using it at any time (this does not affect anything done before), and you can nominate someone to exercise these rights for you. To do any of this, or to raise a complaint, contact us through {$reach}; we will respond as soon as we can. If you are not satisfied with our response, you may complain to the Data Protection Board of India.</p>
<h2>Children</h2>
<p>This website is not directed at children, and we do not knowingly collect information from anyone under 18.</p>
<h2>Changes to this policy</h2>
<p>If we change this policy, we will update this page. The date at the top shows when it last changed.</p>
HTML;
}

/**
 * Starter terms and conditions. Review before launch.
 *
 * @param string $brand Brand name.
 * @return string
 */
function surface_shield_starter_terms( $brand ) {
	$b = esc_html( $brand );
	return <<<HTML
<p>These terms apply to your use of the {$b} website and to requests you send through it. By using the site, you accept them.</p>
<h2>Booking requests</h2>
<p>A request sent through the booking form is an enquiry, not a confirmed appointment. A fitting is booked only once we have confirmed the date, the work and the price with you directly.</p>
<h2>Quotes and work</h2>
<p>The film, the coverage and the price for your car are agreed with you before any work starts. Anything agreed with you at that point takes precedence over the general information on this website.</p>
<h2>Product information</h2>
<p>Descriptions, specifications and images on this website are general guidance. The 3D car illustrates how film is fitted panel by panel; it does not represent your vehicle. Specifications and warranty terms for a particular film are confirmed in writing when you book.</p>
<h2>Using this website</h2>
<p>You are welcome to browse the site and share links to it. Please do not copy its content, design or code for commercial use without our permission, and do not use its forms to send spam or unlawful material.</p>
<h2>Liability</h2>
<p>We work to keep the information on this website accurate, but we cannot guarantee that it is complete or current. Nothing in these terms limits any rights you have by law as a consumer.</p>
<h2>Changes to these terms</h2>
<p>We may update these terms from time to time. The date at the top of this page shows when they last changed.</p>
HTML;
}

/**
 * Starter FAQ. The two product lists are built from the catalogue so they are
 * right on the day the page is created; after that an editor owns the page.
 *
 * @return string
 */
function surface_shield_starter_faq() {
	$list = static function ( $items ) {
		$out = '';
		foreach ( $items as $p ) {
			$out .= '<li><strong>' . esc_html( surface_shield_label( $p ) ) . '</strong> — ' . esc_html( $p['series'] ) . ' — ' . esc_html( surface_shield_warranty_label( $p ) ) . ' warranty</li>';
		}
		return $out;
	};
	$films    = $list( surface_shield_products() );
	$coatings = $list( surface_shield_coatings() );

	return <<<HTML
<h2>What is PPF?</h2>
<p>A protective film applied over vehicle paint to help protect against everyday damage: stone chips, road debris, minor scratches, environmental contaminants and UV exposure.</p>
<h2>Is PPF better than a protection coating?</h2>
<p>They do different jobs. PPF is a physical layer over the paint. A surface protection coating is designed for a particular surface and gives it properties such as gloss, hydrophobic performance, water repellency, stain resistance or easier cleaning, depending on the product. The two can be used together where they are compatible.</p>
<h2>Can PPF be removed?</h2>
<p>Yes. Professionally installed PPF can generally be removed, depending on the condition of the paint underneath.</p>
<h2>Can PPF be installed on a new car?</h2>
<p>Yes. New vehicles are ideal candidates for PPF.</p>
<h2>Can a ceramic coating be applied over PPF?</h2>
<p>Yes, provided the coating is compatible with the film.</p>
<h2>Does PPF prevent stone chips?</h2>
<p>PPF helps protect against stone chips and road debris, but no film can guarantee protection against every impact.</p>
<h2>Which Surface Shield Automotive PPF should I choose?</h2>
<ul>{$films}</ul>
<h2>Which surface protection coating should I choose?</h2>
<ul>{$coatings}</ul>
<h2>Are the surface protection coatings only for cars?</h2>
<p>No. The range is designed for suitable paint, glass, fabric and metal surfaces and is not limited to the outside of a car. Depending on the product, the coatings can also be used on suitable vehicle interiors and other compatible objects and surfaces.</p>
<h2>Can I protect more than one surface?</h2>
<p>Yes. You can take a single coating or combine several — paint, glass, fabric and metal — according to what you need. You do not have to take all four.</p>
HTML;
}

/**
 * Starter aftercare page.
 *
 * @return string
 */
function surface_shield_starter_aftercare() {
	return <<<HTML
<p>Protected surfaces still need washing. These are the habits that keep a film or a coating performing for its full warranty.</p>
<h2>Recommended</h2>
<ul>
<li>Use a pH-neutral car shampoo.</li>
<li>Use clean microfiber towels.</li>
<li>Wash regularly.</li>
<li>Remove contaminants promptly.</li>
<li>Follow the maintenance schedule for your product.</li>
</ul>
<h2>Avoid</h2>
<ul>
<li>Harsh chemicals.</li>
<li>Abrasive polishing.</li>
<li>Aggressive scrubbing.</li>
<li>Damaged or gritty microfiber towels.</li>
<li>Cleaning products that are not approved for the film or coating.</li>
</ul>
HTML;
}

/* -------------------------------------------------------------- template bits */

/**
 * Menu shown when no menu has been assigned to the primary location yet: the
 * two product pages first, then the pages a customer asks for next.
 */
function surface_shield_fallback_menu() {
	$pages = array(
		'car-ppf-variants'            => __( 'Paint Protection Film', 'surface-shield' ),
		'surface-protection-coatings' => __( 'Nano-Coatings', 'surface-shield' ),
		'faq'                         => __( 'FAQ', 'surface-shield' ),
		'warranty-check'              => __( 'Warranty', 'surface-shield' ),
		'blog'                        => __( 'Blog', 'surface-shield' ),
		'contact'                     => __( 'Contact', 'surface-shield' ),
	);
	$items = array();
	foreach ( $pages as $slug => $label ) {
		$url = surface_shield_page_url( $slug );
		if ( ! $url ) {
			continue;
		}
		// An article or a post archive is still "in" the blog.
		$here    = is_page( $slug ) || ( 'blog' === $slug && ( is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author() ) );
		$items[] = sprintf(
			'<li><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $url ),
			$here ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	echo '<ul>' . implode( '', $items ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Primary menu, or the fallback.
 */
function surface_shield_menu() {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'depth'          => 1,
			'fallback_cb'    => 'surface_shield_fallback_menu',
		)
	);
}

/**
 * Studio details as a definition list, or nothing.
 *
 * @param string $class Extra class.
 */
function surface_shield_studio_details( $class = '' ) {
	$s = surface_shield_studio();
	if ( ! $s ) {
		return;
	}
	echo '<dl class="ss-details ' . esc_attr( $class ) . '">';
	if ( isset( $s['email'] ) ) {
		printf( '<div><dt>%1$s</dt><dd><a href="mailto:%2$s">%3$s</a></dd></div>', esc_html( surface_shield_text( 'det_email' ) ), esc_attr( antispambot( $s['email'] ) ), esc_html( antispambot( $s['email'] ) ) );
	}
	if ( isset( $s['phone'] ) ) {
		printf( '<div><dt>%1$s</dt><dd><a href="tel:%2$s">%3$s</a></dd></div>', esc_html( surface_shield_text( 'det_phone' ) ), esc_attr( preg_replace( '/[^\d+]/', '', $s['phone'] ) ), esc_html( $s['phone'] ) );
	}
	if ( isset( $s['address'] ) ) {
		printf( '<div><dt>%1$s</dt><dd>%2$s</dd></div>', esc_html( surface_shield_text( 'det_studio' ) ), nl2br( esc_html( $s['address'] ) ) );
	}
	if ( isset( $s['hours'] ) ) {
		printf( '<div><dt>%1$s</dt><dd>%2$s</dd></div>', esc_html( surface_shield_text( 'det_hours' ) ), nl2br( esc_html( $s['hours'] ) ) );
	}
	if ( isset( $s['cities'] ) ) {
		printf( '<div><dt>%1$s</dt><dd>%2$s</dd></div>', esc_html( surface_shield_text( 'det_cities' ) ), nl2br( esc_html( $s['cities'] ) ) );
	}
	$social = array();
	if ( isset( $s['whatsapp'] ) ) {
		$social['WhatsApp'] = 'https://wa.me/' . preg_replace( '/\D/', '', $s['whatsapp'] );
	}
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube' ) as $key => $label ) {
		if ( isset( $s[ $key ] ) ) {
			$social[ $label ] = $s[ $key ];
		}
	}
	if ( $social ) {
		echo '<div><dt>' . esc_html( surface_shield_text( 'det_social' ) ) . '</dt><dd><ul class="ss-social">';
		foreach ( $social as $label => $url ) {
			printf( '<li><a href="%1$s" target="_blank" rel="noopener">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
		}
		echo '</ul></dd></div>';
	}
	echo '</dl>';
}

/**
 * One product placard. The stage drives its visibility as you scroll.
 *
 * @param array $p Product.
 * @param int   $i Index.
 */
function surface_shield_class( $p, $i ) {
	$specs = isset( $p['specs'] ) && is_array( $p['specs'] ) ? $p['specs'] : array();
	// Break the last word of the name onto its own line, as the JS build does.
	$name = preg_replace( '/ (?=[^ ]+$)/', '<br>', esc_html( $p['name'] ) );
	?>
	<article class="ss-class" data-i="<?php echo (int) $i; ?>" style="--accent:<?php echo esc_attr( $p['accent'] ); ?>" aria-labelledby="ss-name-<?php echo esc_attr( $p['id'] ); ?>">
		<h2 class="ss-class__name" id="ss-name-<?php echo esc_attr( $p['id'] ); ?>"><?php echo wp_kses( $name, array( 'br' => array() ) ); ?></h2>
		<p class="ss-class__series"><i></i><?php echo esc_html( $p['series'] ); ?></p>
		<p class="ss-class__blurb"><?php echo esc_html( $p['blurb'] ); ?></p>
		<dl class="ss-class__specs">
			<?php foreach ( $specs as $s ) : ?>
				<div><dt><?php echo esc_html( $s['label'] ); ?></dt><dd><b><?php echo esc_html( $s['value'] ); ?></b> <?php echo esc_html( $s['unit'] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
		<p class="ss-class__ref"><?php echo esc_html( $p['code'] ); ?></p>
	</article>
	<?php
}

/**
 * The 3D example a product page can carry: one canvas playing the whole
 * catalogue — the car wearing each film, or a sample of each coated surface —
 * with the name of whatever is on screen under it. shield.js drives it.
 *
 * No template calls this: the product pages are cards only. Call it from one
 * of them (and let surface_shield_assets() enqueue the script there again) to
 * put the example back.
 *
 * @param array  $items Products or coatings, in the order the example cycles.
 * @param string $mode  'ppf' for the car, 'coatings' for the surface sample.
 * @param string $title Section heading.
 * @param string $note  The line under it.
 */
function surface_shield_demo( $items, $mode, $title, $note ) {
	if ( ! $items ) {
		return;
	}
	$first = $items[0];
	?>
	<section class="ss-panel ss-demo" aria-labelledby="ss-demo-h" style="--ss-accent:<?php echo esc_attr( $first['accent'] ); ?>">
		<h2 id="ss-demo-h"><?php echo esc_html( $title ); ?></h2>
		<p class="ss-demo__note"><?php echo esc_html( $note ); ?></p>
		<figure class="ss-demo__fig">
			<canvas class="ss-demo__canvas" id="ss-demo" data-ss-demo="<?php echo esc_attr( $mode ); ?>" aria-hidden="true"></canvas>
			<figcaption class="ss-demo__cap">
				<p class="ss-demo__name" data-ss-demo-name><?php echo esc_html( $first['name'] ); ?></p>
				<p class="ss-demo__series" data-ss-demo-series><?php echo esc_html( $first['series'] ); ?></p>
			</figcaption>
			<ol class="ss-demo__legend">
				<?php foreach ( $items as $i => $item ) : ?>
					<li data-ss-demo-i="<?php echo (int) $i; ?>" class="<?php echo 0 === $i ? 'is-on' : ''; ?>"><?php echo esc_html( surface_shield_label( $item ) ); ?></li>
				<?php endforeach; ?>
			</ol>
		</figure>
	</section>
	<?php
}

/**
 * The product name as it is written in prose — "CeramicX", not "Ceramicx".
 * products.json carries the wordmark in caps for the stage placards, so the
 * cased spelling is a field of its own.
 *
 * @param array $p Product.
 * @return string
 */
function surface_shield_label( $p ) {
	return ! empty( $p['label'] ) ? $p['label'] : ucwords( strtolower( $p['name'] ) );
}

/**
 * "5 years", "1 year", or '' when the product carries no warranty figure.
 *
 * @param array $p Product.
 * @return string
 */
function surface_shield_warranty_label( $p ) {
	$years = isset( $p['warranty'] ) ? (int) $p['warranty'] : 0;
	if ( $years < 1 ) {
		return '';
	}
	/* translators: %d: warranty length in years */
	return sprintf( _n( '%d year', '%d years', $years, 'surface-shield' ), $years );
}

/**
 * One product card. Same card for both catalogues — a car film says what it
 * is ideal for and what it finishes like, a coating says which surfaces it
 * suits — so the two product pages stay consistent without a second template.
 *
 * @param array  $p    Product.
 * @param string $kind 'ppf' or 'coating'.
 */
function surface_shield_card( $p, $kind ) {
	$ppf      = 'ppf' === $kind;
	$name     = ucwords( strtolower( surface_shield_brand() ) ) . ' ' . surface_shield_label( $p );
	$tds      = surface_shield_tds( $p['id'] );
	$warranty = surface_shield_warranty_label( $p );
	$benefits = isset( $p['benefits'] ) ? (array) $p['benefits'] : array();
	$suits    = $ppf
		? array_filter( array( isset( $p['ideal'] ) ? $p['ideal'] : '' ) )
		: ( isset( $p['suitable'] ) ? (array) $p['suitable'] : array() );
	?>
	<article class="ss-card" id="ss-<?php echo esc_attr( $p['id'] ); ?>" style="--accent:<?php echo esc_attr( $p['accent'] ); ?>" aria-labelledby="ss-card-<?php echo esc_attr( $p['id'] ); ?>">
		<div class="ss-card__main">
		<img class="ss-card__image" src="<?php echo ! empty( $p['image'] ) ? esc_url( $p['image'] ) : esc_attr( surface_shield_sample_image( $p, $kind ) ); ?>" alt="<?php echo esc_attr( $name . ' - ' . $p['series'] ); ?>" width="800" height="450" loading="lazy">
		<header class="ss-card__head">
			<p class="ss-card__code"><?php echo esc_html( $p['code'] ); ?></p>
			<h2 class="ss-card__name" id="ss-card-<?php echo esc_attr( $p['id'] ); ?>"><?php echo esc_html( $name ); ?></h2>
			<p class="ss-card__type"><i></i><?php
				echo esc_html(
					$ppf
						/* translators: %s: the film's variant type, e.g. "Matte PPF" */
						? $p['series']
						/* translators: %s: the surface the coating protects, e.g. "Glass" */
						: sprintf( __( '%s protection', 'surface-shield' ), $p['series'] )
				);
			?></p>
		</header>

		<p class="ss-card__blurb"><?php echo esc_html( $p['blurb'] ); ?></p>

		<?php if ( $ppf && ! empty( $p['appearance'] ) ) : ?>
			<p class="ss-card__finish"><span><?php echo esc_html( surface_shield_text( 'finish_label' ) ); ?></span><?php echo esc_html( $p['appearance'] ); ?></p>
		<?php endif; ?>

		</div>

		<div class="ss-card__cols">
			<section class="ss-card__block">
				<h3><?php echo esc_html( surface_shield_text( 'benefits_title' ) ); ?></h3>
				<ul>
					<?php foreach ( $benefits as $b ) : ?>
						<li><?php echo esc_html( $b ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
			<section class="ss-card__block">
				<h3><?php echo esc_html( surface_shield_text( $ppf ? 'ideal_title' : 'suitable_title' ) ); ?></h3>
				<ul>
					<?php foreach ( $suits as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		</div>

		<footer class="ss-card__foot">
			<?php if ( $warranty ) : ?>
				<p class="ss-card__warranty"><b><?php echo esc_html( (int) $p['warranty'] ); ?></b><span><?php echo esc_html( _n( 'year warranty', 'years warranty', (int) $p['warranty'], 'surface-shield' ) ); ?></span></p>
			<?php endif; ?>
			<div class="ss-card__do">
				<a class="ss-btn" href="<?php echo esc_url( surface_shield_book_url( $p['id'] ) ); ?>"><?php echo esc_html( surface_shield_text( $ppf ? 'quote_cta' : 'coat_cta' ) ); ?></a>
				<?php if ( $tds ) : ?>
					<a class="ss-link ss-card__tds" href="<?php echo esc_url( $tds ); ?>" download><?php echo esc_html( surface_shield_text( 'tds_label' ) ); ?></a>
				<?php else : ?>
					<a class="ss-link ss-card__tds" href="<?php echo esc_url( surface_shield_tds_page( $p['id'] ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( surface_shield_text( 'tds_label' ) ); ?></a>
				<?php endif; ?>
			</div>
		</footer>
	</article>
	<?php
}

/**
 * The compare strip at the foot of a product page: every product on one line,
 * what it is for, and how long it is warranted.
 *
 * @param array  $items Products.
 * @param string $title Section heading.
 */
function surface_shield_compare( $items, $title ) {
	if ( ! $items ) {
		return;
	}
	?>
	<section class="ss-compare" id="compare" aria-labelledby="ss-compare-title">
		<h2 id="ss-compare-title"><?php echo esc_html( $title ); ?></h2>
		<ul class="ss-compare__list">
			<?php foreach ( $items as $p ) : ?>
				<li style="--accent:<?php echo esc_attr( $p['accent'] ); ?>">
					<a href="#ss-<?php echo esc_attr( $p['id'] ); ?>">
						<b><?php echo esc_html( surface_shield_label( $p ) ); ?></b>
						<span><?php echo esc_html( isset( $p['compare'] ) ? $p['compare'] : $p['series'] ); ?></span>
						<em><?php echo esc_html( surface_shield_warranty_label( $p ) ); ?></em>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
}

/**
 * A request form: 'book' (a fitting) or 'contact' (a message).
 *
 * @param string $kind 'book' or 'contact'.
 */
function surface_shield_form( $kind ) {
	$book = 'book' === $kind;
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only status flag.
	$state    = isset( $_GET['ss'] ) ? sanitize_key( wp_unslash( $_GET['ss'] ) ) : '';
	$messages = array(
		'sent'    => $book ? __( 'Request received. We will reply by email to arrange your fitting.', 'surface-shield' ) : __( 'Message received. We will reply by email.', 'surface-shield' ),
		'invalid' => $book ? __( 'Add your name, a valid email address and your car, then send the request again.', 'surface-shield' ) : __( 'Add your name, a valid email address and a message, then send it again.', 'surface-shield' ),
		'failed'  => __( 'That could not be sent just now. Please try again in a few minutes.', 'surface-shield' ),
	);
	$p = $book ? 'ss-b-' : 'ss-c-';
	// A product card's button arrives with ?product=<id>: have it selected.
	$pick = isset( $_GET['product'] ) ? sanitize_key( wp_unslash( $_GET['product'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<form class="ss-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="<?php echo $book ? 'ss_book' : 'ss_contact'; ?>">
		<?php wp_nonce_field( 'ss_request', 'ss_nonce' ); ?>

		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="ss-form__status is-<?php echo esc_attr( $state ); ?>" role="status"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>

		<p class="ss-field">
			<label for="<?php echo esc_attr( $p ); ?>name"><?php echo esc_html( surface_shield_text( 'form_name' ) ); ?></label>
			<input id="<?php echo esc_attr( $p ); ?>name" name="ss_name" type="text" autocomplete="name" required>
		</p>
		<p class="ss-field">
			<label for="<?php echo esc_attr( $p ); ?>email"><?php echo esc_html( surface_shield_text( 'form_email' ) ); ?></label>
			<input id="<?php echo esc_attr( $p ); ?>email" name="ss_email" type="email" autocomplete="email" required>
		</p>
		<p class="ss-field">
			<label for="<?php echo esc_attr( $p ); ?>phone"><?php echo esc_html( surface_shield_text( 'form_phone' ) ); ?> <span><?php echo esc_html( surface_shield_text( 'form_optional' ) ); ?></span></label>
			<input id="<?php echo esc_attr( $p ); ?>phone" name="ss_phone" type="tel" autocomplete="tel">
		</p>
		<?php if ( $book ) : ?>
			<p class="ss-field">
				<label for="ss-b-car"><?php echo esc_html( surface_shield_text( 'form_car' ) ); ?></label>
				<input id="ss-b-car" name="ss_car" type="text" placeholder="<?php echo esc_attr( surface_shield_text( 'form_car_hint' ) ); ?>" required>
			</p>
			<p class="ss-field ss-field--wide">
				<label for="ss-b-film"><?php echo esc_html( surface_shield_text( 'form_product' ) ); ?></label>
				<select id="ss-b-film" name="ss_film">
					<option value=""><?php echo esc_html( surface_shield_text( 'form_unsure' ) ); ?></option>
					<optgroup label="<?php echo esc_attr( surface_shield_text( 'foot_films' ) ); ?>">
						<?php foreach ( surface_shield_products() as $product ) : ?>
							<option value="<?php echo esc_attr( $product['id'] ); ?>"<?php echo $pick === $product['id'] ? ' selected' : ''; ?>><?php echo esc_html( surface_shield_label( $product ) . ' — ' . $product['series'] ); ?></option>
						<?php endforeach; ?>
					</optgroup>
					<optgroup label="<?php echo esc_attr( surface_shield_text( 'foot_coatings' ) ); ?>">
						<?php foreach ( surface_shield_coatings() as $product ) : ?>
							<option value="<?php echo esc_attr( $product['id'] ); ?>"<?php echo $pick === $product['id'] ? ' selected' : ''; ?>><?php echo esc_html( surface_shield_label( $product ) . ' — ' . $product['series'] ); ?></option>
						<?php endforeach; ?>
						<option value="complete"<?php echo 'complete' === $pick ? ' selected' : ''; ?>><?php echo esc_html( surface_shield_text( 'form_complete' ) ); ?></option>
					</optgroup>
				</select>
			</p>
			<p class="ss-field ss-field--wide">
				<label for="ss-b-notes"><?php echo esc_html( surface_shield_text( 'form_notes' ) ); ?> <span><?php echo esc_html( surface_shield_text( 'form_optional' ) ); ?></span></label>
				<textarea id="ss-b-notes" name="ss_notes" rows="3"></textarea>
			</p>
		<?php else : ?>
			<p class="ss-field">
				<label for="ss-c-car"><?php echo esc_html( surface_shield_text( 'form_car' ) ); ?> <span><?php echo esc_html( surface_shield_text( 'form_optional' ) ); ?></span></label>
				<input id="ss-c-car" name="ss_car" type="text" placeholder="<?php echo esc_attr( surface_shield_text( 'form_car_hint' ) ); ?>">
			</p>
			<p class="ss-field ss-field--wide">
				<label for="ss-c-notes"><?php echo esc_html( surface_shield_text( 'form_message' ) ); ?></label>
				<textarea id="ss-c-notes" name="ss_notes" rows="5" required></textarea>
			</p>
		<?php endif; ?>
		<p class="ss-hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $p ); ?>website">Website</label>
			<input id="<?php echo esc_attr( $p ); ?>website" name="ss_website" type="text" tabindex="-1" autocomplete="off">
		</p>
		<p class="ss-form__send">
			<button class="ss-btn ss-btn--lg" type="submit"><?php echo esc_html( surface_shield_text( $book ? 'form_send_book' : 'form_send_msg' ) ); ?></button>
		</p>
		<?php if ( get_privacy_policy_url() ) : ?>
			<p class="ss-form__privacy"><?php echo esc_html( surface_shield_text( 'form_privacy' ) ); ?> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php echo esc_html( surface_shield_text( 'form_privacy_link' ) ); ?></a></p>
		<?php endif; ?>
	</form>
	<?php
}

/**
 * The booking section: intro beside the entry card.
 *
 * @param string $title Heading.
 * @param string $intro Intro HTML (already safe) or empty for the default.
 * @param string $tag   Heading tag.
 */
function surface_shield_booking( $title = '', $intro = '', $tag = 'h2' ) {
	$title = $title ? $title : surface_shield_text( 'book_title' );
	?>
	<section class="ss-book" id="book" aria-labelledby="ss-book-title">
		<div class="ss-book__intro">
			<<?php echo esc_attr( $tag ); ?> id="ss-book-title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php if ( $intro ) : ?>
				<div class="ss-book__lede"><?php echo wp_kses_post( $intro ); ?></div>
			<?php else : ?>
				<p class="ss-book__lede"><?php echo esc_html( surface_shield_text( 'book_text' ) ); ?></p>
			<?php endif; ?>
			<?php surface_shield_studio_details( 'ss-details--dark' ); ?>
		</div>
		<?php surface_shield_form( 'book' ); ?>
	</section>
	<?php
}

/**
 * A printable warranty certificate: no theme header or footer. The layout is
 * certificate.php; "Download as PDF" is the browser's own print-to-PDF.
 *
 * ponytail: no PDF library. Add real PDF generation only if this stops being
 * enough — e.g. certificates need to be emailed out automatically.
 *
 * @param array $result From surface_shield_warranty_lookup().
 */
function surface_shield_warranty_certificate( $result ) {
	require get_template_directory() . '/certificate.php';
}

/* ------------------------------------------------------------------ blog */

/**
 * "4 min read", from the post's word count.
 *
 * @param int|WP_Post|null $post Post, or the current one.
 * @return string
 */
function surface_shield_read_time( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post ) ) );
	$mins  = max( 1, (int) round( $words / 220 ) );
	/* translators: %d: minutes to read the post */
	return sprintf( _n( '%d min read', '%d min read', $mins, 'surface-shield' ), $mins );
}

/**
 * A list of posts as rows on hairlines, with pagination: the blog page and
 * every post archive (category, tag, date, author) share it.
 *
 * @param WP_Query $query Posts to list.
 */
function surface_shield_post_rows( $query ) {
	if ( ! $query->have_posts() ) {
		echo '<p class="ss-blog__empty">' . esc_html__( 'No articles yet. New posts appear here as soon as they are published.', 'surface-shield' ) . '</p>';
		return;
	}
	?>
	<div class="ss-blog__list">
		<ol class="ss-posts">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				?>
				<li <?php post_class( 'ss-post' ); ?>>
					<p class="ss-post__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<span aria-hidden="true">·</span>
						<?php echo esc_html( surface_shield_read_time() ); ?>
					</p>
					<h2 class="ss-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="ss-post__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
					<span class="ss-link ss-post__more" aria-hidden="true"><?php esc_html_e( 'Read the article', 'surface-shield' ); ?></span>
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium_large', array( 'class' => 'ss-post__image', 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<?php endif; ?>
				</li>
			<?php endwhile; ?>
		</ol>
		<?php
		$links = paginate_links(
			array(
				'total'     => $query->max_num_pages,
				'current'   => max( 1, (int) $query->get( 'paged' ) ),
				'prev_text' => __( 'Newer', 'surface-shield' ),
				'next_text' => __( 'Older', 'surface-shield' ),
			)
		);
		if ( $links ) {
			echo '<nav class="ss-pages" aria-label="' . esc_attr__( 'More articles', 'surface-shield' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput -- paginate_links() escapes its own output.
		}
		?>
	</div>
	<?php
	wp_reset_postdata();
}

/* --------------------------------------------------------------- requests */

/**
 * Handle a booking request or a contact message: validate, email the studio,
 * bounce back with a status.
 *
 * ponytail: wp_mail to the studio address, no stored entries. Add a CPT or a
 * forms plugin the day requests need tracking in wp-admin.
 */
function surface_shield_request() {
	$book = current_action() === 'admin_post_ss_book' || current_action() === 'admin_post_nopriv_ss_book';
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'ss', strtok( $back, '#' ) );
	$go   = static function ( $state ) use ( $back, $book ) {
		wp_safe_redirect( add_query_arg( 'ss', $state, $back ) . ( $book ? '#book' : '#contact' ) );
		exit;
	};

	$nonce = isset( $_POST['ss_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ss_request' ) ) {
		$go( 'invalid' );
	}
	// Honeypot: bots fill every field; pretend it worked.
	if ( ! empty( $_POST['ss_website'] ) ) {
		$go( 'sent' );
	}

	$field = static function ( $key, $multiline = false ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput,WordPress.Security.NonceVerification.Missing
		return $multiline ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	};
	$name  = $field( 'ss_name' );
	$email = sanitize_email( $field( 'ss_email' ) );
	$phone = $field( 'ss_phone' );
	$car   = $field( 'ss_car' );
	$notes = $field( 'ss_notes', true );

	if ( '' === $name || ! is_email( $email ) || ( $book ? '' === $car : '' === $notes ) ) {
		$go( 'invalid' );
	}

	$lines = array(
		__( 'Name', 'surface-shield' ) . ': ' . $name,
		__( 'Email', 'surface-shield' ) . ': ' . $email,
		__( 'Phone', 'surface-shield' ) . ': ' . ( $phone ? $phone : '—' ),
		__( 'Car', 'surface-shield' ) . ': ' . ( $car ? $car : '—' ),
	);
	if ( $book ) {
		$names             = wp_list_pluck( array_merge( surface_shield_products(), surface_shield_coatings() ), 'label', 'id' );
		$names['complete'] = __( 'Complete surface protection', 'surface-shield' );
		$picked            = $field( 'ss_film' );
		$lines[]           = __( 'Product', 'surface-shield' ) . ': ' . ( isset( $names[ $picked ] ) ? $names[ $picked ] : __( 'Not sure yet', 'surface-shield' ) );
	}
	$lines[] = '';
	$lines[] = $notes;

	$studio = surface_shield_studio();
	$to     = isset( $studio['email'] ) ? $studio['email'] : get_option( 'admin_email' );
	/* translators: %s: the customer's car or name */
	$subject = $book ? sprintf( __( 'Fitting request: %s', 'surface-shield' ), $car ) : sprintf( __( 'Message from %s', 'surface-shield' ), $name );

	$sent = wp_mail( $to, $subject, implode( "\n", $lines ), array( 'Reply-To: ' . $email ) ); // is_email() above keeps header injection out.

	$go( $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_nopriv_ss_book', 'surface_shield_request' );
add_action( 'admin_post_ss_book', 'surface_shield_request' );
add_action( 'admin_post_nopriv_ss_contact', 'surface_shield_request' );
add_action( 'admin_post_ss_contact', 'surface_shield_request' );

/* ---------------------------------------------------------- local business */

/**
 * LocalBusiness structured data on the home and contact pages, so Google can
 * show the studio's address, phone and hours. Built from the same Customizer
 * studio details the contact page prints, so the two never disagree.
 */
function surface_shield_local_business_schema() {
	if ( ! is_front_page() && ! is_page( 'contact' ) ) {
		return;
	}
	$s    = surface_shield_studio();
	$home = home_url( '/' );
	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => 'AutomotiveBusiness',
		'@id'      => $home . '#studio',
		'name'     => get_bloginfo( 'name' ),
		'url'      => $home,
		'logo'     => get_template_directory_uri() . '/assets/icon.svg',
	);
	if ( isset( $s['phone'] ) ) {
		$data['telephone'] = preg_replace( '/[^\d+]/', '', $s['phone'] );
	}
	if ( isset( $s['email'] ) ) {
		$data['email'] = $s['email'];
	}
	if ( isset( $s['address'] ) ) {
		// "street, ..., locality, Region 560064" -> PostalAddress; anything else stays one line.
		$parts   = array_map( 'trim', explode( ',', str_replace( "\n", ', ', $s['address'] ) ) );
		$address = array( '@type' => 'PostalAddress', 'addressCountry' => 'IN' );
		if ( count( $parts ) >= 3 && preg_match( '/^(.+?)\s+(\d{6})$/u', end( $parts ), $m ) ) {
			array_pop( $parts );
			$address['addressRegion']   = $m[1];
			$address['postalCode']      = $m[2];
			$address['addressLocality'] = array_pop( $parts );
		}
		$address['streetAddress'] = implode( ', ', $parts );
		$data['address']          = $address;
	}
	if ( isset( $s['hours'] ) && preg_match( '/Mon\s*[–-]\s*Sat,?\s*(\d{1,2}:\d{2})\s*[–-]\s*(\d{1,2}:\d{2})/u', $s['hours'], $m ) ) {
		$data['openingHoursSpecification'] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
			'opens'     => $m[1],
			'closes'    => $m[2],
		);
	}
	if ( isset( $s['cities'] ) ) {
		$data['areaServed'] = array_values( array_filter( array_map( 'trim', explode( ',', $s['cities'] ) ) ) );
	}
	$same = array();
	foreach ( array( 'instagram', 'facebook', 'youtube' ) as $key ) {
		// The Customizer defaults are the bare network homepages; only real profiles count.
		if ( isset( $s[ $key ] ) && wp_parse_url( $s[ $key ], PHP_URL_PATH ) && '/' !== wp_parse_url( $s[ $key ], PHP_URL_PATH ) ) {
			$same[] = $s[ $key ];
		}
	}
	if ( $same ) {
		$data['sameAs'] = $same;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'surface_shield_local_business_schema' );
