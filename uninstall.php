<?php
/**
 * Beim Löschen des Plugins: Optionen und geplante Aktionen entfernen.
 * (Talkward löscht seine Kopie der Bestellungen beim Trennen bzw. wenn die Verbindung verstummt.)
 *
 * @package Talkward
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

foreach ( array( 'talkward_verbindung', 'talkward_abgleich', 'talkward_status', 'talkward_widget_an', 'talkward_getrennt_grund' ) as $talkward_option ) {
	delete_option( $talkward_option );
}
delete_transient( 'talkward_update_info' );
delete_metadata( 'user', 0, 'talkward_state', '', true );
if ( function_exists( 'as_unschedule_all_actions' ) ) {
	as_unschedule_all_actions( '', array(), 'talkward' );
}
wp_clear_scheduled_hook( 'talkward_status' );
