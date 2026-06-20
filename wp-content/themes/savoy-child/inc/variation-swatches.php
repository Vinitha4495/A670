<?php
/**
 * Variation swatches for custom (product-level) attributes.
 *
 * Savoy's "Custom Controls" feature (theme option: product_custom_controls)
 * renders button / color / image swatches for variable products, but ONLY for
 * GLOBAL taxonomy attributes (pa_*) — see nm_variation_attribute_options() in
 * ../savoy/includes/woocommerce/woocommerce-attribute-functions.php. It bails
 * out for custom, product-level attributes (is_taxonomy = 0).
 *
 * The products on this site (e.g. Retatrutide: Strength / Package) use custom
 * attributes, so they stay as plain dropdowns. This filter emits the *same*
 * markup Savoy uses (`<div class="nm-select-hidden">…select…</div>` followed by
 * `<ul class="nm-variation-control nm-variation-control-size">…`), so the parent
 * theme's existing swatch CSS (shop.css) and JS (nm-shop.js) handle the styling
 * and click→select syncing automatically — no extra CSS/JS needed.
 *
 * This matches oathresearch.com, which runs the same Savoy theme with this
 * feature enabled.
 *
 * @package Savoy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render label swatches for custom (non-taxonomy) variation attributes.
 *
 * Runs at priority 20, after Savoy's own renderer (priority 10) which handles
 * global attributes and returns the markup untouched for custom ones.
 *
 * @param string $html The dropdown/swatch HTML produced so far.
 * @param array  $args Arguments from wc_dropdown_variation_attribute_options().
 * @return string
 */
function savoy_child_custom_attribute_swatches( $html, $args ) {
	global $nm_theme_options;

	// Only when Savoy's custom controls are enabled (so the swatch CSS/JS load
	// and the form carries the `nm-no-select` class that hides the raw select).
	if ( empty( $nm_theme_options['product_custom_controls'] ) ) {
		return $html;
	}

	$attribute = isset( $args['attribute'] ) ? $args['attribute'] : '';
	if ( '' === $attribute ) {
		return $html;
	}

	// Global taxonomy attributes (pa_*) are already handled by the parent theme.
	if ( taxonomy_exists( $attribute ) ) {
		return $html;
	}

	$product  = isset( $args['product'] ) ? $args['product'] : null;
	$options  = isset( $args['options'] ) ? $args['options'] : array();
	$selected = isset( $args['selected'] ) ? $args['selected'] : '';

	// Resolve option values for the custom attribute if not passed in.
	if ( empty( $options ) && $product instanceof WC_Product && $attribute ) {
		$product_attributes = $product->get_variation_attributes();
		$key                = 'attribute_' . sanitize_title( $attribute );
		if ( isset( $product_attributes[ $attribute ] ) ) {
			$options = $product_attributes[ $attribute ];
		} elseif ( isset( $product_attributes[ $key ] ) ) {
			$options = $product_attributes[ $key ];
		}
	}

	if ( empty( $options ) || ! is_array( $options ) ) {
		return $html;
	}

	// Hide the original <select> (Savoy CSS targets `.nm-select-hidden`) and
	// build the label swatch list. Markup mirrors the parent theme exactly so
	// nm-shop.js binds the click→select syncing for us.
	$swatches  = '<div class="nm-select-hidden">' . $html . '</div>';
	$swatches .= '<ul class="nm-variation-control nm-variation-control-size">';

	foreach ( $options as $option ) {
		$option_name    = esc_html( apply_filters( 'woocommerce_variation_option_name', $option, null, $attribute, $product ) );
		$selected_class = ( '' !== $selected && sanitize_title( $selected ) === sanitize_title( $option ) ) ? ' selected' : '';

		$swatches .= '<li class="nm-variation-option' . $selected_class . '" data-value="' . esc_attr( $option ) . '">';
		$swatches .= '<span>' . $option_name . '</span>';
		$swatches .= '</li>';
	}

	$swatches .= '</ul>';

	return $swatches;
}
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'savoy_child_custom_attribute_swatches', 20, 2 );

/**
 * Enqueue the single-option-row collapser on product pages.
 *
 * Depends on WooCommerce's variation form script so it runs after the form is
 * wired up. The matching `.savoy-single-option-hidden` CSS rule lives in the
 * child theme's style.css.
 */
function savoy_child_single_option_assets() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	wp_enqueue_script(
		'savoy-child-single-option',
		get_stylesheet_directory_uri() . '/assets/js/single-option.js',
		array( 'jquery', 'wc-add-to-cart-variation' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'savoy_child_single_option_assets', 30 );
