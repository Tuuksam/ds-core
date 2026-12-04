<?php
/**
 * Warns before the plugin is deactivated: all system classes lose their styles without it.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Warning line under the plugin on the Plugins screen.
add_filter( 'plugin_row_meta', function ( $meta, $file ) {
	if ( plugin_basename( DS_CORE_DIR . 'ds-core.php' ) === $file ) {
		$meta[] = '<strong style="color:#b32d2e">Do not deactivate: layout, colors and text of the site depend on this plugin.</strong>';
	}
	return $meta;
}, 10, 2 );

// Confirm dialog on the Deactivate link.
add_action( 'admin_footer-plugins.php', function () {
	$row = esc_js( plugin_basename( DS_CORE_DIR . 'ds-core.php' ) );
	?>
	<script>
	document.addEventListener('click', function (e) {
		var a = e.target.closest('tr[data-plugin="<?php echo $row; ?>"] .deactivate a');
		if (a && !confirm('Design System Core styles the whole site. Without it the layout breaks. Deactivate anyway?')) {
			e.preventDefault();
		}
	});
	</script>
	<?php
} );
