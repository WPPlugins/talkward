<?php
/**
 * Chat-Widget der Marke mit einem Schalter: setzt <script src=".../widget.js" data-konto="…" defer>.
 *
 * @package Talkward
 */

defined( 'ABSPATH' ) || exit;

class Talkward_Widget {

	const OPTION = 'talkward_widget_an';

	public static function init(): void {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'einbinden' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'attribute' ), 10, 2 );
	}

	public static function an(): bool {
		return (bool) get_option( self::OPTION, false );
	}

	public static function einbinden(): void {
		$v = Talkward_Api::verbindung();
		if ( ! self::an() || empty( $v['widget_schluessel'] ) || is_admin() ) {
			return;
		}
		$url = ! empty( $v['widget_url'] ) ? $v['widget_url'] : Talkward_Api::url( '/widget.js' );
		wp_enqueue_script( 'talkward-widget', $url, array(), TALKWARD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	public static function attribute( string $tag, string $handle ): string {
		if ( 'talkward-widget' !== $handle ) {
			return $tag;
		}
		$v = Talkward_Api::verbindung();
		return str_replace( ' src=', ' data-konto="' . esc_attr( $v['widget_schluessel'] ?? '' ) . '" src=', $tag );
	}
}
