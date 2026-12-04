<?php
/**
 * Advanced tab: override any design token, read the generated CSS, export one static CSS file.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** All overridable tokens (name => default value), parsed from the shipped tokens.css. */
function ds_core_token_defaults() {
	$css = (string) file_get_contents( DS_CORE_DIR . 'assets/tokens.css' );
	$out = [];
	if ( preg_match_all( '/^[ \t]*(--[a-z0-9-]+)[ \t]*:[ \t]*([^;]+);/m', $css, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $row ) {
			if ( 0 === strpos( $row[1], '--_' ) || '--ds-version' === $row[1] || '--hdr-t' === $row[1] ) {
				continue;
			}
			$out[ $row[1] ] = trim( preg_replace( '#/\*.*?\*/#', '', $row[2] ) );
		}
	}
	return $out;
}

function ds_core_sanitize_tokens( $in ) {
	$known = ds_core_token_defaults();
	$out   = [];
	foreach ( (array) $in as $name => $value ) {
		$value = trim( wp_strip_all_tags( (string) $value ) );
		if ( '' === $value || preg_match( '/[{};<>\\\\]/', $value ) || ! isset( $known[ $name ] ) || strlen( $value ) > 300 || $value === $known[ $name ] ) {
			continue;
		}
		$out[ $name ] = $value;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return $out;
}

add_action( 'admin_init', function () {
	register_setting( 'ds_core_tokens', 'ds_core_tokens', [ 'sanitize_callback' => 'ds_core_sanitize_tokens' ] );
} );

function ds_core_tab_tokens() {
	$defaults = ds_core_token_defaults();
	$set      = (array) get_option( 'ds_core_tokens', [] );
	echo '<p>Override any token of the system (spacing, font sizes, widths, radii, shadows, colors, ...). Leave a field empty to use the default shown in grey. Changes apply to every class that uses the token. Values are plain CSS, e.g. <code>clamp(2rem, 1rem + 3vw, 4rem)</code>.</p>';
	echo '<p><input type="search" id="ds-token-filter" placeholder="Filter tokens, e.g. section, fs, radius" class="regular-text" /></p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'ds_core_tokens' );
	echo '<table class="widefat striped" id="ds-token-table"><thead><tr><th style="width:240px">Token</th><th>Default</th><th>Your value</th></tr></thead><tbody>';
	foreach ( $defaults as $name => $def ) {
		printf(
			'<tr><td><code>%1$s</code></td><td style="color:#787c82;font-family:monospace;font-size:12px">%2$s</td><td><input type="text" class="large-text code" name="ds_core_tokens[%1$s]" value="%3$s" /></td></tr>',
			esc_attr( $name ),
			esc_html( $def ),
			esc_attr( $set[ $name ] ?? '' )
		);
	}
	echo '</tbody></table>';
	submit_button();
	echo '</form>';
	echo '<script>document.getElementById("ds-token-filter").addEventListener("input",function(){var q=this.value.toLowerCase();document.querySelectorAll("#ds-token-table tbody tr").forEach(function(r){r.style.display=r.textContent.toLowerCase().indexOf(q)>-1?"":"none";});});</script>';
}

/** Whole system as ONE css string: tokens, brand + overrides, classes, custom CSS. */
function ds_core_export_css() {
	$out = "/* Design System Core " . DS_CORE_VERSION . " - static export */\n\n";
	$fonts = ds_core_fonts_css();
	if ( '' !== $fonts ) {
		$out .= "/* fonts (files stay in wp-content/uploads/ds-fonts) */\n" . $fonts . "\n";
	}
	$out .= file_get_contents( DS_CORE_DIR . 'assets/tokens.css' ) . "\n";
	$out .= "/* brand + token overrides */\n" . ds_core_brand_css() . "\n";
	foreach ( [ 2, 3, 4, 5, 6 ] as $n ) {
		$out .= file_get_contents( DS_CORE_DIR . "assets/classes-0$n.css" ) . "\n";
	}
	$style_rules = trim( ds_core_style_rules() );
	if ( '' !== $style_rules ) {
		$out .= "/* style tab */\n" . $style_rules . "\n";
	}
	$custom = trim( ds_core_brand()['custom_css'] );
	if ( '' !== $custom ) {
		$out .= "/* custom css */\n" . $custom . "\n";
	}
	return $out;
}

add_action( 'admin_post_ds_core_export', function () {
	if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'ds_core_export' ) ) {
		wp_die( 'Not allowed.' );
	}
	nocache_headers();
	header( 'Content-Type: text/css; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="design-system.css"' );
	echo ds_core_export_css(); // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
} );

function ds_core_tab_source() {
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=ds_core_export' ), 'ds_core_export' );
	echo '<p>The system is plain CSS. Nothing is hidden or minified: read it here, or download it as one file.</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( $url ) . '">Download design-system.css</a></p>';
	echo '<h3>Leaving the plugin</h3><p>The downloaded file contains everything the plugin prints: tokens, your brand settings and overrides, all classes and your custom CSS. To run the site without the plugin, load that file on the front end (child theme or any "custom CSS file" mechanism) <em>after</em> Elementor&#39;s styles, then deactivate the plugin. The classes in your Elementor content keep working because the file uses the same selectors.</p>';
	foreach ( [ 'tokens.css' => 'Tokens', 'classes-02.css' => 'Classes: layout', 'classes-03.css' => 'Classes: grid &amp; flex', 'classes-04.css' => 'Classes: components', 'classes-05.css' => 'Classes: text &amp; misc', 'classes-06.css' => 'Classes: content' ] as $f => $label ) {
		$css = (string) file_get_contents( DS_CORE_DIR . 'assets/' . $f );
		echo '<details style="margin:8px 0"><summary><strong>' . wp_kses_post( $label ) . '</strong> <code>' . esc_html( $f ) . '</code> (' . esc_html( size_format( strlen( $css ) ) ) . ')</summary>';
		echo '<textarea readonly class="large-text code" rows="20" spellcheck="false">' . esc_textarea( $css ) . '</textarea></details>';
	}
}
