<?php
/**
 * Compatibilidad con TranslatePress (opcional): idioma actual y textos de YITH Wishlist que TranslatePress no alcanza.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ajustes de TranslatePress (o vacío si no está activo).
 */
function gstore_trp_settings() {
	if ( ! function_exists( 'trp_custom_language_switcher' ) ) {
		return array();
	}
	return (array) get_option( 'trp_settings', array() );
}

/**
 * Código del idioma por defecto (p. ej. «es_ES»).
 */
function gstore_default_language() {
	$settings = gstore_trp_settings();
	return ! empty( $settings['default-language'] ) ? $settings['default-language'] : get_locale();
}

/**
 * Código del idioma en que se muestra la página.
 */
function gstore_current_language() {
	global $TRP_LANGUAGE; // phpcs:ignore
	return ( gstore_trp_settings() && ! empty( $TRP_LANGUAGE ) ) ? $TRP_LANGUAGE : gstore_default_language(); // phpcs:ignore
}

/**
 * 'main' si la página está en el idioma por defecto; 'alt' si está en otro idioma de TranslatePress.
 */
function gstore_lang() {
	return gstore_current_language() === gstore_default_language() ? 'main' : 'alt';
}

/**
 * ¿Es un idioma configurado en TranslatePress?
 */
function gstore_is_language( $code ) {
	$settings = gstore_trp_settings();
	return ! empty( $settings['translation-languages'] ) && in_array( $code, (array) $settings['translation-languages'], true );
}

// Textos de YITH Wishlist en el segundo idioma (YITH los pinta con JavaScript, fuera del alcance de TranslatePress).
foreach (
	array(
		'yith_wcwl_add_to_wishlist_text'     => 'alt_wish_add',
		'yith_wcwl_browse_wishlist_text'     => 'alt_wish_view',
		'yith_wcwl_product_added_text'       => 'alt_wish_added',
		'yith_wcwl_already_in_wishlist_text' => 'alt_wish_already',
		'yith_wcwl_wishlist_title'           => 'alt_wish_title',
	) as $gstore_option => $gstore_key
) {
	add_filter(
		'option_' . $gstore_option,
		function ( $value ) use ( $gstore_key ) {
			if ( is_admin() || 'alt' !== gstore_lang() ) {
				return $value;
			}
			$text = gstore_t( $gstore_key );
			return '' !== $text ? $text : $value;
		}
	);
}
