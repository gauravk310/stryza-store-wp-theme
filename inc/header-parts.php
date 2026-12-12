<?php
/**
 * Piezas de la cabecera y del pie como shortcodes, para colocarlas con Elementor
 * (plantillas de «Elementor Header & Footer Builder») o usarlas en las plantillas del tema.
 *
 * Cabecera: [gstore_burger] [gstore_deliver] [gstore_search] [gstore_lang] [gstore_account] [gstore_orders] [gstore_cart] [gstore_nav]
 * Pie:      [gstore_menu location="footer_1"] [gstore_footer_cats] [gstore_pay_icons] [gstore_year] [gstore_breadcrumb]
 *
 * Los textos por defecto salen de Apariencia › Textos de la tienda; en los shortcodes se pueden cambiar con atributos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Botón que abre el menú lateral.
 */
function gstore_part_burger() {
	return '<button class="gmk-header__burger" type="button" data-gmk-drawer="open" aria-controls="gmk-drawer" aria-expanded="false" aria-label="' . esc_attr__( 'Open menu', 'gstore' ) . '">' . gstore_icon( 'menu' ) . '</button>';
}

/**
 * Zona de entrega («Enviamos a / Todo el país»), con enlace opcional.
 */
function gstore_part_deliver( $small = null, $text = null ) {
	$small = null === $small ? gstore_t( 'h_deliver_small' ) : $small;
	$text  = null === $text ? gstore_t( 'h_deliver' ) : $text;
	if ( '' === $text ) {
		return '';
	}
	$url   = gstore_t( 'h_deliver_url' );
	$inner = gstore_icon( 'pin' ) . '<span><small>' . esc_html( $small ) . '</small><strong>' . esc_html( $text ) . '</strong></span>';
	return $url ? '<a class="gmk-deliver" href="' . esc_url( $url ) . '">' . $inner . '</a>' : '<span class="gmk-deliver">' . $inner . '</span>';
}

/**
 * Buscador con categorías y sugerencias.
 */
function gstore_part_search() {
	ob_start();
	echo '<div class="gmk-header__search">';
	get_search_form();
	echo '</div>';
	return ob_get_clean();
}

/**
 * Selector de idioma.
 */
function gstore_part_lang() {
	ob_start();
	gstore_lang_switch( 'gmk-lang--header' );
	return ob_get_clean();
}

/**
 * «Hola, identifícate / Cuenta y listas».
 */
function gstore_part_account( $text = null ) {
	$text = null === $text ? gstore_t( 'h_account' ) : $text;
	$user = wp_get_current_user();
	$acc  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
	$name = $user->first_name ? $user->first_name : $user->display_name;
	$hi   = is_user_logged_in() ? '<span>' . esc_html( gstore_t( 'hello_user' ) ) . '</span> <span data-no-translation>' . esc_html( $name ) . '</span>' : esc_html( gstore_t( 'hello_guest' ) );
	return '<a class="gmk-hlink gmk-hlink--account" href="' . esc_url( $acc ) . '">' . gstore_icon( 'user' ) . '<span><small>' . $hi . '</small><strong>' . esc_html( $text ) . '</strong></span></a>';
}

/**
 * «Devoluciones y pedidos».
 */
function gstore_part_orders( $small = null, $text = null ) {
	$small = null === $small ? gstore_t( 'h_orders_small' ) : $small;
	$text  = null === $text ? gstore_t( 'h_orders' ) : $text;
	if ( '' === $small && '' === $text ) {
		return '';
	}
	$url = function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : home_url( '/' );
	return '<a class="gmk-hlink gmk-hlink--orders" href="' . esc_url( $url ) . '"><span><small>' . esc_html( $small ) . '</small><strong>' . esc_html( $text ) . '</strong></span></a>';
}

/**
 * Carrito con contador.
 */
function gstore_part_cart( $text = null ) {
	$text = null === $text ? gstore_t( 'h_cart' ) : $text;
	$url  = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
	return '<a class="gmk-cart" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $text ? $text : __( 'Cart', 'gstore' ) ) . '"><span class="gmk-cart__icon">' . gstore_icon( 'cart' ) . '<span class="gmk-cart__count">' . esc_html( gstore_cart_count() ) . '</span></span><strong>' . esc_html( $text ) . '</strong></a>';
}

/**
 * Barra de categorías: botón «Todas», menú principal y «Más» para lo que no cabe.
 */
function gstore_part_nav( $all = null, $more = null ) {
	$all  = null === $all ? gstore_t( 'h_nav_all' ) : $all;
	$more = null === $more ? gstore_t( 'h_nav_more' ) : $more;
	$menu = wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'gmk-nav__list',
			'depth'          => 1,
			'fallback_cb'    => 'gstore_menu_fallback',
			'echo'           => false,
		)
	);
	if ( ! $menu ) {
		ob_start();
		gstore_menu_fallback( array( 'menu_class' => 'gmk-nav__list' ) );
		$menu = ob_get_clean();
	}
	return '<div class="gmk-nav__inner">'
		. '<button class="gmk-nav__all" type="button" data-gmk-drawer="open" aria-controls="gmk-drawer" aria-expanded="false">' . gstore_icon( 'menu' ) . ' ' . esc_html( $all ) . '</button>'
		. '<a class="gmk-nav__all gmk-nav__landing-link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'gstore' ) . '</a>'
		. $menu
		. '<div class="gmk-nav__more" hidden><button type="button" class="gmk-nav__more-btn" aria-haspopup="true" aria-expanded="false">' . esc_html( $more ) . ' ' . gstore_icon( 'chevron' ) . '</button><ul class="gmk-menu-pop gmk-nav__more-list" hidden></ul></div>'
		. '</div>';
}

/**
 * Menú de una ubicación (pie).
 */
function gstore_part_menu( $location ) {
	$menu = wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'depth'          => 1,
			'menu_class'     => 'gmk-fmenu',
			'fallback_cb'    => '__return_empty_string',
			'echo'           => false,
		)
	);
	return $menu ? $menu : '';
}

/**
 * Lista de categorías para el pie.
 */
function gstore_part_footer_cats( $limit = 8 ) {
	$out = '<ul class="gmk-fmenu">';
	foreach ( array_slice( gstore_product_cats(), 0, (int) $limit ) as $term ) {
		$out .= '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
	}
	return $out . '</ul>';
}

/**
 * Menú lateral (se imprime al final de la página, valga la cabecera que valga).
 */
function gstore_drawer() {
	$user = wp_get_current_user();
	$acc  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
	?>
	<div class="gmk-drawer" id="gmk-drawer" data-gmk-drawer-panel hidden aria-hidden="true">
		<div class="gmk-drawer__overlay" data-gmk-drawer="close"></div>
		<aside class="gmk-drawer__panel" aria-label="<?php esc_attr_e( 'Menu', 'gstore' ); ?>">
			<div class="gmk-drawer__head">
				<?php echo gstore_icon( 'user' ); // phpcs:ignore ?>
				<a href="<?php echo esc_url( $acc ); ?>"><?php if ( is_user_logged_in() ) : ?><span><?php echo esc_html( gstore_t( 'hello_user' ) ); ?></span> <span data-no-translation><?php echo esc_html( $user->display_name ); ?></span><?php else : ?><?php echo esc_html( gstore_t( 'hello_guest' ) ); ?><?php endif; ?></a>
				<button type="button" class="gmk-drawer__close" data-gmk-drawer="close" aria-label="<?php esc_attr_e( 'Close', 'gstore' ); ?>"><?php echo gstore_icon( 'close' ); // phpcs:ignore ?></button>
			</div>
			<div class="gmk-drawer__body">
				<?php $gstore_cats = gstore_product_cats(); ?>
				<?php if ( $gstore_cats || function_exists( 'wc_get_page_permalink' ) ) : ?>
					<h4><?php echo esc_html( gstore_t( 'drawer_cats' ) ); ?></h4>
					<ul>
						<?php foreach ( $gstore_cats as $term ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?> <?php echo gstore_icon( 'chevron' ); // phpcs:ignore ?></a></li>
						<?php endforeach; ?>
						<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
							<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><strong><?php echo esc_html( gstore_t( 'drawer_all' ) ); ?></strong></a></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
				<?php
				// Enlaces de ayuda: menú «Menú lateral – Ayuda» (Apariencia › Menús).
				$gstore_help = wp_nav_menu(
					array(
						'theme_location' => 'drawer_help',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
						'echo'           => false,
						'items_wrap'     => '%3$s',
					)
				);
				?>
				<?php if ( $gstore_help || is_user_logged_in() ) : ?>
					<h4><?php echo esc_html( gstore_t( 'drawer_help' ) ); ?></h4>
					<ul>
						<?php echo $gstore_help; // phpcs:ignore ?>
						<?php if ( is_user_logged_in() ) : ?>
							<li><a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php echo esc_html( gstore_t( 'drawer_logout' ) ); ?></a></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>
		</aside>
	</div>
	<?php
}
add_action( 'wp_footer', 'gstore_drawer', 5 );

/**
 * ¿Hay plantilla de Elementor para la cabecera / el pie?
 */
function gstore_hfe( $part ) {
	return 'header' === $part
		? function_exists( 'hfe_header_enabled' ) && hfe_header_enabled()
		: function_exists( 'hfe_footer_enabled' ) && hfe_footer_enabled();
}
