<?php
/**
 * Cintia English – Astra child theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CINTIA_CHILD_VERSION', '0.1.1' );

/**
 * Load the child theme's stylesheet after Astra's.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'cintia-child',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		CINTIA_CHILD_VERSION
	);
}, 15 );

/**
 * Hero statue animation: [hero_statue] shortcode and its CSS.
 */
require_once get_stylesheet_directory() . '/inc/hero-statue.php';
