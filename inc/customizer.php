<?php
/**
 * Apariencia › Personalizar › GStore: colores de la marca y logo del pie.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Colores editables: ajuste => array( variable CSS, etiqueta, valor por defecto ).
 */
function gstore_color_settings() {
	return array(
		'gstore_color_primary'      => array( '--gmk-blue', __( 'Main color (links, secondary buttons)', 'gstore' ), '#0a4c9a' ),
		'gstore_color_primary_dark' => array( '--gmk-blue-dark', __( 'Dark main color (on hover)', 'gstore' ), '#062f63' ),
		'gstore_color_deep'         => array( '--gmk-blue-deep', __( 'Header and footer background', 'gstore' ), '#0b1e3a' ),
		'gstore_color_light'        => array( '--gmk-blue-light', __( 'Light main color', 'gstore' ), '#0b74c8' ),
		'gstore_color_accent'       => array( '--gmk-green', __( 'Accent color (search bar, featured prices)', 'gstore' ), '#3a9a2a' ),
		'gstore_color_accent_dark'  => array( '--gmk-green-dark', __( 'Dark accent color', 'gstore' ), '#2b7a1f' ),
		'gstore_color_accent_light' => array( '--gmk-green-light', __( 'Light accent color (messages on dark background)', 'gstore' ), '#6cb52a' ),
		'gstore_color_button'       => array( '--gmk-yellow', __( 'Buy button', 'gstore' ), '#ffd23f' ),
		'gstore_color_button_dark'  => array( '--gmk-yellow-dark', __( 'Buy button (on hover)', 'gstore' ), '#f5c518' ),
		'gstore_color_bg'           => array( '--gmk-bg', __( 'Page background', 'gstore' ), '#eef2f6' ),
	);
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_panel(
			'gstore_panel',
			array(
				'title'       => __( 'GStore', 'gstore' ),
				'description' => __( 'Theme developed by GMETI. Texts are edited in Appearance › Store texts.', 'gstore' ),
				'priority'    => 30,
			)
		);
		$wp_customize->add_section( 'gstore_colors', array( 'title' => __( 'Colors', 'gstore' ), 'panel' => 'gstore_panel' ) );
		foreach ( gstore_color_settings() as $id => $color ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $color[2],
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array( 'label' => $color[1], 'section' => 'gstore_colors' ) ) );
		}

		$wp_customize->add_section( 'gstore_footer', array( 'title' => __( 'Footer', 'gstore' ), 'panel' => 'gstore_panel' ) );
		$wp_customize->add_setting( 'gstore_footer_logo', array( 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'gstore_footer_logo',
				array(
					'label'       => __( 'Footer logo', 'gstore' ),
					'description' => __( 'Light version of the logo, for the dark footer background. If empty, the site logo is used.', 'gstore' ),
					'section'     => 'gstore_footer',
					'mime_type'   => 'image',
				)
			)
		);
	}
);

/**
 * Variables CSS con los colores elegidos (solo las que cambian respecto al tema).
 */
function gstore_colors_css() {
	$css = '';
	foreach ( gstore_color_settings() as $id => $color ) {
		$value = sanitize_hex_color( get_theme_mod( $id, $color[2] ) );
		if ( $value && strtolower( $value ) !== $color[2] ) {
			$css .= $color[0] . ':' . $value . ';';
		}
	}
	return $css ? ':root{' . $css . '}' : '';
}
