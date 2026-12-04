<?php
/** Registers the class NAMES (no CSS) in the Elementor V4 class picker. Runs once per plugin version. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ds_core_register_classes() {
	if ( ! class_exists( '\Elementor\Modules\GlobalClasses\Global_Classes_Repository' ) ) {
		return false;
	}
	$data = json_decode( file_get_contents( DS_CORE_DIR . 'assets/classes.json' ), true );
	if ( empty( $data['order'] ) ) {
		return false;
	}
	$repo     = \Elementor\Modules\GlobalClasses\Global_Classes_Repository::make();
	$mine     = array_flip( $data['order'] );
	$items    = [];
	$order    = [];
	$mine_ids = [];
	// keep every class that is not part of the system (made by hand in the editor)
	foreach ( $repo->all( true )->get_items()->all() as $id => $item ) {
		$label = $item['label'] ?? '';
		if ( isset( $mine[ $label ] ) || $id === 'g-' . substr( md5( 'ds:' . $label ), 0, 7 ) ) {
			continue;
		}
		$items[ $id ] = $item;
		$order[]      = $id;
	}
	foreach ( $data['order'] as $label ) {
		$id           = 'g-' . substr( md5( 'ds:' . $label ), 0, 7 );
		$items[ $id ] = [
			'id'       => $id,
			'label'    => $label,
			'type'     => 'class',
			'variants' => [ [ 'meta' => [ 'breakpoint' => 'desktop', 'state' => null ], 'props' => [], 'custom_css' => null ] ],
		];
		$mine_ids[] = $id;
	}
	// Elementor writes the CSS in REVERSE list order: reverse so modifiers win over bases
	$repo->put( $items, array_merge( $order, array_reverse( $mine_ids ) ) );
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	return true;
}

add_action( 'admin_init', function () {
	if ( get_option( 'ds_core_registered' ) === DS_CORE_VERSION ) {
		return;
	}
	if ( ds_core_register_classes() ) {
		update_option( 'ds_core_registered', DS_CORE_VERSION, false );
	}
} );
