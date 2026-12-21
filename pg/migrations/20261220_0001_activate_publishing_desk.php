<?php
/**
 * Activate MCP Adapter and Publishing Desk after Composer has installed them.
 *
 * Publishing Desk needs MCP Adapter active first. Its activation hook creates
 * the OAuth tables; it also creates them on the first request if they are
 * missing, so a re-run is harmless.
 */

return static function () {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	foreach ( array( 'mcp-adapter/mcp-adapter.php', 'publishing-desk/publishing-desk.php' ) as $plugin ) {
		if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
			throw new RuntimeException( "{$plugin} is missing from the assembled WordPress tree." );
		}

		if ( is_plugin_active( $plugin ) ) {
			continue;
		}

		$result = activate_plugin( $plugin );

		if ( is_wp_error( $result ) ) {
			throw new RuntimeException( "Could not activate {$plugin}: " . $result->get_error_message() );
		}
	}
};
