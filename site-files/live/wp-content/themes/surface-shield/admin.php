<?php
/**
 * Everything this site is edited with: the product edit screens, the
 * Customizer sections for the writing, the studio, the data sheets and the 3D
 * stage, the warranty desk where installations are entered, and the one-time
 * seeding that turns products.json into real posts.
 *
 * The shapes all of this edits live in functions.php —
 * surface_shield_fields() for a product, surface_shield_copy() for the
 * writing — so adding a field or a line of copy never means touching the
 * screens below.
 *
 * @package surface-shield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------- product edit */

/**
 * The fields box on a product, generated from surface_shield_fields().
 */
function surface_shield_meta_boxes() {
	foreach ( array_keys( surface_shield_types() ) as $type ) {
		add_meta_box(
			'surface_shield_fields',
			__( 'Product details', 'surface-shield' ),
			'surface_shield_meta_box',
			$type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'surface_shield_meta_boxes' );

/**
 * One field row.
 *
 * @param string $key   Field key.
 * @param array  $field array( type, label, help, default ).
 * @param string $value Stored value.
 */
function surface_shield_field( $key, $field, $value ) {
	list( $type, $label, $help ) = $field;
	$id   = 'ss-field-' . $key;
	$name = 'ss_field[' . $key . ']';
	?>
	<p class="ss-admin__field">
		<label for="<?php echo esc_attr( $id ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label>
		<?php if ( 'textarea' === $type || 'lines' === $type ) : ?>
			<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="<?php echo 'lines' === $type ? 5 : 3; ?>" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
		<?php elseif ( 'range' === $type ) : ?>
			<span class="ss-admin__range">
				<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="range" min="0" max="100" step="1" value="<?php echo esc_attr( $value ); ?>" oninput="this.nextElementSibling.value = this.value">
				<output><?php echo esc_html( $value ); ?></output>
			</span>
		<?php elseif ( 'colour' === $type ) : ?>
			<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="text" value="<?php echo esc_attr( $value ); ?>" class="regular-text" placeholder="#b00d18" pattern="#?[0-9a-fA-F]{3,8}">
		<?php elseif ( 'number' === $type ) : ?>
			<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="number" min="0" max="99" step="1" value="<?php echo esc_attr( $value ); ?>" class="small-text">
		<?php else : ?>
			<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="text" value="<?php echo esc_attr( $value ); ?>" class="large-text">
		<?php endif; ?>
		<?php if ( $help ) : ?>
			<span class="description"><?php echo esc_html( $help ); ?></span>
		<?php endif; ?>
	</p>
	<?php
}

/**
 * The product edit screen's own box.
 *
 * @param WP_Post $post Product.
 */
function surface_shield_meta_box( $post ) {
	wp_nonce_field( 'ss_product_save', 'ss_product_nonce' );
	?>
	<style>
		.ss-admin__field { margin: 0 0 1.4em; }
		.ss-admin__field label { display: block; margin-bottom: 0.3em; }
		.ss-admin__field .description { display: block; margin-top: 0.3em; }
		.ss-admin__range { display: flex; align-items: center; gap: 0.6em; max-width: 24em; }
		.ss-admin__range input { flex: 1; }
		.ss-admin__range output { min-width: 3ch; font-variant-numeric: tabular-nums; }
	</style>
	<p class="description">
		<?php esc_html_e( 'The title is the product name as it is written in prose; the stage and the cards show it in capitals. The slug is what the page anchor and the booking form use.', 'surface-shield' ); ?>
	</p>
	<?php
	foreach ( surface_shield_fields( $post->post_type ) as $key => $field ) {
		$value = get_post_meta( $post->ID, '_ss_' . $key, true );
		if ( '' === $value || null === $value ) {
			$value = $field[3];
		}
		surface_shield_field( $key, $field, (string) $value );
	}
}

/**
 * Save a product's fields, sanitised by the type each field declares.
 *
 * @param int     $post_id Post id.
 * @param WP_Post $post    Post.
 */
function surface_shield_save_product( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	$nonce = isset( $_POST['ss_product_nonce'] ) ? sanitize_key( wp_unslash( $_POST['ss_product_nonce'] ) ) : '';
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'ss_product_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$types = surface_shield_types();
	if ( ! isset( $types[ $post->post_type ] ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.
	$sent = isset( $_POST['ss_field'] ) ? (array) wp_unslash( $_POST['ss_field'] ) : array();

	foreach ( surface_shield_fields( $post->post_type ) as $key => $field ) {
		$raw = isset( $sent[ $key ] ) ? $sent[ $key ] : '';
		switch ( $field[0] ) {
			case 'textarea':
			case 'lines':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'number':
			case 'range':
				$value = (string) max( 0, min( 'range' === $field[0] ? 100 : 99, (int) $raw ) );
				break;
			case 'colour':
				$colour = sanitize_hex_color( '' === trim( $raw ) ? '' : '#' . ltrim( trim( $raw ), '#' ) );
				$value  = $colour ? $colour : '';
				break;
			default:
				$value = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_ss_' . $key, $value );
	}
}
add_action( 'save_post', 'surface_shield_save_product', 10, 2 );

/**
 * Product lists: show the reference and what each one is for, so the two
 * ranges read like the catalogue they are.
 *
 * @param array  $columns Columns.
 * @param string $type    Post type.
 * @return array
 */
function surface_shield_columns( $columns, $type ) {
	$types = surface_shield_types();
	if ( ! isset( $types[ $type ] ) ) {
		return $columns;
	}
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['ss_code']   = __( 'Reference', 'surface-shield' );
			$out['ss_series'] = __( 'Type', 'surface-shield' );
		}
	}
	return $out;
}

/**
 * Fill the product list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post id.
 */
function surface_shield_column( $column, $post_id ) {
	$types = surface_shield_types();
	if ( ! isset( $types[ get_post_type( $post_id ) ] ) ) {
		return;
	}
	if ( 'ss_code' === $column || 'ss_series' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_ss_' . substr( $column, 3 ), true ) );
	}
}
add_filter( 'manage_posts_columns', 'surface_shield_columns', 10, 2 );
add_action( 'manage_posts_custom_column', 'surface_shield_column', 10, 2 );

/* ----------------------------------------------------------- installations */

/**
 * Write an installation's fields — the warranty desk and its import share it.
 *
 * @param int    $post_id   Installation post id.
 * @param string $reference Reference number.
 * @param array  $f         email, phone, product, fit_date, reg_no, colour, model, coverage, place, remark.
 */
function surface_shield_install_meta( $post_id, $reference, $f ) {
	update_post_meta( $post_id, '_ss_email', sanitize_email( $f['email'] ) );
	update_post_meta( $post_id, '_ss_phone', surface_shield_phone( $f['phone'] ) );
	update_post_meta( $post_id, '_ss_reference', sanitize_text_field( $reference ) );
	update_post_meta( $post_id, '_ss_product', sanitize_key( $f['product'] ) );
	update_post_meta( $post_id, '_ss_fit_date', sanitize_text_field( $f['fit_date'] ) );
	$vehicle = array();
	foreach ( array( 'model', 'colour', 'reg_no' ) as $key ) {
		$vehicle[ $key ] = sanitize_text_field( $f[ $key ] );
		update_post_meta( $post_id, '_ss_' . $key, $vehicle[ $key ] );
	}
	// ponytail: the three parts are also kept as the one line the certificate,
	// the emails and the desk search already read.
	update_post_meta( $post_id, '_ss_vehicle', implode( ' · ', array_filter( $vehicle, 'strlen' ) ) );
	update_post_meta( $post_id, '_ss_coverage', sanitize_text_field( $f['coverage'] ) );
	// Internal only: what the customer was charged. Never on the certificate, check page or emails.
	update_post_meta( $post_id, '_ss_price', isset( $f['price'] ) ? preg_replace( '/[^0-9.]/', '', (string) $f['price'] ) : '' );
	update_post_meta( $post_id, '_ss_remark', sanitize_textarea_field( $f['remark'] ) );
	$place = ! empty( $f['place'] ) ? get_term( (int) $f['place'], 'ss_place' ) : null;
	if ( $place instanceof WP_Term ) {
		wp_set_object_terms( $post_id, array( $place->term_id ), 'ss_place' );
		// The certificate shows where it was applied as it was named that day.
		update_post_meta( $post_id, '_ss_location', surface_shield_place_label( $place ) );
	}
	surface_shield_warranty_mail( $post_id, 'issued' );
}

/**
 * The companies an account may file installations under: every company for
 * the main desk login (scope 0), a location's companies for a location account,
 * or the one company of a company account.
 *
 * @param int $scope Location or company term id; 0 for everything.
 * @return WP_Term[]
 */
function surface_shield_desk_locations( $scope ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'ss_place',
			'hide_empty' => false,
			'orderby'    => 'name',
		)
	);
	return array_values(
		array_filter(
			is_array( $terms ) ? $terms : array(),
			function ( $t ) use ( $scope ) {
				return $t->parent && ( ! $scope || $scope === $t->term_id || term_is_ancestor_of( $scope, $t, 'ss_place' ) );
			}
		)
	);
}

/* ------------------------------------------------------ installation import */

/**
 * Column headings the import recognises, per field. Headings are compared
 * lower-case with everything but letters stripped, so "Date of Installation"
 * and "date_of_installation" both match.
 *
 * @return array field => normalised headings.
 */
function surface_shield_import_columns() {
	return array(
		'name'      => array( 'name', 'customer', 'customername' ),
		'email'     => array( 'email', 'emailaddress', 'mail' ),
		'phone'     => array( 'phone', 'mobile', 'phonenumber', 'mobilenumber', 'contactnumber' ),
		'reference' => array( 'reference', 'referencenumber', 'ref', 'refno', 'warrantyno', 'warrantynumber', 'invoiceno' ),
		'product'   => array( 'product', 'productname', 'film' ),
		'fit_date'  => array( 'date', 'fittingdate', 'fitdate', 'installationdate', 'dateofinstallation' ),
		'reg_no'    => array( 'registrationnovin', 'registrationno', 'registrationnumber', 'regno', 'vin', 'vinno', 'vehiclenumber' ),
		'colour'    => array( 'vehiclecolor', 'vehiclecolour', 'color', 'colour' ),
		'model'     => array( 'nameandmodel', 'vehiclenameandmodel', 'model', 'vehicle', 'vehicledetails', 'car' ),
		'coverage'  => array( 'coverage', 'coveragearea' ),
		'price'     => array( 'pricecharged', 'price', 'amount', 'amountcharged', 'billamount', 'invoiceamount', 'cost', 'charged' ),
		'company'   => array( 'company', 'companyname', 'brand' ),
		'location'  => array( 'location', 'applicationlocation', 'locationofproductapplication', 'locationofapplication' ),
		'remark'    => array( 'remark', 'remarks', 'description', 'descriptionremark', 'notes' ),
	);
}

/**
 * Rows of the first sheet of an .xlsx workbook, as arrays of strings.
 *
 * ponytail: reads xl/worksheets/sheet1.xml directly — the first sheet in every
 * workbook Excel or Google Sheets saves. Only the first sheet is imported.
 *
 * @param string $path File.
 * @return array|null Null when the file is not a readable workbook.
 */
function surface_shield_xlsx_rows( $path ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return null;
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $path ) ) {
		return null;
	}
	// A small upload can unpack to gigabytes (a "zip bomb"): refuse anything
	// that would unpack past 25 MB — far more than any real sheet of jobs.
	foreach ( array( 'xl/worksheets/sheet1.xml', 'xl/sharedStrings.xml' ) as $part ) {
		$stat = $zip->statName( $part );
		if ( $stat && $stat['size'] > 25 * MB_IN_BYTES ) {
			$zip->close();
			return null;
		}
	}
	$sheet   = $zip->getFromName( 'xl/worksheets/sheet1.xml' );
	$shared  = $zip->getFromName( 'xl/sharedStrings.xml' );
	$zip->close();
	$sheet = $sheet ? simplexml_load_string( $sheet ) : false;
	if ( ! $sheet ) {
		return null;
	}

	// Text of a cell or shared string: its <t> runs joined (rich text has several).
	$text = function ( $node ) {
		return implode( '', array_map( 'strval', $node->xpath( './/*[local-name()="t"]' ) ) );
	};
	$strings = array();
	if ( $shared && ( $shared = simplexml_load_string( $shared ) ) ) {
		foreach ( $shared->si as $si ) {
			$strings[] = $text( $si );
		}
	}

	$rows = array();
	foreach ( $sheet->sheetData->row as $row ) {
		$cells = array();
		foreach ( $row->c as $c ) {
			// "BC12" → column 54 → index 54 - 1.
			$col = 0;
			foreach ( str_split( preg_replace( '/\d/', '', (string) $c['r'] ) ) as $letter ) {
				$col = $col * 26 + ord( strtoupper( $letter ) ) - 64;
			}
			$type = (string) $c['t'];
			if ( 's' === $type ) {
				$value = isset( $strings[ (int) $c->v ] ) ? $strings[ (int) $c->v ] : '';
			} elseif ( 'inlineStr' === $type ) {
				$value = $text( $c );
			} else {
				$value = (string) $c->v;
			}
			$cells[ max( 0, $col - 1 ) ] = $value;
		}
		$rows[] = $cells ? array_replace( array_fill( 0, max( array_keys( $cells ) ) + 1, '' ), $cells ) : array();
	}
	return $rows;
}

/**
 * Rows of a .csv file.
 *
 * @param string $path File.
 * @return array|null
 */
function surface_shield_csv_rows( $path ) {
	$handle = fopen( $path, 'r' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- reading the uploaded temp file.
	if ( ! $handle ) {
		return null;
	}
	$rows = array();
	while ( false !== ( $row = fgetcsv( $handle, 0, ',', '"', '\\' ) ) ) {
		$rows[] = $row;
	}
	fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	if ( isset( $rows[0][0] ) ) {
		$rows[0][0] = preg_replace( '/^\xEF\xBB\xBF/', '', $rows[0][0] ); // Excel's UTF-8 BOM.
	}
	return $rows;
}

/**
 * A date cell as Y-m-d. Excel stores dates as days since 1899-12-30; typed
 * text is read day-first (25/09/2026), as dates are written in India.
 *
 * @param string $value Cell.
 * @return string Y-m-d, or '' when it is not a date.
 */
function surface_shield_import_date( $value ) {
	$value = trim( (string) $value );
	if ( is_numeric( $value ) && $value > 0 && $value < 100000 ) {
		return gmdate( 'Y-m-d', (int) round( ( $value - 25569 ) * 86400 ) );
	}
	// "25/09/2026" and "25.09.2026" → "25-09-2026", which strtotime reads as d-m-Y.
	$time = $value ? strtotime( str_replace( array( '/', '.' ), '-', $value ) ) : false;
	return $time ? gmdate( 'Y-m-d', $time ) : '';
}

/**
 * Is this installation already recorded? The same reference, or the same
 * customer (email or phone) with the same product on the same date.
 *
 * @param array $f Row fields, already cleaned.
 * @return bool
 */
function surface_shield_install_exists( $f ) {
	$base = array(
		'post_type'   => 'ss_install',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => 1,
		'fields'      => 'ids',
	);
	if ( $f['reference'] && get_posts( $base + array( 'meta_query' => array( array( 'key' => '_ss_reference', 'value' => $f['reference'] ) ) ) ) ) {
		return true;
	}
	$contact = array( 'relation' => 'OR' );
	if ( $f['email'] ) {
		$contact[] = array( 'key' => '_ss_email', 'value' => $f['email'] );
	}
	if ( $f['phone'] ) {
		$contact[] = array( 'key' => '_ss_phone', 'value' => $f['phone'] );
	}
	return (bool) get_posts(
		$base + array(
			'meta_query' => array(
				$contact,
				array( 'key' => '_ss_product', 'value' => $f['product'] ),
				array( 'key' => '_ss_fit_date', 'value' => $f['fit_date'] ),
			),
		)
	);
}

/**
 * Import installations from sheet rows (first row: headings).
 *
 * @param array $rows  Rows.
 * @param int   $scope The importing account's location or company; 0 for all.
 * @return array { added: int, skipped: string[], errors: string[] }
 */
function surface_shield_import_installs( $rows, $scope = 0 ) {
	$out  = array( 'added' => 0, 'skipped' => array(), 'errors' => array() );
	$head = array_shift( $rows );
	if ( count( $rows ) > 2000 ) {
		$out['errors'][] = __( 'That sheet has more than 2,000 rows. Split it into smaller sheets and import each one.', 'surface-shield' );
		return $out;
	}
	$map  = array();
	foreach ( (array) $head as $i => $heading ) {
		$key = preg_replace( '/[^a-z]/', '', strtolower( (string) $heading ) );
		foreach ( surface_shield_import_columns() as $field => $names ) {
			if ( in_array( $key, $names, true ) && ! isset( $map[ $field ] ) ) {
				$map[ $field ] = $i;
			}
		}
	}
	$missing = array_diff( array( 'name', 'product', 'fit_date' ), array_keys( $map ) );
	if ( $missing || ( ! isset( $map['email'] ) && ! isset( $map['phone'] ) ) ) {
		$out['errors'][] = __( 'The first row must have headings for Name, Product, Date of installation, and Email and/or Phone.', 'surface-shield' );
		return $out;
	}

	// Products by id, name and code, compared as bare lower-case letters and digits.
	$bare     = function ( $s ) {
		return preg_replace( '/[^a-z0-9]/', '', strtolower( (string) $s ) );
	};
	$products = array();
	foreach ( array_merge( surface_shield_products(), surface_shield_coatings() ) as $p ) {
		foreach ( array( $p['id'], surface_shield_label( $p ), $p['code'] ) as $alias ) {
			if ( '' !== $bare( $alias ) ) {
				$products[ $bare( $alias ) ] = $p['id'];
			}
		}
	}
	$places = surface_shield_desk_locations( $scope );

	foreach ( $rows as $n => $row ) {
		$line = $n + 2; // Spreadsheet row number: headings are row 1.
		$cell = function ( $field ) use ( $map, $row ) {
			return isset( $map[ $field ], $row[ $map[ $field ] ] ) ? trim( (string) $row[ $map[ $field ] ] ) : '';
		};
		if ( '' === implode( '', array_map( 'trim', array_map( 'strval', $row ) ) ) ) {
			continue;
		}
		$f = array(
			'name'      => sanitize_text_field( $cell( 'name' ) ),
			'email'     => sanitize_email( $cell( 'email' ) ),
			'phone'     => surface_shield_phone( $cell( 'phone' ) ),
			'reference' => sanitize_text_field( $cell( 'reference' ) ),
			'product'   => isset( $products[ $bare( $cell( 'product' ) ) ] ) ? $products[ $bare( $cell( 'product' ) ) ] : '',
			'fit_date'  => surface_shield_import_date( $cell( 'fit_date' ) ),
			'reg_no'    => sanitize_text_field( $cell( 'reg_no' ) ),
			'colour'    => sanitize_text_field( $cell( 'colour' ) ),
			'model'     => sanitize_text_field( $cell( 'model' ) ),
			'coverage'  => sanitize_text_field( $cell( 'coverage' ) ),
			'price'     => sanitize_text_field( $cell( 'price' ) ),
			'place'     => 0,
			'remark'    => sanitize_textarea_field( $cell( 'remark' ) ),
		);
		// The row's company among the account's own; an account with a single
		// company needs no Location / Company columns at all.
		$matches = array_filter(
			$places,
			function ( $t ) use ( $bare, $cell ) {
				$location = $bare( $cell( 'location' ) );
				return $bare( $t->name ) === $bare( $cell( 'company' ) )
					&& ( '' === $location || $location === $bare( get_term( $t->parent, 'ss_place' )->name ) );
			}
		);
		// One company of their own and no Company column: it is theirs. A row
		// naming some other company is an error, never quietly refiled.
		if ( 1 === count( $places ) && '' === $cell( 'company' ) ) {
			$matches = $places;
		}
		if ( 1 === count( $matches ) ) {
			$f['place'] = reset( $matches )->term_id;
		}

		$problem = '';
		if ( ! $places ) {
			$problem = __( 'no locations and companies are set up yet', 'surface-shield' );
		} elseif ( ! $f['place'] ) {
			/* translators: 1: location, 2: company, as written in the sheet */
			$problem = sprintf( __( 'location "%1$s" / company "%2$s" is not one of yours', 'surface-shield' ), $cell( 'location' ), $cell( 'company' ) );
		} elseif ( ! $f['name'] ) {
			$problem = __( 'no name', 'surface-shield' );
		} elseif ( ! $f['email'] && ! $f['phone'] ) {
			$problem = __( 'no valid email or phone', 'surface-shield' );
		} elseif ( ! $f['product'] ) {
			/* translators: %s: product as written in the sheet */
			$problem = sprintf( __( 'product "%s" is not in the catalogue', 'surface-shield' ), $cell( 'product' ) );
		} elseif ( ! $f['fit_date'] ) {
			$problem = __( 'no valid date of installation', 'surface-shield' );
		} elseif ( '' === $f['reg_no'] || '' === $f['colour'] || '' === $f['model'] ) {
			$problem = __( 'the Registration No/VIN, Vehicle colour and Name and model are all needed', 'surface-shield' );
		}
		if ( $problem ) {
			/* translators: 1: row number, 2: what is wrong */
			$out['errors'][] = sprintf( __( 'Row %1$d: %2$s.', 'surface-shield' ), $line, $problem );
			continue;
		}
		if ( surface_shield_install_exists( $f ) ) {
			/* translators: 1: row number, 2: customer name */
			$out['skipped'][] = sprintf( __( 'Row %1$d: %2$s is already recorded.', 'surface-shield' ), $line, $f['name'] );
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'   => 'ss_install',
				'post_status' => 'publish',
				'post_title'  => $f['name'],
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			/* translators: 1: row number, 2: error */
			$out['errors'][] = sprintf( __( 'Row %1$d: %2$s', 'surface-shield' ), $line, $post_id->get_error_message() );
			continue;
		}
		update_post_meta( $post_id, '_ss_created_by', surface_shield_desk_user() );
		surface_shield_install_meta( $post_id, $f['reference'] ? $f['reference'] : surface_shield_install_reference( $post_id ), $f );
		++$out['added'];
	}
	return $out;
}

/* ---------------------------------------------------------- warranty desk */

/*
 * The warranty desk: /warranty-desk/, a plain page outside wp-admin where
 * installations are entered, edited, removed and imported. Two kinds of
 * account sign in to it, neither of them a WordPress account:
 * - the main login, first set under wp-admin → Warranty desk: sees every
 *   installation and manages the locations, companies and staff logins;
 * - staff logins, made by the main login on the desk, each tied to a location
 *   or one company: they see and add that location's or company's
 *   installations only.
 */

/**
 * Staff logins: username => { hash, place }.
 *
 * @return array
 */
function surface_shield_desk_staff() {
	$staff = get_option( 'ss_desk_staff', array() );
	return is_array( $staff ) ? $staff : array();
}

/**
 * The desk's address, with optional query args.
 *
 * @param array $args Query args.
 * @return string
 */
function surface_shield_desk_url( $args = array() ) {
	$base = get_option( 'permalink_structure' ) ? home_url( '/warranty-desk/' ) : add_query_arg( 'ss_desk', '1', home_url( '/' ) );
	return $args ? add_query_arg( $args, $base ) : $base;
}

/**
 * /warranty-desk/ → index.php?ss_desk=1. The rules are rewritten once per
 * theme version, so the route exists the moment the theme is updated.
 */
function surface_shield_desk_route() {
	add_rewrite_rule( '^warranty-desk/?$', 'index.php?ss_desk=1', 'top' );
	if ( get_option( 'ss_desk_rule' ) !== SURFACE_SHIELD_VERSION ) {
		update_option( 'ss_desk_rule', SURFACE_SHIELD_VERSION );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'surface_shield_desk_route' );

/**
 * @param array $vars Public query vars.
 * @return array
 */
function surface_shield_desk_query_var( $vars ) {
	$vars[] = 'ss_desk';
	return $vars;
}
add_filter( 'query_vars', 'surface_shield_desk_query_var' );

/**
 * A desk account by username: the main login, or a staff login whose location
 * or company still exists.
 *
 * @param string $login Username.
 * @return array|null { hash, scope } — scope is the location or company term
 *                    id, 0 for the main login.
 */
function surface_shield_desk_account( $login ) {
	$main  = (string) get_option( 'ss_desk_user' );
	$staff = surface_shield_desk_staff();
	if ( '' === $login ) {
		return null;
	}
	if ( '' !== $main && hash_equals( $main, $login ) ) {
		$hash = (string) get_option( 'ss_desk_pass' );
		return '' !== $hash ? array( 'hash' => $hash, 'scope' => 0 ) : null;
	}
	$place = isset( $staff[ $login ] ) ? get_term( (int) $staff[ $login ]['place'], 'ss_place' ) : null;
	return $place instanceof WP_Term ? array( 'hash' => $staff[ $login ]['hash'], 'scope' => $place->term_id ) : null;
}

/**
 * Main login only: add, rename or remove a location or company. Anything with
 * installations, companies or staff logins under it cannot be removed — rename
 * it instead — so no installation is ever left without a company.
 *
 * @param string $do   place_add, place_rename or place_delete.
 * @param array  $sent The posted form.
 * @return true|string True, or what is wrong.
 */
function surface_shield_desk_place_action( $do, $sent ) {
	$name   = isset( $sent['name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $sent['name'] ) ), 0, 80 ) : '';
	$term   = isset( $sent['term'] ) ? get_term( absint( $sent['term'] ), 'ss_place' ) : null;
	$parent = isset( $sent['parent'] ) ? get_term( absint( $sent['parent'] ), 'ss_place' ) : null;
	if ( 'place_add' === $do ) {
		if ( '' === $name ) {
			return __( 'Enter a name.', 'surface-shield' );
		}
		if ( $parent instanceof WP_Term && $parent->parent ) {
			return __( 'A company goes under a location, not under another company.', 'surface-shield' );
		}
		$done = wp_insert_term( $name, 'ss_place', array( 'parent' => $parent instanceof WP_Term ? $parent->term_id : 0 ) );
	} elseif ( ! $term instanceof WP_Term ) {
		return __( 'That location or company no longer exists.', 'surface-shield' );
	} elseif ( 'place_rename' === $do ) {
		if ( '' === $name ) {
			return __( 'Enter a name.', 'surface-shield' );
		}
		$done = wp_update_term( $term->term_id, 'ss_place', array( 'name' => $name ) );
	} elseif ( 'place_delete' === $do ) {
		$used = wp_list_filter( surface_shield_desk_staff(), array( 'place' => $term->term_id ) );
		if ( get_term_children( $term->term_id, 'ss_place' ) ) {
			return __( 'Remove this location’s companies first.', 'surface-shield' );
		}
		if ( $term->count ) {
			/* translators: 1: number of installations, 2: company */
			return sprintf( __( '%1$d installations are filed under %2$s, so it stays. Rename it instead.', 'surface-shield' ), $term->count, $term->name );
		}
		if ( $used ) {
			/* translators: %s: location or company */
			return sprintf( __( 'Staff logins still use %s. Move or remove them first.', 'surface-shield' ), $term->name );
		}
		$done = wp_delete_term( $term->term_id, 'ss_place' );
	} else {
		return __( 'Unknown action.', 'surface-shield' );
	}
	return is_wp_error( $done ) ? $done->get_error_message() : true;
}

/**
 * Main login only: add, change or remove a staff login, or change the main
 * login's own password.
 *
 * @param string $do   staff_add, staff_update or staff_delete.
 * @param array  $sent The posted form.
 * @return true|string True, or what is wrong.
 */
function surface_shield_desk_staff_action( $do, $sent ) {
	$staff = surface_shield_desk_staff();
	$main  = (string) get_option( 'ss_desk_user' );
	$login = isset( $sent['login'] ) ? sanitize_user( wp_unslash( $sent['login'] ), true ) : '';
	$pass  = isset( $sent['pass'] ) ? (string) wp_unslash( $sent['pass'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- hashed, never shown.
	$place = isset( $sent['place'] ) ? get_term( absint( $sent['place'] ), 'ss_place' ) : null;
	$short = '' !== $pass && strlen( $pass ) < 10;

	if ( 'staff_add' === $do ) {
		if ( strlen( $login ) < 3 || strlen( $login ) > 60 ) {
			return __( 'The username needs 3 to 60 characters: letters, numbers, spaces and . - _ @', 'surface-shield' );
		}
		if ( isset( $staff[ $login ] ) || $login === $main ) {
			return __( 'That username is already taken.', 'surface-shield' );
		}
		if ( '' === $pass || $short ) {
			return __( 'The password needs at least 10 characters.', 'surface-shield' );
		}
		if ( ! $place instanceof WP_Term ) {
			return __( 'Choose their location or company.', 'surface-shield' );
		}
		$staff[ $login ] = array(
			'hash'  => wp_hash_password( $pass ),
			'place' => $place->term_id,
		);
	} elseif ( 'staff_update' === $do && '' !== $main && $login === $main ) {
		// A borrowed or stolen session must not be able to lock the owner out.
		$current = isset( $sent['current'] ) ? (string) wp_unslash( $sent['current'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared, never stored.
		if ( ! wp_check_password( $current, (string) get_option( 'ss_desk_pass' ) ) ) {
			return __( 'Your current password is not right.', 'surface-shield' );
		}
		if ( '' === $pass || $short ) {
			return __( 'The password needs at least 10 characters.', 'surface-shield' );
		}
		update_option( 'ss_desk_pass', wp_hash_password( $pass ), false );
		return true;
	} elseif ( ! isset( $staff[ $login ] ) ) {
		return __( 'That login no longer exists.', 'surface-shield' );
	} elseif ( 'staff_update' === $do ) {
		if ( $short ) {
			return __( 'The password needs at least 10 characters.', 'surface-shield' );
		}
		if ( ! $place instanceof WP_Term ) {
			return __( 'Choose their location or company.', 'surface-shield' );
		}
		$staff[ $login ]['place'] = $place->term_id;
		if ( '' !== $pass ) {
			$staff[ $login ]['hash'] = wp_hash_password( $pass ); // Signs their open sessions out.
		}
	} elseif ( 'staff_delete' === $do ) {
		unset( $staff[ $login ] );
	} else {
		return __( 'Unknown action.', 'surface-shield' );
	}
	update_option( 'ss_desk_staff', $staff, false );
	return true;
}

/**
 * The signature on a desk session: keyed with the account's password hash, so
 * changing the password signs every open session out.
 *
 * @param string $user    Username.
 * @param string $expires Unix time.
 * @param string $hash    The account's password hash.
 * @return string
 */
function surface_shield_desk_sign( $user, $expires, $hash ) {
	return hash_hmac( 'sha256', $user . '|' . $expires, wp_salt( 'auth' ) . $hash );
}

/**
 * The signed-in account, or null when there is no valid session.
 *
 * @return array|null The account (surface_shield_desk_account()) plus its cookie.
 */
function surface_shield_desk_session() {
	$cookie = isset( $_COOKIE['ss_desk'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['ss_desk'] ) ) : '';
	$parts  = explode( '|', $cookie );
	if ( 3 !== count( $parts ) || (int) $parts[1] < time() ) {
		return null;
	}
	$account = surface_shield_desk_account( $parts[0] );
	return $account && hash_equals( surface_shield_desk_sign( $parts[0], $parts[1], $account['hash'] ), $parts[2] ) ? $account + array( 'cookie' => $cookie ) : null;
}

/**
 * Check a sign-in. Wrong passwords are counted two ways: 10 from one
 * connection in 15 minutes locks that connection out, and 10 against one
 * username in 30 minutes locks that username, so a guesser spread over many
 * addresses gets no further than one at a single address.
 *
 * @param string $user   Username, already sanitised.
 * @param string $pass   Password as typed.
 * @param string $client surface_shield_client().
 * @return array|string The account, or what to tell the person.
 */
function surface_shield_desk_login( $user, $pass, $client ) {
	$locked = __( 'Too many wrong attempts. Wait 15 minutes and try again.', 'surface-shield' );
	if ( surface_shield_rate_over( 'login-ip', $client, 10 ) || surface_shield_rate_over( 'login-user', strtolower( $user ), 10 ) ) {
		return $locked;
	}
	$account = surface_shield_desk_account( $user );
	// An unknown username costs the same hashing time as a known one, so the
	// answer's speed does not tell which usernames exist.
	$ok = $account ? wp_check_password( $pass, $account['hash'] ) : ( wp_hash_password( $pass ) && false );
	if ( $account && $ok && '' !== $pass ) {
		surface_shield_rate_clear( 'login-ip', $client );
		surface_shield_rate_clear( 'login-user', strtolower( $user ) );
		return $account;
	}
	surface_shield_rate_hit( 'login-ip', $client, 15 * MINUTE_IN_SECONDS );
	if ( '' !== $user ) {
		surface_shield_rate_hit( 'login-user', strtolower( $user ), 30 * MINUTE_IN_SECONDS );
	}
	return __( 'Wrong username or password.', 'surface-shield' );
}

/**
 * Set or clear the session cookie.
 *
 * @param string $value   Cookie value; '' clears it.
 * @param int    $expires Unix time.
 */
function surface_shield_desk_cookie( $value, $expires ) {
	setcookie(
		'ss_desk',
		$value,
		array(
			'expires'  => $expires,
			'path'     => COOKIEPATH ? COOKIEPATH : '/',
			'domain'   => (string) COOKIE_DOMAIN,
			// Behind the CDN is_ssl() can miss that the visitor is on https.
			'secure'   => is_ssl() || 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME ),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
}

/**
 * An installation the desk may touch: an ss_install post that is not in the
 * trash and, for a staff account, filed under one of its companies. Anything
 * else — another post type, a made-up id, another company's job — is null.
 *
 * @param int $id    Post id.
 * @param int $scope The account's location or company; 0 for all.
 * @return WP_Post|null
 */
function surface_shield_desk_record( $id, $scope = 0 ) {
	$post = $id ? get_post( absint( $id ) ) : null;
	if ( ! $post || 'ss_install' !== $post->post_type || 'trash' === $post->post_status ) {
		return null;
	}
	if ( ! $scope ) {
		return $post;
	}
	// has_term() with no terms asks "any term at all?", so an account with no
	// companies must get nothing rather than reach it.
	$places = wp_list_pluck( surface_shield_desk_locations( $scope ), 'term_id' );
	return $places && has_term( $places, 'ss_place', $post ) ? $post : null;
}

/**
 * An installation's fields as the desk form edits them.
 *
 * @param WP_Post|null $post Installation, or null for a new one.
 * @return array
 */
function surface_shield_desk_fields( $post ) {
	$f = array(
		'id'   => $post ? $post->ID : 0,
		'name' => $post ? $post->post_title : '',
	);
	foreach ( array( 'email', 'phone', 'reference', 'product', 'fit_date', 'reg_no', 'colour', 'model', 'coverage', 'price', 'remark' ) as $key ) {
		$f[ $key ] = $post ? (string) get_post_meta( $post->ID, '_ss_' . $key, true ) : '';
	}
	// Entered before the vehicle was split in three: the old line goes in Name and model.
	if ( $post && '' === $f['reg_no'] . $f['colour'] . $f['model'] ) {
		$f['model'] = (string) get_post_meta( $post->ID, '_ss_vehicle', true );
	}
	$terms      = $post ? wp_get_object_terms( $post->ID, 'ss_place', array( 'fields' => 'ids' ) ) : array();
	$f['place'] = $terms && ! is_wp_error( $terms ) ? (int) $terms[0] : 0;
	return $f;
}

/**
 * Save the desk form: check it, then write the installation.
 *
 * @param array        $f     Fields, already cleaned.
 * @param WP_Post|null $post  Installation being edited, or null for a new one.
 * @param int          $scope The account's location or company; 0 for all.
 * @return int|string Post id, or what is wrong.
 */
function surface_shield_desk_save( $f, $post, $scope = 0 ) {
	$products = wp_list_pluck( array_merge( surface_shield_products(), surface_shield_coatings() ), 'id' );
	$date     = DateTime::createFromFormat( '!Y-m-d', $f['fit_date'] );
	$places   = wp_list_pluck( surface_shield_desk_locations( $scope ), 'term_id' );
	if ( 1 === count( $places ) ) {
		$f['place'] = $places[0];
	}
	if ( ! $places ) {
		return $scope
			? __( 'This login’s location has no companies yet. Ask the admin to add them.', 'surface-shield' )
			: __( 'Add a location and its companies under Locations & companies first — every installation is filed under one.', 'surface-shield' );
	}
	if ( ! in_array( (int) $f['place'], $places, true ) ) {
		return __( 'Choose the location and company.', 'surface-shield' );
	}
	if ( '' === $f['reg_no'] ) {
		return __( 'Enter the vehicle’s registration number or VIN.', 'surface-shield' );
	}
	if ( '' === $f['colour'] ) {
		return __( 'Enter the vehicle colour.', 'surface-shield' );
	}
	if ( '' === $f['model'] ) {
		return __( 'Enter the vehicle’s name and model.', 'surface-shield' );
	}
	// A reference is how the customer finds their warranty: it must be one job's alone.
	if ( '' !== $f['reference'] ) {
		$taken = get_posts(
			array(
				'post_type'    => 'ss_install',
				'post_status'  => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'numberposts'  => 1,
				'fields'       => 'ids',
				'post__not_in' => $post ? array( $post->ID ) : array(),
				'meta_query'   => array( array( 'key' => '_ss_reference', 'value' => $f['reference'] ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			)
		);
		if ( $taken ) {
			return __( 'That reference number is already used by another installation.', 'surface-shield' );
		}
	}
	if ( '' === $f['name'] ) {
		return __( 'Enter the customer’s name.', 'surface-shield' );
	}
	if ( '' === $f['email'] && '' === $f['phone'] ) {
		return __( 'Enter an email or a phone number — the customer checks their warranty with one of them.', 'surface-shield' );
	}
	if ( '' !== $f['email'] && ! is_email( $f['email'] ) ) {
		return __( 'That email address does not look right.', 'surface-shield' );
	}
	if ( '' !== $f['phone'] && '' === surface_shield_phone( $f['phone'] ) ) {
		return __( 'That phone number is too short.', 'surface-shield' );
	}
	if ( ! in_array( $f['product'], $products, true ) ) {
		return __( 'Choose the product fitted.', 'surface-shield' );
	}
	if ( ! $date || $date->format( 'Y-m-d' ) !== $f['fit_date'] ) {
		return __( 'Enter the fitting date.', 'surface-shield' );
	}

	$data = array(
		'post_type'   => 'ss_install',
		'post_status' => 'publish',
		'post_title'  => $f['name'],
	);
	$id = $post ? wp_update_post( $data + array( 'ID' => $post->ID ), true ) : wp_insert_post( $data, true );
	if ( is_wp_error( $id ) ) {
		return $id->get_error_message();
	}
	if ( ! $post ) {
		update_post_meta( $id, '_ss_created_by', surface_shield_desk_user() );
	}
	surface_shield_install_meta( $id, '' !== $f['reference'] ? $f['reference'] : surface_shield_install_reference( $id ), $f );
	return $id;
}

/**
 * Installations for the list: newest first, 50 a page. A search matches the
 * customer name, reference, email, phone or vehicle.
 *
 * @param string $q     Search.
 * @param int    $page  Page number.
 * @param int    $scope   The account's location or company; 0 for all.
 * @param array  $filters surface_shield_desk_filters(), or null.
 * @param int    $per     Per page; -1 for all (exports).
 * @return WP_Query
 */
function surface_shield_desk_list( $q, $page, $scope = 0, $filters = null, $per = 50 ) {
	$base = array(
		'post_type'   => 'ss_install',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
	);
	$args = $base + array(
		'posts_per_page' => $per,
		'paged'          => $page,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $scope ) {
		$places            = wp_list_pluck( surface_shield_desk_locations( $scope ), 'term_id' );
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'ss_place',
				'terms'    => $places ? $places : array( 0 ),
			),
		);
	}
	if ( '' !== $q ) {
		$meta = array(
			'relation' => 'OR',
			array( 'key' => '_ss_reference', 'value' => $q, 'compare' => 'LIKE' ),
			array( 'key' => '_ss_email', 'value' => $q, 'compare' => 'LIKE' ),
			array( 'key' => '_ss_vehicle', 'value' => $q, 'compare' => 'LIKE' ),
		);
		$digits = preg_replace( '/\D/', '', $q );
		if ( '' !== $digits ) {
			$meta[] = array( 'key' => '_ss_phone', 'value' => substr( $digits, -10 ), 'compare' => 'LIKE' );
		}
		$ids = array_merge(
			get_posts( $base + array( 's' => $q, 'fields' => 'ids', 'numberposts' => -1 ) ),
			get_posts( $base + array( 'meta_query' => $meta, 'fields' => 'ids', 'numberposts' => -1 ) )
		);
		$args['post__in'] = $ids ? $ids : array( 0 );
	}
	return new WP_Query( $filters ? surface_shield_desk_filter_query( $args, $base, $filters ) : $args );
}

/**
 * Serve the desk. Signing in, saving, removing and importing are POSTs to the
 * desk itself; each one that changes something redirects back, so a reload
 * never repeats it.
 */
function surface_shield_desk() {
	if ( ! get_query_var( 'ss_desk' ) ) {
		return;
	}
	surface_shield_private_page();
	header( 'X-Frame-Options: DENY' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: same-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
	// The desk loads nothing from elsewhere: anything injected into it could
	// neither load a script from another site nor post a form off the site.
	header( "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'" );

	// phpcs:disable WordPress.Security.NonceVerification -- the desk has its own session and form token, checked below.
	$desk    = array( 'view' => 'list', 'error' => '', 'import' => null );
	$do      = isset( $_POST['ss_do'] ) ? sanitize_key( wp_unslash( $_POST['ss_do'] ) ) : '';
	$session = surface_shield_desk_session();
	$back    = function ( $args = array() ) {
		wp_safe_redirect( surface_shield_desk_url( $args ) );
		exit;
	};

	if ( ! get_option( 'ss_desk_user' ) || ! get_option( 'ss_desk_pass' ) ) {
		$desk['view'] = 'setup';
	} elseif ( ! $session ) {
		$desk['view'] = 'login';
		if ( 'login' === $do ) {
			$user    = isset( $_POST['ss_user'] ) ? sanitize_user( wp_unslash( $_POST['ss_user'] ), true ) : '';
			$pass    = isset( $_POST['ss_pass'] ) ? (string) wp_unslash( $_POST['ss_pass'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- a password is compared as typed.
			$account = surface_shield_desk_login( $user, $pass, surface_shield_client() );
			if ( is_array( $account ) ) {
				$expires = time() + 12 * HOUR_IN_SECONDS;
				surface_shield_desk_cookie( $user . '|' . $expires . '|' . surface_shield_desk_sign( $user, $expires, $account['hash'] ), $expires );
				$back();
			}
			$desk['error'] = $account;
		}
	} else {
		// Every form on the desk carries a token tied to this session.
		$desk['token'] = hash_hmac( 'sha256', 'form|' . $session['cookie'], wp_salt( 'nonce' ) );
		$sent_token    = isset( $_POST['ss_token'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_token'] ) ) : '';
		if ( $do && ! hash_equals( $desk['token'], $sent_token ) ) {
			$desk['error'] = __( 'That form had expired. Please try again.', 'surface-shield' );
			$do            = '';
		}
		$scope          = $session['scope'];
		$desk['places'] = surface_shield_desk_locations( $scope );
		$desk['who']    = $scope ? surface_shield_place_label( get_term( $scope, 'ss_place' ) ) : '';
		$desk['admin']  = ! $scope;
		$post           = surface_shield_desk_record( isset( $_REQUEST['id'] ) ? (int) $_REQUEST['id'] : 0, $scope );
		$view           = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : '';
		if ( $desk['admin'] && in_array( $view, array( 'places', 'staff' ), true ) ) {
			$desk['view'] = $view;
		}
		$admin_do = $desk['admin'] && preg_match( '/^(place|staff)_/', $do, $kind ) ? $kind[1] : '';

		// Changes per login: 120 every 10 minutes, imports 10 an hour — far
		// above a busy front desk, low enough to stop a runaway script.
		$who     = 'acct:' . ( $scope ? $scope : 0 ) . ':' . strtok( $session['cookie'], '|' );
		$limited = '';
		if ( $do && 'logout' !== $do ) {
			if ( surface_shield_rate_over( 'write', $who, 120 ) || ( 'import' === $do && surface_shield_rate_over( 'import', $who, 10 ) ) ) {
				$limited = __( 'Too many changes in a short time. Wait a few minutes and try again.', 'surface-shield' );
			} else {
				surface_shield_rate_hit( 'write', $who, 10 * MINUTE_IN_SECONDS );
				if ( 'import' === $do ) {
					surface_shield_rate_hit( 'import', $who, HOUR_IN_SECONDS );
				}
			}
		}
		$asked_id = isset( $_REQUEST['id'] ) ? (int) $_REQUEST['id'] : 0;

		if ( 'logout' === $do ) {
			surface_shield_desk_cookie( '', time() - YEAR_IN_SECONDS );
			$back();
		} elseif ( $limited ) {
			$desk['error'] = $limited;
		} elseif ( $asked_id && ! $post && in_array( $do, array( 'save', 'delete' ), true ) ) {
			// Someone else's installation, or one already removed: never fall through to "new".
			$desk['error'] = __( 'That installation is not on this desk any more.', 'surface-shield' );
		} elseif ( $admin_do ) {
			// Locations, companies and staff logins: the main login's alone.
			$result = 'place' === $admin_do ? surface_shield_desk_place_action( $do, $_POST ) : surface_shield_desk_staff_action( $do, $_POST );
			$view   = 'place' === $admin_do ? 'places' : 'staff';
			if ( true === $result ) {
				$back( array( 'view' => $view, 'done' => 'saved' ) );
			}
			$desk['view']  = $view;
			$desk['error'] = $result;
		} elseif ( 'delete' === $do && $post ) {
			wp_trash_post( $post->ID );
			$back( array( 'done' => 'deleted' ) );
		} elseif ( 'save' === $do ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.
			$sent = isset( $_POST['ss_install'] ) ? (array) wp_unslash( $_POST['ss_install'] ) : array();
			$cell = function ( $key ) use ( $sent ) {
				return isset( $sent[ $key ] ) && is_string( $sent[ $key ] ) ? $sent[ $key ] : '';
			};
			$f = array(
				'id'        => $post ? $post->ID : 0,
				'name'      => sanitize_text_field( $cell( 'name' ) ),
				'email'     => sanitize_text_field( $cell( 'email' ) ),
				'phone'     => sanitize_text_field( $cell( 'phone' ) ),
				'reference' => sanitize_text_field( $cell( 'reference' ) ),
				'product'   => sanitize_key( $cell( 'product' ) ),
				'fit_date'  => sanitize_text_field( $cell( 'fit_date' ) ),
				'reg_no'    => sanitize_text_field( $cell( 'reg_no' ) ),
				'colour'    => sanitize_text_field( $cell( 'colour' ) ),
				'model'     => sanitize_text_field( $cell( 'model' ) ),
				'coverage'  => sanitize_text_field( $cell( 'coverage' ) ),
				'price'     => sanitize_text_field( $cell( 'price' ) ),
				'place'     => absint( $cell( 'place' ) ),
				'remark'    => sanitize_textarea_field( $cell( 'remark' ) ),
			);
			$saved = surface_shield_desk_save( $f, $post, $scope );
			if ( is_int( $saved ) ) {
				$back( array( 'done' => 'saved' ) );
			}
			$desk['view']   = 'form';
			$desk['error']  = $saved;
			$desk['record'] = $f;
		} elseif ( 'import' === $do ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only the temp path and name are read, both checked below.
			$file = isset( $_FILES['ss_sheet'] ) ? $_FILES['ss_sheet'] : null;
			$ext  = $file ? strtolower( pathinfo( (string) $file['name'], PATHINFO_EXTENSION ) ) : '';
			$rows = null;
			if ( $file && UPLOAD_ERR_OK === $file['error'] && is_uploaded_file( $file['tmp_name'] ) && filesize( $file['tmp_name'] ) <= 5 * MB_IN_BYTES ) {
				$rows = 'csv' === $ext ? surface_shield_csv_rows( $file['tmp_name'] ) : ( 'xlsx' === $ext ? surface_shield_xlsx_rows( $file['tmp_name'] ) : null );
			}
			$desk['import'] = $rows
				? surface_shield_import_installs( $rows, $scope )
				: array( 'added' => 0, 'skipped' => array(), 'errors' => array( __( 'Could not read that file. Upload an .xlsx workbook or a .csv file of 5 MB or less.', 'surface-shield' ) ) );
		} elseif ( isset( $_GET['edit'] ) ) {
			$desk['view']   = 'form';
			$desk['record'] = surface_shield_desk_fields( $post );
		}

		if ( 'list' === $desk['view'] ) {
			$desk['q']    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
			$desk['page'] = isset( $_GET['pg'] ) ? max( 1, (int) $_GET['pg'] ) : 1;
			// Narrow the list to one of the account's locations or companies.
			$filter         = isset( $_GET['place'] ) ? absint( $_GET['place'] ) : 0;
			// Staff: only their own companies. Main login: any company or whole location.
			$mine           = wp_list_pluck( $desk['places'], 'term_id' );
			$mine           = $scope ? $mine : array_merge( $mine, wp_list_pluck( $desk['places'], 'parent' ) );
			$desk['filter']  = in_array( $filter, $mine, true ) ? $filter : 0;
			$desk['filters'] = surface_shield_desk_filters();
			$export          = isset( $_GET['export'] ) ? sanitize_key( wp_unslash( $_GET['export'] ) ) : '';
			if ( in_array( $export, array( 'csv', 'xlsx', 'pdf' ), true ) ) {
				surface_shield_desk_export( $export, surface_shield_desk_list( $desk['q'], 1, $desk['filter'] ? $desk['filter'] : $scope, $desk['filters'], -1 )->posts, $desk );
				exit;
			}
			$desk['list'] = surface_shield_desk_list( $desk['q'], $desk['page'], $desk['filter'] ? $desk['filter'] : $scope, $desk['filters'] );
			$desk['done'] = isset( $_GET['done'] ) ? sanitize_key( wp_unslash( $_GET['done'] ) ) : '';
		}
		if ( 'places' === $desk['view'] || 'staff' === $desk['view'] ) {
			$desk['done']      = isset( $_GET['done'] ) ? sanitize_key( wp_unslash( $_GET['done'] ) ) : '';
			$desk['locations'] = get_terms(
				array(
					'taxonomy'   => 'ss_place',
					'hide_empty' => false,
					'parent'     => 0,
					'orderby'    => 'name',
				)
			);
			$desk['staff']     = surface_shield_desk_staff();
			ksort( $desk['staff'] );
		}
	}
	// phpcs:enable

	require get_template_directory() . '/desk.php';
	exit;
}
add_action( 'template_redirect', 'surface_shield_desk', 1 );

/**
 * wp-admin → Warranty desk: the desk's address, and its username and password.
 */
function surface_shield_desk_menu() {
	add_menu_page( __( 'Warranty desk', 'surface-shield' ), __( 'Warranty desk', 'surface-shield' ), 'manage_options', 'ss-desk', 'surface_shield_desk_settings', 'dashicons-awards', 26 );
}
add_action( 'admin_menu', 'surface_shield_desk_menu' );

/**
 * The desk settings screen.
 */
function surface_shield_desk_settings() {
	$error  = '';
	$saved  = false;
	$nonce  = isset( $_POST['ss_desk_nonce'] ) ? sanitize_key( wp_unslash( $_POST['ss_desk_nonce'] ) ) : '';
	if ( $nonce && wp_verify_nonce( $nonce, 'ss_desk' ) && current_user_can( 'manage_options' ) ) {
		$user = isset( $_POST['ss_desk_user'] ) ? sanitize_user( wp_unslash( $_POST['ss_desk_user'] ), true ) : '';
		$pass = isset( $_POST['ss_desk_pass'] ) ? (string) wp_unslash( $_POST['ss_desk_pass'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- hashed, never shown.
		if ( strlen( $user ) < 3 ) {
			$error = __( 'The username needs at least 3 characters: letters, numbers, spaces and . - _ @', 'surface-shield' );
		} elseif ( '' === $pass && ! get_option( 'ss_desk_pass' ) ) {
			$error = __( 'Set a password.', 'surface-shield' );
		} elseif ( '' !== $pass && strlen( $pass ) < 10 ) {
			$error = __( 'The password needs at least 10 characters.', 'surface-shield' );
		} else {
			update_option( 'ss_desk_user', $user, false );
			if ( '' !== $pass ) {
				update_option( 'ss_desk_pass', wp_hash_password( $pass ), false );
			}
			$saved = true;
		}
	}
	$url = surface_shield_desk_url();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Warranty desk', 'surface-shield' ); ?></h1>
		<?php if ( $error ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
		<?php elseif ( $saved ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Saved. Anyone signed in to the desk with an old password has been signed out.', 'surface-shield' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Installations are entered, edited, removed and imported from Excel on the warranty desk — a simple page of its own, outside wp-admin. The username and password below are the main desk login: it sees every location and company.', 'surface-shield' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open the warranty desk', 'surface-shield' ); ?></a> <code><?php echo esc_html( $url ); ?></code></p>
		<p><?php esc_html_e( 'Signed in on the desk with this login, the admin also adds the locations and their companies and gives each location’s or company’s staff their own login — all on the desk itself.', 'surface-shield' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'ss_desk', 'ss_desk_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ss-desk-user"><?php esc_html_e( 'Username', 'surface-shield' ); ?></label></th>
					<td><input id="ss-desk-user" name="ss_desk_user" type="text" class="regular-text" autocomplete="off" value="<?php echo esc_attr( (string) get_option( 'ss_desk_user' ) ); ?>" required></td>
				</tr>
				<tr>
					<th scope="row"><label for="ss-desk-pass"><?php esc_html_e( 'Password', 'surface-shield' ); ?></label></th>
					<td>
						<input id="ss-desk-pass" name="ss_desk_pass" type="password" class="regular-text" autocomplete="new-password" minlength="10">
						<p class="description"><?php echo esc_html( get_option( 'ss_desk_pass' ) ? __( 'Leave blank to keep the current password. At least 10 characters.', 'surface-shield' ) : __( 'At least 10 characters.', 'surface-shield' ) ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* --------------------------------------------------------------- seeding */

/**
 * Turn the catalogue that ships with the theme into editable products, once.
 * After this products.json is only a starting point: the posts are the
 * catalogue, and deleting a product in wp-admin removes it from the site.
 */
function surface_shield_seed() {
	if ( get_option( 'ss_seeded' ) ) {
		return;
	}
	// Claim the run first: a half-seeded catalogue is easier to fix by hand
	// than a catalogue seeded twice.
	update_option( 'ss_seeded', SURFACE_SHIELD_VERSION );

	$data = surface_shield_seed_data();
	foreach ( surface_shield_types() as $type => $range ) {
		$list = isset( $data[ $range['key'] ] ) && is_array( $data[ $range['key'] ] ) ? $data[ $range['key'] ] : array();
		foreach ( array_values( $list ) as $i => $p ) {
			if ( empty( $p['id'] ) || get_page_by_path( $p['id'], OBJECT, $type ) ) {
				continue;
			}
			$post_id = wp_insert_post(
				array(
					'post_type'   => $type,
					'post_status' => 'publish',
					'post_title'  => surface_shield_label( $p ),
					'post_name'   => $p['id'],
					'menu_order'  => $i + 1,
				)
			);
			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}

			$finish  = isset( $p['finish'] ) ? (array) $p['finish'] : array();
			$sliders = surface_shield_sliders( $finish );
			$film    = 'ss_film' === $type;
			$meta    = array(
				'code'     => isset( $p['code'] ) ? $p['code'] : '',
				'series'   => isset( $p['series'] ) ? $p['series'] : '',
				'blurb'    => isset( $p['blurb'] ) ? $p['blurb'] : '',
				'benefits' => isset( $p['benefits'] ) ? implode( "\n", (array) $p['benefits'] ) : '',
				'warranty' => isset( $p['warranty'] ) ? (string) (int) $p['warranty'] : '0',
				'compare'  => isset( $p['compare'] ) ? $p['compare'] : '',
				'accent'   => isset( $p['accent'] ) ? $p['accent'] : '',
				'gloss'    => $sliders['gloss'],
				'flake'    => $sliders['flake'],
				// A film wears the car colour unless it is a colour film ("paint" in
				// products.json, e.g. Chroma); a coating keeps its own.
				'paint'    => $film ? ( isset( $p['paint'] ) ? $p['paint'] : '' ) : ( isset( $finish['color'] ) ? $finish['color'] : '' ),
			);
			if ( $film ) {
				$specs = array();
				foreach ( isset( $p['specs'] ) ? (array) $p['specs'] : array() as $spec ) {
					$specs[] = $spec['label'] . ' | ' . $spec['value'] . ' | ' . $spec['unit'];
				}
				$meta['ideal']      = isset( $p['ideal'] ) ? $p['ideal'] : '';
				$meta['appearance'] = isset( $p['appearance'] ) ? $p['appearance'] : '';
				$meta['specs']      = implode( "\n", $specs );
			} else {
				$meta['suitable'] = isset( $p['suitable'] ) ? implode( "\n", (array) $p['suitable'] ) : '';
				$meta['opacity']  = (string) (int) round( ( isset( $finish['opacity'] ) ? (float) $finish['opacity'] : 1 ) * 100 );
			}

			foreach ( $meta as $key => $value ) {
				update_post_meta( $post_id, '_ss_' . $key, $value );
			}
		}
	}
}
add_action( 'after_switch_theme', 'surface_shield_seed' );
add_action( 'admin_init', 'surface_shield_seed' );

/**
 * Sites seeded before colour films had a colour of their own: give them the
 * catalogue's colour (Chroma), once, and only where the field is still empty —
 * after this the Colour override field on the film is the studio's to change.
 */
function surface_shield_seed_paint() {
	if ( get_option( 'ss_paint_seeded' ) ) {
		return;
	}
	update_option( 'ss_paint_seeded', SURFACE_SHIELD_VERSION );
	$data = surface_shield_seed_data();
	foreach ( isset( $data['products'] ) ? (array) $data['products'] : array() as $p ) {
		$post = empty( $p['paint'] ) ? null : get_page_by_path( $p['id'], OBJECT, 'ss_film' );
		if ( $post && '' === (string) get_post_meta( $post->ID, '_ss_paint', true ) ) {
			update_post_meta( $post->ID, '_ss_paint', sanitize_hex_color( $p['paint'] ) );
		}
	}
}
add_action( 'admin_init', 'surface_shield_seed_paint', 20 );

/* ------------------------------------------------------------ customizer */

/**
 * Sanitise a line of copy: the same rules the field type implies.
 *
 * @param string $value Value.
 * @return string
 */
function surface_shield_sanitize_copy( $value ) {
	return sanitize_textarea_field( $value );
}

/**
 * Customizer: the studio's real contact details, the writing, the data sheets
 * and the stage. Every section below is generated from a list, so the screens
 * follow the catalogue and the copy schema without being maintained.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function surface_shield_customize( $wp_customize ) {
	$wp_customize->add_section(
		'surface_shield_studio',
		array(
			'title'       => __( 'Office details', 'surface-shield' ),
			'description' => __( 'Shown in the footer, on the contact page and next to the booking form. The theme ships with placeholder values: replace every one before launch. Leave a field empty to hide it.', 'surface-shield' ),
			'priority'    => 30,
		)
	);
	foreach ( surface_shield_studio_fields() as $key => $f ) {
		$wp_customize->add_setting( 'ss_' . $key, array( 'sanitize_callback' => $f[2], 'default' => $f[3] ) );
		$wp_customize->add_control(
			'ss_' . $key,
			array(
				'label'   => $f[0],
				'type'    => $f[1],
				'section' => 'surface_shield_studio',
			)
		);
	}
}
add_action( 'customize_register', 'surface_shield_customize' );

/**
 * Customizer: every line of writing in the templates, grouped by where it is
 * read. The panels follow surface_shield_copy().
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function surface_shield_customize_copy( $wp_customize ) {
	$sections = array(
		'front' => array( __( 'Front page', 'surface-shield' ), __( 'The hero, the loading screen and the coverage sheet on the 3D stage.', 'surface-shield' ) ),
		'ppf'   => array( __( 'Car PPF page', 'surface-shield' ), __( 'Everything on /car-ppf-variants/ that is not a product. Lists take one item per line, written as "Heading | Text".', 'surface-shield' ) ),
		'coat'  => array( __( 'Surface protection page', 'surface-shield' ), __( 'Everything on /surface-protection-coatings/ that is not a product.', 'surface-shield' ) ),
		'ui'    => array( __( 'Buttons and forms', 'surface-shield' ), __( 'The wording on buttons, product cards and both request forms.', 'surface-shield' ) ),
		'foot'  => array( __( 'Footer', 'surface-shield' ), __( 'The closing line and the column headings.', 'surface-shield' ) ),
		'cert'  => array( __( 'Warranty certificates and data sheets', 'surface-shield' ), __( 'The warranty certificates — paint protection film, nano-coatings, and the ceramic paint and glass coatings (CeramicX, VisionShield), which have their own care guide and terms — and the small print on the data sheets. In the long fields, "# Heading" starts a section, "- " starts a point, a line "===" starts a new page, and any other line is the section\'s intro. {brand} becomes the brand name. The figures on each data sheet are on the product itself.', 'surface-shield' ) ),
	);

	$wp_customize->add_panel(
		'surface_shield_copy',
		array(
			'title'       => __( 'Site wording', 'surface-shield' ),
			'description' => __( 'Every line of writing the theme puts on the page. Page titles and the text under them stay in Pages.', 'surface-shield' ),
			'priority'    => 28,
		)
	);

	$priority = 10;
	foreach ( $sections as $key => $section ) {
		$wp_customize->add_section(
			'surface_shield_copy_' . $key,
			array(
				'title'       => $section[0],
				'description' => $section[1],
				'panel'       => 'surface_shield_copy',
				'priority'    => $priority,
			)
		);
		$priority += 10;
	}

	$wp_customize->add_setting( 'ss_brand', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => surface_shield_brand() ) );
	$wp_customize->add_control(
		'ss_brand',
		array(
			'label'       => __( 'Brand name', 'surface-shield' ),
			'description' => __( 'The wordmark in the top bar, the footer and the product names.', 'surface-shield' ),
			'section'     => 'surface_shield_copy_ui',
			'priority'    => 1,
		)
	);

	foreach ( surface_shield_copy() as $key => $line ) {
		list( $section, $type, $label, $default ) = $line;
		$wp_customize->add_setting(
			'ss_t_' . $key,
			array(
				'default'           => $default,
				'sanitize_callback' => 'surface_shield_sanitize_copy',
			)
		);
		$wp_customize->add_control(
			'ss_t_' . $key,
			array(
				'label'   => $label,
				'type'    => $type,
				'section' => 'surface_shield_copy_' . $section,
			)
		);
	}
}
add_action( 'customize_register', 'surface_shield_customize_copy' );

/**
 * Customizer: the 3D stage. The car's paint colour lives here because every
 * film wears it; how glossy or matte each film looks is on the film itself.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function surface_shield_customize_stage( $wp_customize ) {
	$wp_customize->add_section(
		'surface_shield_stage',
		array(
			'title'       => __( '3D stage', 'surface-shield' ),
			'description' => __( 'The car on the front page. Each film\'s gloss, metallic flake and any colour of its own are set on the film itself, under Car PPF.', 'surface-shield' ),
			'priority'    => 29,
		)
	);
	$wp_customize->add_setting(
		'ss_car_colour',
		array(
			'default'           => '#b00d18',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'ss_car_colour',
			array(
				'label'       => __( 'Car paint colour', 'surface-shield' ),
				'description' => __( 'The colour the car wears through the whole stage, under every film.', 'surface-shield' ),
				'section'     => 'surface_shield_stage',
			)
		)
	);
}
add_action( 'customize_register', 'surface_shield_customize_stage' );

/**
 * Repaint the car while the colour is being picked, without a page reload.
 */
function surface_shield_customize_preview_js() {
	wp_enqueue_script(
		'surface-shield-preview',
		get_template_directory_uri() . '/assets/js/customize-preview.js',
		array( 'customize-preview' ),
		SURFACE_SHIELD_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'surface_shield_customize_preview_js' );

/**
 * Customizer: a technical data sheet upload for every product, car films and
 * surface coatings alike. The slots follow the catalogue, so a new product
 * gets its own upload the moment it is published.
 *
 * ponytail: theme mods + the built-in upload control, not a custom admin
 * screen — the media library already does uploading, replacing and revisions.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function surface_shield_customize_tds( $wp_customize ) {
	$wp_customize->add_section(
		'surface_shield_tds',
		array(
			'title'       => __( 'Technical data sheets', 'surface-shield' ),
			'description' => __( 'Upload a PDF for each product. It appears as a download on the product card; products without a sheet say it is available on request.', 'surface-shield' ),
			'priority'    => 31,
		)
	);
	$groups = array(
		__( 'Car PPF', 'surface-shield' )            => surface_shield_products(),
		__( 'Surface protection', 'surface-shield' ) => surface_shield_coatings(),
	);
	foreach ( $groups as $group => $list ) {
		foreach ( $list as $p ) {
			$id = 'ss_tds_' . $p['id'];
			$wp_customize->add_setting( $id, array( 'sanitize_callback' => 'esc_url_raw' ) );
			$wp_customize->add_control(
				new WP_Customize_Upload_Control(
					$wp_customize,
					$id,
					array(
						'label'   => $group . ': ' . surface_shield_label( $p ),
						'section' => 'surface_shield_tds',
					)
				)
			);
		}
	}
}
add_action( 'customize_register', 'surface_shield_customize_tds' );

/* ---------------------------------------------- list filters, sort, export */

/**
 * Who is signed in on the desk: their username, or '' (wp-admin, WP-CLI).
 *
 * @return string
 */
function surface_shield_desk_user() {
	$session = surface_shield_desk_session();
	return $session ? (string) strtok( $session['cookie'], '|' ) : '';
}

/**
 * The customer's certificate link, or '' without a contact and reference.
 *
 * @param WP_Post $post Installation.
 * @return string
 */
function surface_shield_cert_url( $post ) {
	$check   = surface_shield_page_url( 'warranty-check' );
	$contact = (string) get_post_meta( $post->ID, '_ss_email', true );
	$contact = '' !== $contact ? $contact : (string) get_post_meta( $post->ID, '_ss_phone', true );
	$ref     = (string) get_post_meta( $post->ID, '_ss_reference', true );
	return $check && $contact && $ref ? add_query_arg( array( 'contact' => rawurlencode( $contact ), 'reference' => rawurlencode( $ref ), 'certificate' => 1 ), $check ) : '';
}

/**
 * Where a warranty stands, as the list's pill and the status filter read it.
 *
 * @param array|null $w surface_shield_warranty_for().
 * @return string 'active', 'soon' (ends within 30 days), 'expired' or ''.
 */
function surface_shield_desk_status( $w ) {
	if ( ! $w ) {
		return '';
	}
	if ( ! $w['active'] ) {
		return 'expired';
	}
	return strtotime( $w['expires_on'] ) - strtotime( current_time( 'Y-m-d' ) ) <= 30 * DAY_IN_SECONDS ? 'soon' : 'active';
}

/** @return array Quick periods: key => label. */
function surface_shield_desk_periods() {
	return array(
		''           => __( 'Any time', 'surface-shield' ),
		'today'      => __( 'Today', 'surface-shield' ),
		'7d'         => __( 'Last 7 days', 'surface-shield' ),
		'30d'        => __( 'Last 30 days', 'surface-shield' ),
		'month'      => __( 'This month', 'surface-shield' ),
		'last_month' => __( 'Last month', 'surface-shield' ),
		'quarter'    => __( 'Last 3 months', 'surface-shield' ),
		'year'       => __( 'This year', 'surface-shield' ),
		'last_year'  => __( 'Last year', 'surface-shield' ),
		'custom'     => __( 'Custom dates', 'surface-shield' ),
	);
}

/**
 * A quick period's first and last day, in the site's time zone.
 *
 * @param string $key surface_shield_desk_periods() key.
 * @return array|null [ from, to ] as Y-m-d.
 */
function surface_shield_desk_period( $key ) {
	$today = strtotime( current_time( 'Y-m-d' ) );
	$day   = function ( $rel ) use ( $today ) {
		return gmdate( 'Y-m-d', strtotime( $rel, $today ) );
	};
	$year  = (int) gmdate( 'Y', $today );
	$map   = array(
		'today'      => array( $day( 'today' ), $day( 'today' ) ),
		'7d'         => array( $day( '-6 days' ), $day( 'today' ) ),
		'30d'        => array( $day( '-29 days' ), $day( 'today' ) ),
		'month'      => array( $day( 'first day of this month' ), $day( 'today' ) ),
		'last_month' => array( $day( 'first day of last month' ), $day( 'last day of last month' ) ),
		'quarter'    => array( $day( '-3 months' ), $day( 'today' ) ),
		'year'       => array( $year . '-01-01', $day( 'today' ) ),
		'last_year'  => array( ( $year - 1 ) . '-01-01', ( $year - 1 ) . '-12-31' ),
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : null;
}

/** @return array Sorts: key => [ label, orderby, order ]. */
function surface_shield_desk_sorts() {
	return array(
		''        => array( __( 'Newest added first', 'surface-shield' ), 'date', 'DESC' ),
		'old'     => array( __( 'Oldest added first', 'surface-shield' ), 'date', 'ASC' ),
		'fit_new' => array( __( 'Latest fitted first', 'surface-shield' ), 'fit', 'DESC' ),
		'fit_old' => array( __( 'Earliest fitted first', 'surface-shield' ), 'fit', 'ASC' ),
		'name'    => array( __( 'Name A–Z', 'surface-shield' ), 'title', 'ASC' ),
		'name_z'  => array( __( 'Name Z–A', 'surface-shield' ), 'title', 'DESC' ),
	);
}

/** @return array Status filter: key => label. */
function surface_shield_desk_statuses() {
	return array(
		''        => __( 'Any warranty', 'surface-shield' ),
		'active'  => __( 'Active (including ending soon)', 'surface-shield' ),
		'soon'    => __( 'Ends within 30 days', 'surface-shield' ),
		'expired' => __( 'Expired', 'surface-shield' ),
	);
}

/**
 * The list's filters from the address bar. Anything unknown is dropped.
 *
 * @return array by ('' = date added, 'fit' = date fitted), period, from, to, status, product, sort.
 */
function surface_shield_desk_filters() {
	// phpcs:disable WordPress.Security.NonceVerification -- read-only filters on the signed-in desk.
	$get = function ( $key ) {
		return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
	};
	// phpcs:enable
	$day = function ( $value ) {
		$d = DateTime::createFromFormat( '!Y-m-d', $value );
		return $d && $d->format( 'Y-m-d' ) === $value ? $value : '';
	};
	$f = array(
		'by'      => 'added' === $get( 'by' ) ? '' : 'fit', // fitted is the default: it is the date the list shows
		'period'  => array_key_exists( $get( 'period' ), surface_shield_desk_periods() ) ? $get( 'period' ) : '',
		'from'    => $day( $get( 'from' ) ),
		'to'      => $day( $get( 'to' ) ),
		'status'  => array_key_exists( $get( 'status' ), surface_shield_desk_statuses() ) ? $get( 'status' ) : '',
		'product' => in_array( $get( 'product' ), wp_list_pluck( array_merge( surface_shield_products(), surface_shield_coatings() ), 'id' ), true ) ? $get( 'product' ) : '',
		'sort'    => array_key_exists( $get( 'sort' ), surface_shield_desk_sorts() ) ? $get( 'sort' ) : '',
	);
	// "Any time" chosen on the form: forget the dates left in the From/To boxes.
	if ( isset( $_GET['period'] ) && '' === $get( 'period' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$f['from'] = '';
		$f['to']   = '';
	}
	$preset = surface_shield_desk_period( $f['period'] );
	if ( $preset ) {
		list( $f['from'], $f['to'] ) = $preset;
	} else {
		$f['period'] = $f['from'] || $f['to'] ? 'custom' : '';
	}
	// One date typed (From or To alone) means that day only, not "from" or "until" it.
	if ( $f['from'] xor $f['to'] ) {
		$f['from'] = $f['from'] ? $f['from'] : $f['to'];
		$f['to']   = $f['from'];
	}
	if ( $f['from'] && $f['to'] && $f['from'] > $f['to'] ) {
		list( $f['from'], $f['to'] ) = array( $f['to'], $f['from'] );
	}
	return $f;
}

/**
 * The filters as query args, for paging and export links.
 *
 * @param array $f surface_shield_desk_filters().
 * @return array
 */
function surface_shield_desk_filter_args( $f ) {
	$args = array_intersect_key( $f, array_flip( array( 'by', 'period', 'status', 'product', 'sort' ) ) );
	if ( 'custom' === $f['period'] ) {
		$args += array( 'from' => $f['from'], 'to' => $f['to'] );
	}
	$args = array_filter( $args );
	unset( $args['by'] ); // fitted is the default and stays out of the address
	if ( '' === $f['by'] ) {
		$args['by'] = 'added';
	}
	return $args;
}

/**
 * Narrow and order a desk list query by the filters.
 *
 * @param array $args WP_Query args.
 * @param array $base The post type and statuses alone.
 * @param array $f    surface_shield_desk_filters().
 * @return array
 */
function surface_shield_desk_filter_query( $args, $base, $f ) {
	$sort = surface_shield_desk_sorts()[ $f['sort'] ];
	if ( 'fit' === $sort[1] ) {
		$args['meta_key'] = '_ss_fit_date'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$args['orderby']  = array( 'meta_value' => $sort[2], 'date' => 'DESC' );
	} else {
		$args['orderby'] = $sort[1];
		$args['order']   = $sort[2];
	}
	$meta = array();
	if ( $f['product'] ) {
		$meta[] = array( 'key' => '_ss_product', 'value' => $f['product'] );
	}
	if ( $f['from'] || $f['to'] ) {
		if ( 'fit' === $f['by'] ) {
			$meta[] = array( 'key' => '_ss_fit_date', 'value' => array( $f['from'] ? $f['from'] : '1000-01-01', $f['to'] ? $f['to'] : '9999-12-31' ), 'compare' => 'BETWEEN', 'type' => 'DATE' );
		} else {
			$args['date_query'] = array( array_filter( array( 'after' => $f['from'], 'before' => $f['to'] ) ) + array( 'inclusive' => true ) );
		}
	}
	if ( $meta ) {
		$args['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	}
	if ( $f['status'] ) {
		// ponytail: worked out record by record (years come from each product);
		// fine to a few thousand, store an _ss_expires date if it grows past that.
		$ids = array();
		foreach ( get_posts( $base + array( 'numberposts' => -1 ) ) as $p ) {
			$status = surface_shield_desk_status( surface_shield_warranty_for( $p ) );
			if ( $status === $f['status'] || ( 'active' === $f['status'] && 'soon' === $status ) ) {
				$ids[] = $p->ID;
			}
		}
		$ids              = isset( $args['post__in'] ) ? array_intersect( $args['post__in'], $ids ) : $ids;
		$args['post__in'] = $ids ? array_values( $ids ) : array( 0 );
	}
	return $args;
}

/**
 * One line saying what an export holds, for the PDF's heading.
 *
 * @param array $desk The desk state.
 * @param int   $n    Rows.
 * @return string
 */
function surface_shield_desk_export_summary( $desk, $n ) {
	$f     = $desk['filters'];
	$fmt   = get_option( 'date_format' );
	$parts = array( sprintf( /* translators: %d: rows */ _n( '%d installation', '%d installations', $n, 'surface-shield' ), $n ) );
	if ( $f['from'] || $f['to'] ) {
		$range   = ( $f['from'] ? date_i18n( $fmt, strtotime( $f['from'] ) ) : '…' ) . ' – ' . ( $f['to'] ? date_i18n( $fmt, strtotime( $f['to'] ) ) : '…' );
		$parts[] = ( 'fit' === $f['by'] ? __( 'Fitted', 'surface-shield' ) : __( 'Added', 'surface-shield' ) ) . ' ' . $range;
	}
	if ( ! empty( $desk['filter'] ) ) {
		$parts[] = surface_shield_place_label( get_term( $desk['filter'], 'ss_place' ) );
	} elseif ( $desk['who'] ) {
		$parts[] = $desk['who'];
	}
	if ( $f['status'] ) {
		$parts[] = surface_shield_desk_statuses()[ $f['status'] ];
	}
	if ( $f['product'] ) {
		$parts[] = surface_shield_label( wp_list_filter( array_merge( surface_shield_products(), surface_shield_coatings() ), array( 'id' => $f['product'] ) ) ? current( wp_list_filter( array_merge( surface_shield_products(), surface_shield_coatings() ), array( 'id' => $f['product'] ) ) ) : array( 'name' => $f['product'] ) );
	}
	if ( '' !== $desk['q'] ) {
		$parts[] = '“' . $desk['q'] . '”';
	}
	/* translators: 1: date and time, 2: username */
	$parts[] = sprintf( __( 'Exported %1$s by %2$s', 'surface-shield' ), date_i18n( $fmt . ', ' . get_option( 'time_format' ) ), surface_shield_desk_user() );
	return implode( ' · ', $parts );
}

/**
 * A spreadsheet cell that Excel will not run as a formula (phone numbers such
 * as +91… stay as typed).
 *
 * @param string $value Cell.
 * @return string
 */
function surface_shield_cell_safe( $value ) {
	$value = (string) $value;
	return preg_match( '/^[=+\-@\t\r]/', $value ) && ! preg_match( '/^[+\-]?[\d\s]+$/', $value ) ? "'" . $value : $value;
}

/**
 * Send the filtered installations as a .csv, an .xlsx or a printable page
 * (the browser's "Save as PDF"), then stop.
 *
 * ponytail: PDF is the browser's own print-to-PDF; a PDF library only if a
 * file must be made without a browser (e.g. emailed by the server).
 *
 * @param string    $format 'csv', 'xlsx' or 'pdf'.
 * @param WP_Post[] $posts  Installations.
 * @param array     $desk   The desk state.
 */
function surface_shield_desk_export( $format, $posts, $desk ) {
	$stamp = get_option( 'date_format' ) . ', ' . get_option( 'time_format' );
	$heads = array( 'Reference', 'Customer', 'Email', 'Phone', 'Product', 'Name and model', 'Registration No/VIN', 'Vehicle colour', 'Coverage area', 'Location', 'Date of installation', 'Warranty until', 'Status', 'Created on', 'Created by', 'Price charged', 'Certificate' );
	$label = array( 'active' => 'Active', 'soon' => 'Ends soon', 'expired' => 'Expired', '' => '' );
	$rows  = array();
	update_meta_cache( 'post', wp_list_pluck( $posts, 'ID' ) );
	foreach ( $posts as $p ) {
		$m     = function ( $key ) use ( $p ) {
			return (string) get_post_meta( $p->ID, '_ss_' . $key, true );
		};
		$w     = surface_shield_warranty_for( $p );
		$model = '' === $m( 'model' ) . $m( 'reg_no' ) ? $m( 'vehicle' ) : $m( 'model' );
		$by    = $m( 'created_by' );
		$rows[] = array( $m( 'reference' ), $p->post_title, $m( 'email' ), $m( 'phone' ), $w ? $w['product'] : '', $model, $m( 'reg_no' ), $m( 'colour' ), $m( 'coverage' ), $m( 'location' ), $w ? $w['fit_date'] : '', $w ? $w['expires'] : '', $label[ surface_shield_desk_status( $w ) ], get_the_date( $stamp, $p ), '' !== $by ? $by : 'Not recorded', $m( 'price' ), surface_shield_cert_url( $p ) );
	}
	$name = sanitize_file_name( strtolower( surface_shield_brand() ) . '-installations-' . current_time( 'Y-m-d-Hi' ) );

	if ( 'csv' === $format ) {
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $name . '.csv"' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // So Excel reads it as UTF-8.
		fputcsv( $out, $heads );
		foreach ( $rows as $r ) {
			fputcsv( $out, array_map( 'surface_shield_cell_safe', $r ) );
		}
		fclose( $out );
		return;
	}

	if ( 'xlsx' === $format ) {
		$file = surface_shield_xlsx_write( $heads, $rows, count( $heads ) - 1, count( $heads ) - 2 );
		if ( ! $file ) {
			wp_die( esc_html__( 'Excel export needs the ZipArchive PHP extension. Use CSV instead.', 'surface-shield' ) );
		}
		header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
		header( 'Content-Disposition: attachment; filename="' . $name . '.xlsx"' );
		header( 'Content-Length: ' . filesize( $file ) );
		readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		unlink( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		return;
	}

	// PDF: a print-ready page that opens the print dialog; links stay clickable in the saved PDF.
	$cols = array( 0, 1, 2, 3, 4, 5, 6, 9, 10, 11, 12, 13, 14, 15 );
	?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( $name ); ?></title>
<style>
	@page { size: A4 landscape; margin: 10mm; }
	body { margin: 1.5rem; font: 9pt/1.35 system-ui, -apple-system, "Segoe UI", Arial, sans-serif; color: #111; }
	h1 { margin: 0 0 0.2rem; font-size: 14pt; }
	p { margin: 0 0 0.8rem; color: #444; }
	table { width: 100%; border-collapse: collapse; }
	th, td { padding: 0.3rem 0.4rem; border: 1px solid #ccc; text-align: left; vertical-align: top; }
	th { background: #eee; }
	thead { display: table-header-group; }
	tr { break-inside: avoid; }
	a { color: #0645ad; }
	.bar { margin-bottom: 1rem; }
	.bar button { padding: 0.5rem 1rem; font: inherit; font-size: 11pt; cursor: pointer; }
	@media print { body { margin: 0; } .bar { display: none; } }
</style>
</head>
<body>
<div class="bar"><button type="button" onclick="window.print()"><?php esc_html_e( 'Save as PDF / Print', 'surface-shield' ); ?></button></div>
<h1><?php echo esc_html( surface_shield_brand() . ' — ' . __( 'Installations', 'surface-shield' ) ); ?></h1>
<p><?php echo esc_html( surface_shield_desk_export_summary( $desk, count( $rows ) ) ); ?></p>
<table>
	<thead><tr><?php foreach ( $cols as $c ) : ?><th><?php echo esc_html( $heads[ $c ] ); ?></th><?php endforeach; ?><th><?php echo esc_html( $heads[16] ); ?></th></tr></thead>
	<tbody>
	<?php foreach ( $rows as $r ) : ?>
		<tr><?php foreach ( $cols as $c ) : ?><td><?php echo esc_html( $r[ $c ] ); ?></td><?php endforeach; ?><td><?php if ( $r[16] ) : ?><a href="<?php echo esc_url( $r[16] ); ?>"><?php esc_html_e( 'Open certificate', 'surface-shield' ); ?></a><?php endif; ?></td></tr>
	<?php endforeach; ?>
	</tbody>
</table>
<script>window.addEventListener( 'load', function () { window.print(); } );</script>
</body>
</html>
	<?php
}

/**
 * Write rows to a one-sheet .xlsx: bold, frozen heading row; the link column as
 * clickable HYPERLINK cells. Every other cell is text, so phone numbers and
 * references keep their leading zeros.
 *
 * @param string[] $heads    Heading row.
 * @param array[]  $rows     Rows of strings.
 * @param int      $link_col Index of the URL column.
 * @param int      $num_col  Index of a column written as numbers (the price), or -1.
 * @return string|false Temp file path.
 */
function surface_shield_xlsx_write( $heads, $rows, $link_col, $num_col = -1 ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return false;
	}
	$x    = function ( $s ) {
		// Strip characters XML 1.0 cannot hold, then escape.
		return htmlspecialchars( preg_replace( '/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', (string) $s ), ENT_XML1 | ENT_QUOTES, 'UTF-8' );
	};
	$col  = function ( $i ) {
		return ( $i >= 26 ? chr( 64 + intdiv( $i, 26 ) ) : '' ) . chr( 65 + $i % 26 );
	};
	$data = '';
	foreach ( array_merge( array( $heads ), $rows ) as $n => $row ) {
		$data .= '<row r="' . ( $n + 1 ) . '">';
		foreach ( array_values( $row ) as $i => $v ) {
			$ref = $col( $i ) . ( $n + 1 );
			if ( $n && $i === $link_col && '' !== $v ) {
				$data .= '<c r="' . $ref . '" s="2" t="str"><f>' . $x( 'HYPERLINK("' . str_replace( '"', '""', $v ) . '","' . str_replace( '"', '""', $v ) . '")' ) . '</f><v>' . $x( $v ) . '</v></c>';
			} elseif ( $n && $i === $num_col && is_numeric( $v ) ) {
				$data .= '<c r="' . $ref . '"><v>' . ( $v + 0 ) . '</v></c>';
			} else {
				$data .= '<c r="' . $ref . '"' . ( $n ? '' : ' s="1"' ) . ' t="inlineStr"><is><t xml:space="preserve">' . $x( $v ) . '</t></is></c>';
			}
		}
		$data .= '</row>';
	}
	$ns   = 'xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"';
	$rel  = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
	$head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
	$path = tempnam( get_temp_dir(), 'desk' );
	$zip  = new ZipArchive();
	if ( true !== $zip->open( $path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		return false;
	}
	$zip->addFromString( '[Content_Types].xml', $head . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>' );
	$zip->addFromString( '_rels/.rels', $head . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="' . $rel . '/officeDocument" Target="xl/workbook.xml"/></Relationships>' );
	$zip->addFromString( 'xl/workbook.xml', $head . '<workbook ' . $ns . ' xmlns:r="' . $rel . '"><sheets><sheet name="Installations" sheetId="1" r:id="rId1"/></sheets></workbook>' );
	$zip->addFromString( 'xl/_rels/workbook.xml.rels', $head . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="' . $rel . '/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="' . $rel . '/styles" Target="styles.xml"/></Relationships>' );
	$zip->addFromString( 'xl/styles.xml', $head . '<styleSheet ' . $ns . '><fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font><font><u/><sz val="11"/><color rgb="FF0563C1"/><name val="Calibri"/></font></fonts><fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/><xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>' );
	$zip->addFromString( 'xl/worksheets/sheet1.xml', $head . '<worksheet ' . $ns . '><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols><col min="1" max="' . count( $heads ) . '" width="20" customWidth="1"/></cols><sheetData>' . $data . '</sheetData></worksheet>' );
	$zip->close();
	return $path;
}
