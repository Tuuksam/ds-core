<?php
/**
 * Updates from the public GitHub repo (no token, nothing secret on the site).
 * Works like any plugin update: WordPress shows "update available". If GitHub is unreachable nothing happens.
 * Turn off with define( 'DS_CORE_DISABLE_UPDATES', true ); in wp-config.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DS_CORE_REPO = 'Tuuksam/ds-core';

/** Latest release as [ 'version' => ..., 'zip' => ..., 'url' => ... ] or null. Cached for 12 hours. */
function ds_core_latest_release( $force = false ) {
	if ( defined( 'DS_CORE_DISABLE_UPDATES' ) && DS_CORE_DISABLE_UPDATES ) {
		return null;
	}
	$cached = get_site_transient( 'ds_core_latest' );
	if ( ! $force && false !== $cached ) {
		return $cached ?: null;
	}
	$res = wp_remote_get( 'https://api.github.com/repos/' . DS_CORE_REPO . '/releases/latest', [
		'timeout' => 5,
		'headers' => [ 'Accept' => 'application/vnd.github+json', 'User-Agent' => 'ds-core-updater' ],
	] );
	$out = null;
	if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
		$j = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! empty( $j['tag_name'] ) ) {
			$zip = '';
			foreach ( $j['assets'] ?? [] as $a ) {
				if ( 'ds-core.zip' === ( $a['name'] ?? '' ) ) {
					$zip = $a['browser_download_url'];
				}
			}
			if ( $zip ) {
				$out = [ 'version' => ltrim( $j['tag_name'], 'v' ), 'zip' => $zip, 'url' => $j['html_url'] ?? '', 'notes' => $j['body'] ?? '' ];
			}
		}
	}
	set_site_transient( 'ds_core_latest', $out ?: '', $out ? 12 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $out;
}

add_filter( 'pre_set_site_transient_update_plugins', function ( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}
	$rel  = ds_core_latest_release();
	$file = 'ds-core/ds-core.php';
	if ( $rel && version_compare( $rel['version'], DS_CORE_VERSION, '>' ) ) {
		$transient->response[ $file ] = (object) [
			'id'          => 'github.com/' . DS_CORE_REPO,
			'slug'        => 'ds-core',
			'plugin'      => $file,
			'new_version' => $rel['version'],
			'url'         => $rel['url'],
			'package'     => $rel['zip'],
		];
	}
	return $transient;
} );

add_filter( 'plugins_api', function ( $res, $action, $args ) {
	if ( 'plugin_information' !== $action || ( $args->slug ?? '' ) !== 'ds-core' ) {
		return $res;
	}
	$rel = ds_core_latest_release();
	if ( ! $rel ) {
		return $res;
	}
	return (object) [
		'name'          => 'Design System Core',
		'slug'          => 'ds-core',
		'version'       => $rel['version'],
		'download_link' => $rel['zip'],
		'sections'      => [ 'changelog' => nl2br( esc_html( $rel['notes'] ) ) ],
	];
}, 10, 3 );
