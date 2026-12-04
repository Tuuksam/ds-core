<?php
/**
 * Prints the CSS in <head> in the same order as before: tokens, brand, then the classes LAST.
 * The classes must come after Elementor's base rules and page CSS (a class beats a local style).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ds_core_link( $file ) {
	$ver = DS_CORE_VERSION . '-' . filemtime( DS_CORE_DIR . 'assets/' . $file );
	echo '<link rel="stylesheet" id="ds-' . esc_attr( basename( $file, '.css' ) ) . '-css" href="' . esc_url( DS_CORE_URL . 'assets/' . $file . '?ver=' . $ver ) . '" media="all" />' . "\n";
}

add_action( 'wp_head', function () {
	ds_core_link( 'tokens.css' );
	echo '<style id="ds-brand">' . ds_core_brand_css() . '</style>' . "\n";
}, 6 );

add_action( 'wp_head', function () {
	foreach ( [ 'classes-02.css', 'classes-03.css', 'classes-04.css', 'classes-05.css', 'classes-06.css' ] as $f ) {
		ds_core_link( $f );
	}
}, 9990 );

/** Per-site custom CSS (Settings > Design System). Printed after the classes. */
add_action( 'wp_head', function () {
	$css = ds_core_brand()['custom_css'];
	if ( '' !== trim( $css ) ) {
		echo '<style id="ds-custom">' . $css . "</style>\n";
	}
}, 9995 );
