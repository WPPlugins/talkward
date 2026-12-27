<?php
/**
 * Plugin Name:       Talkward – Live Chat, AI Chatbot & Helpdesk
 * Plugin URI:        https://talkward.app/en/woocommerce/
 * Description:       Live chat for your website with a shared inbox for chat, email, WhatsApp, Instagram and Facebook. With WooCommerce, your team and the AI agent see every order right in the conversation.
 * Version:           1.2.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Talkward
 * Author URI:        https://talkward.app
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       talkward
 * WC requires at least: 8.0
 * WC tested up to:   11.2
 *
 * @package Talkward
 */

defined( 'ABSPATH' ) || exit;

define( 'TALKWARD_VERSION', '1.2.0' );
define( 'TALKWARD_FILE', __FILE__ );
define( 'TALKWARD_DIR', plugin_dir_path( __FILE__ ) );
define( 'TALKWARD_URL_PLUGIN', plugin_dir_url( __FILE__ ) );
// Talkward-Server; für Staging in wp-config.php: define( 'TALKWARD_URL', 'https://staging…' );
if ( ! defined( 'TALKWARD_URL' ) ) {
	define( 'TALKWARD_URL', 'https://chat.talkward.app' );
}

require_once TALKWARD_DIR . 'includes/class-talkward-api.php';
require_once TALKWARD_DIR . 'includes/class-talkward-sync.php';
require_once TALKWARD_DIR . 'includes/class-talkward-admin.php';
require_once TALKWARD_DIR . 'includes/class-talkward-widget.php';
// Eigene Updates nur in der Fassung von talkward.app; im Verzeichnis auf wordpress.org übernimmt WordPress (Datei fehlt dort).
if ( file_exists( TALKWARD_DIR . 'includes/class-talkward-updater.php' ) ) {
	require_once TALKWARD_DIR . 'includes/class-talkward-updater.php';
}

// High-Performance Order Storage und Warenkorb-Blöcke: kompatibel.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		// Chat und Verbindung laufen auf jeder WordPress-Seite; der Bestellabgleich nur mit WooCommerce.
		Talkward_Sync::init();
		Talkward_Admin::init();
		Talkward_Widget::init();
		if ( class_exists( 'Talkward_Updater' ) ) {
			Talkward_Updater::init();
		}
	}
);

register_deactivation_hook(
	__FILE__,
	static function () {
		if ( function_exists( 'as_unschedule_all_actions' ) ) {
			as_unschedule_all_actions( '', array(), 'talkward' );
		}
		wp_clear_scheduled_hook( 'talkward_status' );
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	static function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=talkward' ) ) . '">' . esc_html__( 'Settings', 'talkward' ) . '</a>' );
		return $links;
	}
);
