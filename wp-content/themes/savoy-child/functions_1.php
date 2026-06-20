<?php
/**
 * Savoy Child Theme functions.
 *
 * @package Savoy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Enqueue parent and child theme stylesheets.
 *
 * Savoy loads its main stylesheet with the handle "nm-core" (see the parent
 * theme's functions.php). We load the child style.css after it so child rules
 * override the parent.
 */
function savoy_child_enqueue_styles() {
	wp_enqueue_style(
		'savoy-child-style',
		get_stylesheet_uri(),
		array( 'nm-core' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'savoy_child_enqueue_styles', 20 );

/* =====================================================================
 * Add your custom PHP functions below this line.
 * ===================================================================== */
