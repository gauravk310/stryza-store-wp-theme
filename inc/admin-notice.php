<?php
/**
 * Aviso en el escritorio: plugins necesarios y recomendados para el tema.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'install_plugins' ) || get_user_meta( get_current_user_id(), 'gstore_notice_dismissed', true ) ) {
			return;
		}
		$plugins = array(
			// Carpeta => array( nombre, ¿activo?, ¿necesario?, archivo principal ).
			'woocommerce'                 => array( 'WooCommerce', class_exists( 'WooCommerce' ), true, 'woocommerce.php' ),
			'header-footer-elementor'     => array( 'Elementor Header & Footer Builder', defined( 'HFE_VER' ), false, 'header-footer-elementor.php' ),
			'translatepress-multilingual' => array( 'TranslatePress', function_exists( 'trp_custom_language_switcher' ), false, 'index.php' ),
			'yith-woocommerce-wishlist'   => array( 'YITH WooCommerce Wishlist', defined( 'YITH_WCWL' ), false, 'init.php' ),
			'gstore-shortcodes'          => array( 'GStore Tools', defined( 'GSTORE_SHORTCODES_VERSION' ), 'rec', 'gstore-shortcodes.php' ),
		);
		$missing = array_filter( $plugins, fn( $p ) => ! $p[1] );
		if ( ! $missing ) {
			return;
		}
		$links = array();
		foreach ( $missing as $slug => $plugin ) {
			$file    = $slug . '/' . $plugin[3];
			$url     = file_exists( WP_PLUGIN_DIR . '/' . $file )
				? wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file )
				: wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
			$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html( $plugin[0] ) . '</a>' . ( true === $plugin[2] ? ' <strong>(' . esc_html__( 'required', 'gstore' ) . ')</strong>' : ( 'rec' === $plugin[2] ? ' <strong>(' . esc_html__( 'recommended: live search, shop filters and home page blocks', 'gstore' ) . ')</strong>' : ' (' . esc_html__( 'optional', 'gstore' ) . ')' ) );
		}
		$dismiss = wp_nonce_url( add_query_arg( 'gstore_dismiss_notice', 1 ), 'gstore_dismiss_notice' );
		echo '<div class="notice notice-info"><p><strong>GStore</strong> — ' . esc_html__( 'To get the most out of the theme, install or activate:', 'gstore' ) . ' ' . implode( ' · ', $links ) . '</p>'; // phpcs:ignore
		echo '<p><a href="' . esc_url( admin_url( 'themes.php?page=gmk-textos' ) ) . '">' . esc_html__( 'Edit the store texts', 'gstore' ) . '</a> · <a href="' . esc_url( $dismiss ) . '">' . esc_html__( 'Don\'t show again', 'gstore' ) . '</a></p></div>';
	}
);

add_action(
	'admin_init',
	function () {
		if ( isset( $_GET['gstore_dismiss_notice'] ) && check_admin_referer( 'gstore_dismiss_notice' ) ) { // phpcs:ignore
			update_user_meta( get_current_user_id(), 'gstore_notice_dismissed', 1 );
			wp_safe_redirect( remove_query_arg( array( 'gstore_dismiss_notice', '_wpnonce' ) ) );
			exit;
		}
	}
);
