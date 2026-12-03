/**
 * Repaint the car in the Customizer preview while the colour is being picked.
 * The stage exposes window.SS_PAINT; on any other page there is nothing to do.
 */
( function ( api ) {
	api( 'ss_car_colour', function ( value ) {
		value.bind( function ( colour ) {
			if ( window.SS_PAINT ) {
				window.SS_PAINT( colour );
			}
		} );
	} );
}( wp.customize ) );
