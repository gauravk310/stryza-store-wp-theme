<?php
/**
 * Editor de bloques: estilos del editor, ancho amplio y completo, estilos de bloque y un patrón de la tienda.
 * También la cabecera y el fondo personalizables (Apariencia › Personalizar).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor-style.css' );
		add_theme_support( 'custom-background', array( 'default-color' => 'eef2f6' ) );
		add_theme_support(
			'custom-header',
			array(
				'width'       => 1600,
				'height'      => 360,
				'flex-width'  => true,
				'flex-height' => true,
				'header-text' => false,
			)
		);
	},
	11
);

add_action(
	'init',
	function () {
		register_block_style( 'core/button', array( 'name' => 'gstore-pill', 'label' => __( 'Pill', 'gstore' ) ) );
		register_block_style( 'core/group', array( 'name' => 'gstore-card', 'label' => __( 'Card', 'gstore' ) ) );
		register_block_pattern_category( 'gstore', array( 'label' => __( 'Shop', 'gstore' ) ) );
		$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
		register_block_pattern(
			'gstore/offer-banner',
			array(
				'title'       => __( 'Offer banner', 'gstore' ),
				'description' => __( 'Card with a title, text and a button to the shop.', 'gstore' ),
				'categories'  => array( 'gstore' ),
				'content'     => '<!-- wp:group {"className":"is-style-gstore-card","layout":{"type":"constrained"}} -->'
					. '<div class="wp-block-group is-style-gstore-card"><!-- wp:heading -->'
					. '<h2 class="wp-block-heading">' . esc_html__( 'Deals of the week', 'gstore' ) . '</h2><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>' . esc_html__( 'Discounts on selected products, for a limited time only.', 'gstore' ) . '</p><!-- /wp:paragraph -->'
					. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-gstore-pill"} -->'
					. '<div class="wp-block-button is-style-gstore-pill"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $shop ) . '">' . esc_html__( 'See deals', 'gstore' ) . '</a></div>'
					. '<!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->',
			)
		);
	}
);