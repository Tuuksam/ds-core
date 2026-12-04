<?php
/** Brand settings (the ONLY thing that differs per client) + settings page. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DS_CORE_RADII = [ 'xs', 's', 'm', 'l', 'xl', 'xxl' ];

function ds_core_brand() {
	return wp_parse_args( get_option( 'ds_core_brand', [] ), [
		'primary'      => '#4361EE',
		'secondary'    => '',
		'dark'         => '',
		'font_body'    => '',
		'font_heading' => '',
		'radius_media' => 'l',
		'radius_card'  => 'l',
		'custom_css'   => '',
	] );
}

/** CSS that overrides the defaults. Printed after the tokens. */
function ds_core_brand_css() {
	$b   = ds_core_brand();
	$css = ":root {\n";
	$css .= '  --brand-primary: ' . $b['primary'] . ";\n";
	if ( $b['secondary'] ) {
		$css .= '  --brand-secondary: ' . $b['secondary'] . ";\n";
	}
	if ( $b['dark'] ) {
		$css .= '  --brand-dark: ' . $b['dark'] . ";\n";
	}
	if ( $b['font_body'] ) {
		$css .= '  --brand-font-body: ' . ds_core_font_stack( $b['font_body'] ) . ";\n";
	}
	if ( $b['font_heading'] ) {
		$css .= '  --brand-font-heading: ' . ds_core_font_stack( $b['font_heading'] ) . ";\n";
	}
	$css .= '  --radius-media: var(--radius-' . $b['radius_media'] . ");\n";
	$css .= '  --radius-card: var(--radius-' . $b['radius_card'] . ");\n";
	if ( function_exists( 'ds_core_style_tokens' ) ) {
		$css .= ds_core_style_tokens(); // Style tab choices; the advanced token overrides below still win
	}
	foreach ( (array) get_option( 'ds_core_tokens', [] ) as $name => $value ) {
		$css .= '  ' . $name . ': ' . $value . ";\n"; // advanced token overrides (sanitized on save)
	}
	return $css . "}\n";
}

function ds_core_sanitize_brand( $in ) {
	$color = function ( $v ) {
		$v = trim( (string) $v );
		return preg_match( '/^#[0-9a-fA-F]{3,8}$/', $v ) ? $v : '';
	};
	$font = function ( $v ) {
		return trim( preg_replace( '/[^A-Za-z0-9 ,"\'_-]/', '', (string) $v ) );
	};
	$radius = function ( $v ) {
		return in_array( $v, DS_CORE_RADII, true ) ? $v : 'l';
	};
	$out = [
		'primary'      => $color( $in['primary'] ?? '' ) ?: '#4361EE',
		'secondary'    => $color( $in['secondary'] ?? '' ),
		'dark'         => $color( $in['dark'] ?? '' ),
		'font_body'    => $font( $in['font_body'] ?? '' ),
		'font_heading' => $font( $in['font_heading'] ?? '' ),
		'radius_media' => $radius( $in['radius_media'] ?? 'l' ),
		'radius_card'  => $radius( $in['radius_card'] ?? 'l' ),
		'custom_css'   => wp_strip_all_tags( (string) ( $in['custom_css'] ?? '' ) ),
	];
	ds_core_fonts_sync( $out ); // downloads the chosen Google fonts to this server
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return $out;
}

add_action( 'admin_init', function () {
	register_setting( 'ds_core', 'ds_core_brand', [ 'sanitize_callback' => 'ds_core_sanitize_brand' ] );
} );

add_action( 'admin_menu', function () {
	add_options_page( 'Design System', 'Design System', 'manage_options', 'ds-core', 'ds_core_render_page' );
} );

function ds_core_render_page() {
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'style'; // phpcs:ignore WordPress.Security.NonceVerification
	$tabs = [ 'style' => 'Style', 'brand' => 'Brand', 'tokens' => 'Advanced tokens', 'source' => 'Source & export' ];
	echo '<div class="wrap"><h1>Design System</h1><nav class="nav-tab-wrapper">';
	foreach ( $tabs as $k => $label ) {
		printf( '<a class="nav-tab%s" href="%s">%s</a>', $k === $tab ? ' nav-tab-active' : '', esc_url( admin_url( 'options-general.php?page=ds-core&tab=' . $k ) ), esc_html( $label ) );
	}
	echo '</nav>';
	if ( 'style' === $tab ) {
		ds_core_tab_style();
	} elseif ( 'tokens' === $tab ) {
		ds_core_tab_tokens();
	} elseif ( 'source' === $tab ) {
		ds_core_tab_source();
	} else {
		ds_core_tab_brand();
	}
	echo '</div>';
}

function ds_core_tab_brand() {
	$b = ds_core_brand();
	$f = function ( $key, $label, $type = 'text', $hint = '' ) use ( $b ) {
		$font = 0 === strpos( $key, 'font_' );
		printf( '<tr><th><label for="ds_%1$s">%2$s</label></th><td><input id="ds_%1$s" name="ds_core_brand[%1$s]" type="%3$s" value="%4$s" class="regular-text"%6$s /> <span class="description">%5$s</span>%7$s</td></tr>', esc_attr( $key ), esc_html( $label ), esc_attr( $type ), esc_attr( $b[ $key ] ), esc_html( $hint ), $font ? ' list="ds-google-fonts" autocomplete="off"' : '', $font ? '<p class="description" style="margin-top:4px">' . esc_html( ds_core_font_status( $b[ $key ] ) ) . '</p>' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput
	};
	echo '<datalist id="ds-google-fonts">';
	foreach ( array_keys( ds_core_google_fonts() ) as $family ) {
		echo '<option value="' . esc_attr( $family ) . '"></option>';
	}
	echo '</datalist>';
	$r = function ( $key, $label, $hint ) use ( $b ) {
		echo '<tr><th><label for="ds_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td><select id="ds_' . esc_attr( $key ) . '" name="ds_core_brand[' . esc_attr( $key ) . ']">';
		foreach ( DS_CORE_RADII as $s ) {
			printf( '<option value="%1$s"%2$s>%1$s</option>', esc_attr( $s ), selected( $b[ $key ], $s, false ) );
		}
		echo '</select> <span class="description">' . esc_html( $hint ) . '</span></td></tr>';
	};
	echo '<p>Version <code>' . esc_html( DS_CORE_VERSION ) . '</code>. Only the primary color is required; the others are derived when empty.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'ds_core' );
	echo '<table class="form-table" role="presentation">';
	$f( 'primary', 'Primary color', 'color', 'Required. Text on it turns white or black automatically.' );
	$f( 'secondary', 'Accent color', 'text', 'Optional, e.g. #EE447A' );
	$f( 'dark', 'Dark color', 'text', 'Optional, for dark sections and headings' );
	$f( 'font_body', 'Body font', 'text', 'Start typing to pick a Google font (stored on your server, GDPR-safe) or enter your own font stack.' );
	$f( 'font_heading', 'Heading font', 'text', 'Same list. Empty = same as body font.' );
	$r( 'radius_media', 'Image corners', 'Size step: xs … xxl (m = 16px, l = 24px)' );
	$r( 'radius_card', 'Card corners', 'Keep equal to the image corners, or one step larger' );
	echo '<tr><th><label for="ds_custom_css">Custom CSS</label></th><td><textarea id="ds_custom_css" name="ds_core_brand[custom_css]" rows="12" class="large-text code" spellcheck="false">' . esc_textarea( $b['custom_css'] ) . '</textarea><p class="description">This site only. Loaded after all system classes; plugin updates never touch it.</p></td></tr>';
	echo '</table>';
	submit_button();
	echo '</form>';
}
