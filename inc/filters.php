<?php
/**
 * Barra lateral de la tienda: categorías.
 * Los filtros (precio, atributos, valoración, disponibilidad y ofertas) los añade el plugin GStore Tools
 * con las acciones «gstore_shop_filters» y «gstore_shop_active_filters».
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Categorías de la tienda, con la actual marcada.
 */
function gstore_filter_categories() {
	$current = is_product_taxonomy() ? get_queried_object() : null;
	$cats    = gstore_product_cats();
	if ( $cats ) {
		echo '<section class="gmk-filter"><h3 class="gmk-filter__title">' . esc_html( gstore_t( 'f_cat' ) ) . '</h3><ul class="gmk-filter__cats">';
		echo '<li><a class="' . ( is_shop() ? 'is-active' : '' ) . '" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html( gstore_t( 'f_all_cats' ) ) . '</a></li>';
		foreach ( $cats as $term ) {
			$active = $current && $current->term_id === $term->term_id;
			echo '<li><a class="' . ( $active ? 'is-active' : '' ) . '" href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . ' <span>(' . (int) $term->count . ')</span></a></li>';
		}
		echo '</ul></section>';
	}
}
