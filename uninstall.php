<?php
/**
 * Removes the plugin's option when the plugin is deleted, on every site of a network.
 *
 * @package webtoall
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Deletes the option here and, on multisite, on every site.
 *
 * @return void
 */
function webtoall_uninstall() {
	delete_option( 'webtoall_settings' );

	if ( ! is_multisite() ) {
		return;
	}

	$webtoall_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $webtoall_site_ids as $webtoall_site_id ) {
		switch_to_blog( $webtoall_site_id );
		delete_option( 'webtoall_settings' );
		restore_current_blog();
	}
}

webtoall_uninstall();
