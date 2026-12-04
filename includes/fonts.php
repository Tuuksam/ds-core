<?php
/**
 * Google Fonts, served from your own server (GDPR): pick a font from the list on the Brand tab; on save the plugin
 * downloads the font files (WOFF2, latin + latin-ext) ONCE into wp-content/uploads/ds-fonts and prints @font-face
 * that points there. Visitors never connect to Google. Only the two chosen fonts are kept on the server.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** [ family => [ category, spec ] ] from assets/google-fonts.json (refresh with design-system/fetch_fonts.py). */
function ds_core_google_fonts() {
	static $list = null;
	if ( null === $list ) {
		$list = [];
		$rows = json_decode( (string) file_get_contents( DS_CORE_DIR . 'assets/google-fonts.json' ), true );
		foreach ( (array) $rows as $row ) {
			$list[ $row[0] ] = [ $row[1], $row[2] ];
		}
	}
	return $list;
}

/** First family of a font value: '"Inter", sans-serif' -> 'Inter'. */
function ds_core_font_primary( $value ) {
	$first = explode( ',', (string) $value )[0];
	return trim( $first, " \t\"'" );
}

/** Font value -> CSS font-family. A bare Google font name gets a matching fallback; anything else is used as typed. */
function ds_core_font_stack( $value ) {
	$value = trim( (string) $value );
	$list  = ds_core_google_fonts();
	if ( '' !== $value && false === strpos( $value, ',' ) && isset( $list[ trim( $value, "\"' " ) ] ) ) {
		$name    = trim( $value, "\"' " );
		$generic = [ 'Serif' => 'serif', 'Monospace' => 'monospace', 'Handwriting' => 'cursive' ][ $list[ $name ][0] ] ?? 'sans-serif';
		return '"' . $name . '", ' . $generic;
	}
	return $value;
}

function ds_core_fonts_dir() {
	$u = wp_upload_dir();
	return [ trailingslashit( $u['basedir'] ) . 'ds-fonts/', trailingslashit( $u['baseurl'] ) . 'ds-fonts/' ];
}

/** Families chosen in the brand settings that are Google fonts (max 2). */
function ds_core_fonts_in_use( $brand = null ) {
	$brand = $brand ?: ds_core_brand();
	$list  = ds_core_google_fonts();
	$out   = [];
	foreach ( [ 'font_body', 'font_heading' ] as $k ) {
		$n = ds_core_font_primary( $brand[ $k ] ?? '' );
		if ( '' !== $n && isset( $list[ $n ] ) ) {
			$out[ $n ] = true;
		}
	}
	return array_keys( $out );
}

/** Download one family. Returns [ 'css' => ..., 'files' => [ names ], 'preload' => url ] or a string with the error. */
function ds_core_font_install( $family ) {
	$list = ds_core_google_fonts();
	if ( ! isset( $list[ $family ] ) ) {
		return 'Unknown font.';
	}
	[ $dir, $url ] = ds_core_fonts_dir();
	if ( ! wp_mkdir_p( $dir ) ) {
		return 'Cannot create ' . $dir;
	}
	$api = 'https://fonts.googleapis.com/css2?family=' . str_replace( '%20', '+', rawurlencode( $family ) ) . ':wght@' . $list[ $family ][1] . '&display=swap';
	$res = wp_remote_get( $api, [ 'timeout' => 20, 'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36' ] ); // a modern user agent makes Google answer with WOFF2
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return 'Google Fonts did not answer (' . ( is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res ) ) . ').';
	}
	preg_match_all( '#/\*\s*([a-z0-9-]+)\s*\*/\s*@font-face\s*\{([^}]*)\}#', wp_remote_retrieve_body( $res ), $blocks, PREG_SET_ORDER );
	$slug  = sanitize_title( $family );
	$css   = '';
	$files = [];
	$pre   = '';
	foreach ( $blocks as $b ) {
		$subset = $b[1];
		if ( ! in_array( $subset, [ 'latin', 'latin-ext' ], true ) ) {
			continue; // Latin covers English, German, Estonian ... (õ ä ö ü are in latin / latin-ext)
		}
		$body = $b[2];
		if ( ! preg_match( '#url\((https://fonts\.gstatic\.com/[^)\s]+\.woff2)\)#', $body, $src ) || ! preg_match( '/font-weight:\s*([0-9 ]+);/', $body, $w ) ) {
			continue;
		}
		$style = preg_match( '/font-style:\s*(\w+);/', $body, $s ) ? $s[1] : 'normal';
		$range = preg_match( '/unicode-range:\s*([^;]+);/', $body, $r ) ? trim( $r[1] ) : '';
		$name  = $slug . '-' . $subset . '-' . str_replace( ' ', '-', trim( $w[1] ) ) . ( 'normal' === $style ? '' : '-' . $style ) . '.woff2';
		$file  = wp_remote_get( $src[1], [ 'timeout' => 30 ] );
		if ( is_wp_error( $file ) || 200 !== wp_remote_retrieve_response_code( $file ) || 'wOF2' !== substr( wp_remote_retrieve_body( $file ), 0, 4 ) ) {
			return 'Could not download ' . $name . '.';
		}
		file_put_contents( $dir . $name, wp_remote_retrieve_body( $file ) );
		$files[] = $name;
		$css    .= "@font-face{font-family:'" . $family . "';font-style:" . $style . ';font-weight:' . trim( $w[1] ) . ';font-display:swap;src:url(' . $url . $name . ") format('woff2');" . ( $range ? 'unicode-range:' . $range . ';' : '' ) . "}\n";
		if ( 'latin' === $subset && 'normal' === $style && '' === $pre ) {
			$pre = $url . $name;
		}
	}
	if ( ! $files ) {
		return 'No font files found for ' . $family . '.';
	}
	return [ 'css' => $css, 'files' => $files, 'preload' => $pre ];
}

/** After saving the brand settings: download what is chosen and missing, delete what is no longer chosen. */
function ds_core_fonts_sync( $brand ) {
	$store = (array) get_option( 'ds_core_fonts', [] );
	$want  = ds_core_fonts_in_use( $brand );
	[ $dir ] = ds_core_fonts_dir();
	foreach ( $want as $family ) {
		if ( isset( $store[ $family ] ) ) {
			continue;
		}
		$r = ds_core_font_install( $family );
		if ( is_array( $r ) ) {
			$store[ $family ] = $r;
			add_settings_error( 'ds_core_brand', 'ds_font_' . sanitize_key( $family ), $family . ' is now stored on your server (' . count( $r['files'] ) . ' files). Visitors do not connect to Google.', 'success' );
		} else {
			add_settings_error( 'ds_core_brand', 'ds_font_' . sanitize_key( $family ), $family . ' was not downloaded: ' . $r . ' The font stays inactive until this works; save again to retry.', 'error' );
		}
	}
	foreach ( array_diff( array_keys( $store ), $want ) as $old ) {
		foreach ( $store[ $old ]['files'] ?? [] as $f ) {
			@unlink( $dir . basename( $f ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		unset( $store[ $old ] );
	}
	update_option( 'ds_core_fonts', $store, false );
}

/** @font-face CSS of the chosen fonts that are on the server. */
function ds_core_fonts_css() {
	$store = (array) get_option( 'ds_core_fonts', [] );
	$css   = '';
	foreach ( ds_core_fonts_in_use() as $family ) {
		$css .= $store[ $family ]['css'] ?? '';
	}
	return $css;
}

add_action( 'wp_head', function () {
	$css = ds_core_fonts_css();
	if ( '' === $css ) {
		return;
	}
	$store = (array) get_option( 'ds_core_fonts', [] );
	$body  = ds_core_font_primary( ds_core_brand()['font_body'] );
	if ( ! empty( $store[ $body ]['preload'] ) ) {
		echo '<link rel="preload" href="' . esc_url( $store[ $body ]['preload'] ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo '<style id="ds-fonts">' . $css . "</style>\n"; // built from downloaded font data, never from user input
}, 5 );

/** Status line under a font field on the Brand tab. */
function ds_core_font_status( $value ) {
	$name = ds_core_font_primary( $value );
	if ( '' === $name || ! isset( ds_core_google_fonts()[ $name ] ) ) {
		return '' === $name ? '' : 'Not in the Google Fonts list: used as typed (the font must exist on the visitor\'s device or be loaded elsewhere).';
	}
	$store = (array) get_option( 'ds_core_fonts', [] );
	return isset( $store[ $name ] ) ? '✓ Google font, stored on this server (' . count( $store[ $name ]['files'] ) . ' files).' : 'Google font: will be downloaded to this server when you save.';
}
