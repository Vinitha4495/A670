/**
 * Hide single-option variation rows.
 *
 * When a variable product has an attribute with only one possible value
 * (e.g. NAD+ Strength = "500mg"), there is nothing to choose, so the row is
 * just noise. This auto-selects that value (so the variation still resolves)
 * and hides the row.
 */
( function ( $ ) {
	'use strict';

	var $form = $( 'form.variations_form' );
	if ( ! $form.length ) {
		return;
	}

	function collapseSingleOptionRows() {
		$form.find( '.variations tr' ).each( function () {
			var $tr     = $( this );
			var $select = $tr.find( 'select' ).first();
			if ( ! $select.length ) {
				return;
			}

			// Real options exclude the empty "Choose an option" placeholder.
			var $options = $select.find( 'option' ).filter( function () {
				return $( this ).val() !== '';
			} );

			if ( $options.length !== 1 ) {
				return;
			}

			var value = $options.first().val();

			// Auto-select the only value so the variation can resolve.
			if ( $select.val() !== value ) {
				$select.val( value ).trigger( 'change' );
			}

			// Reflect the selection on the (hidden) swatch markup.
			var $controls = $tr.find( 'ul.nm-variation-control li' );
			if ( $controls.length ) {
				$controls.removeClass( 'selected' ).filter( function () {
					return $( this ).attr( 'data-value' ) === value;
				} ).addClass( 'selected' );
			}

			$tr.addClass( 'savoy-single-option-hidden' );
		} );
	}

	collapseSingleOptionRows();

	// Re-apply if WooCommerce repaints the form (e.g. after "Clear").
	$form.on( 'reset_data woocommerce_update_variation_values', function () {
		// Defer so it runs after WooCommerce finishes its own update.
		window.setTimeout( collapseSingleOptionRows, 0 );
	} );
} )( jQuery );
