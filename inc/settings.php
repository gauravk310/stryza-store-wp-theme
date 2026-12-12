<?php
/**
 * Apariencia › Textos de la tienda: todos los textos fijos del tema, editables desde el panel.
 *
 * Los textos se escriben en el idioma principal de la web. Si usas TranslatePress, el segundo idioma
 * se traduce con «Traducir página», salvo la sección «Segundo idioma», que TranslatePress no alcanza.
 * Un campo vacío oculta ese elemento.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Campos: clave => array( sección, etiqueta, valor por defecto, tipo ).
 */
function gstore_text_fields() {
	static $fields = null;
	if ( null !== $fields ) {
		return $fields;
	}
	$fields = array(
		// Cabecera y menú lateral.
		'hello_guest'      => array( 'header', __( 'Greeting when signed out', 'gstore' ), __( 'Hello, sign in', 'gstore' ) ),
		'hello_user'       => array( 'header', __( 'Greeting when signed in (goes before the name)', 'gstore' ), __( 'Hello,', 'gstore' ) ),
		'h_account'        => array( 'header', __( 'Account link', 'gstore' ), __( 'Account & Lists', 'gstore' ) ),
		'h_orders_small'   => array( 'header', __( 'Orders link: small line', 'gstore' ), __( 'Returns', 'gstore' ) ),
		'h_orders'         => array( 'header', __( 'Orders link: large line', 'gstore' ), __( '& Orders', 'gstore' ) ),
		'h_cart'           => array( 'header', __( 'Cart', 'gstore' ), __( 'Cart', 'gstore' ) ),
		'h_deliver_small'  => array( 'header', __( 'Delivery area: small line', 'gstore' ), __( 'We deliver to', 'gstore' ) ),
		'h_deliver'        => array( 'header', __( 'Delivery area: large line (empty = hidden)', 'gstore' ), '' ),
		'h_deliver_url'    => array( 'header', __( 'Delivery area: link (optional)', 'gstore' ), '', 'url' ),
		'h_nav_all'        => array( 'header', __( 'Category bar: "All" button', 'gstore' ), __( 'All', 'gstore' ) ),
		'h_nav_more'       => array( 'header', __( 'Category bar: "More" button', 'gstore' ), __( 'More', 'gstore' ) ),
		'h_promo'          => array( 'header', __( 'Category bar: message on the right (empty = hidden)', 'gstore' ), '' ),
		'drawer_cats'      => array( 'header', __( 'Side menu: categories title', 'gstore' ), __( 'Shop by category', 'gstore' ) ),
		'drawer_all'       => array( 'header', __( 'Side menu: link to the whole shop', 'gstore' ), __( 'See the whole shop', 'gstore' ) ),
		'drawer_help'      => array( 'header', __( 'Side menu: help title (links are edited in Appearance › Menus › "Side menu – Help")', 'gstore' ), __( 'Help & Settings', 'gstore' ) ),
		'drawer_logout'    => array( 'header', __( 'Side menu: sign out', 'gstore' ), __( 'Sign out', 'gstore' ) ),

		// Buscador.
		'search_ph'        => array( 'search', __( 'Search bar placeholder', 'gstore' ), __( 'Search products, brands and more…', 'gstore' ) ),
		'search_ph_short'  => array( 'search', __( 'Placeholder on mobile', 'gstore' ), __( 'Search…', 'gstore' ) ),
		'search_all'       => array( 'search', __( '"All categories" option', 'gstore' ), _x( 'All', 'search scope', 'gstore' ) ),
		'search_none'      => array( 'search', __( 'Live search: no results', 'gstore' ), __( 'We couldn\'t find any products for that search.', 'gstore' ) ),
		'search_see_all'   => array( 'search', __( 'Live search: see all', 'gstore' ), __( 'See all results', 'gstore' ) ),
		'search_cat'       => array( 'search', __( 'Live search: category label', 'gstore' ), __( 'Category:', 'gstore' ) ),

		// Tienda y tarjetas.
		'shop_title'       => array( 'shop', __( 'Shop title', 'gstore' ), __( 'All products', 'gstore' ) ),
		'search_title'     => array( 'shop', __( 'Search results title', 'gstore' ), __( 'Results for', 'gstore' ) ),
		'crumb_home'       => array( 'shop', __( 'Breadcrumb: home', 'gstore' ), __( 'Home', 'gstore' ) ),
		'sale_badge'       => array( 'shop', __( 'Sale badge', 'gstore' ), __( 'Sale', 'gstore' ) ),
		'card_ship'        => array( 'shop', __( 'Product card: delivery line (empty = hidden)', 'gstore' ), '' ),
		'noresults_title'  => array( 'shop', __( 'No results: suggestions title', 'gstore' ), __( 'Products you may like', 'gstore' ) ),
		'noresults_count'  => array( 'shop', __( 'No results: how many products to suggest (0 = none)', 'gstore' ), '8', 'number' ),
		'no_content'       => array( 'shop', __( 'Blog and archives: no content', 'gstore' ), __( 'There is nothing to show.', 'gstore' ) ),

		// Filtros.
		'f_title'          => array( 'filters', __( 'Filter panel: title', 'gstore' ), __( 'Filter results', 'gstore' ) ),
		'f_button'         => array( 'filters', __( 'Filters button (mobile)', 'gstore' ), __( 'Filters', 'gstore' ) ),
		'f_cat'            => array( 'filters', __( 'Title: category', 'gstore' ), __( 'Category', 'gstore' ) ),
		'f_all_cats'       => array( 'filters', __( 'All categories', 'gstore' ), __( 'All categories', 'gstore' ) ),
		'f_price'          => array( 'filters', __( 'Title: price', 'gstore' ), __( 'Price', 'gstore' ) ),
		'f_ranges'         => array( 'filters', __( 'Price ranges (amounts separated by commas)', 'gstore' ), '10, 20, 50' ),
		'f_under'          => array( 'filters', __( 'Lowest range (%s = amount)', 'gstore' ), __( 'Under %s', 'gstore' ) ),
		'f_between'        => array( 'filters', __( 'Middle range (%1$s and %2$s = amounts)', 'gstore' ), __( '%1$s to %2$s', 'gstore' ) ),
		'f_over'           => array( 'filters', __( 'Highest range (%s = amount)', 'gstore' ), __( 'Over %s', 'gstore' ) ),
		'f_min'            => array( 'filters', __( 'Minimum price (field)', 'gstore' ), __( 'Min', 'gstore' ) ),
		'f_max'            => array( 'filters', __( 'Maximum price (field)', 'gstore' ), __( 'Max', 'gstore' ) ),
		'f_go'             => array( 'filters', __( 'Price button', 'gstore' ), __( 'Go', 'gstore' ) ),
		'f_chip_price'     => array( 'filters', __( 'Active filter: price', 'gstore' ), __( 'Price:', 'gstore' ) ),
		'f_chip_from'      => array( 'filters', __( 'Active filter: price from', 'gstore' ), __( 'Price from', 'gstore' ) ),
		'f_attrs'          => array( 'filters', __( 'Attributes that can be filtered (their names are changed in Products › Attributes)', 'gstore' ), '*', 'attributes' ),
		'f_rating'         => array( 'filters', __( 'Title: rating', 'gstore' ), __( 'Customer reviews', 'gstore' ) ),
		'f_rating_opt'     => array( 'filters', __( 'Rating option', 'gstore' ), __( '★★★★ & up', 'gstore' ) ),
		'f_chip_rating'    => array( 'filters', __( 'Active filter: rating', 'gstore' ), __( '4 stars & up', 'gstore' ) ),
		'f_avail'          => array( 'filters', __( 'Title: availability', 'gstore' ), __( 'Availability & deals', 'gstore' ) ),
		'f_instock'        => array( 'filters', __( 'In stock only', 'gstore' ), __( 'In-stock products only', 'gstore' ) ),
		'f_onsale'         => array( 'filters', __( 'On sale', 'gstore' ), __( 'On sale', 'gstore' ) ),
		'f_chip_stock'     => array( 'filters', __( 'Active filter: in stock', 'gstore' ), __( 'In stock', 'gstore' ) ),
		'f_clear'          => array( 'filters', __( 'Clear filters', 'gstore' ), __( 'Clear all filters', 'gstore' ) ),

		// Ficha de producto.
		'soon_title'       => array( 'product', __( 'No price: notice title', 'gstore' ), __( 'Price available soon.', 'gstore' ) ),
		'soon_before'      => array( 'product', __( 'No price: text before the email', 'gstore' ), __( 'If you need this product, write to us at', 'gstore' ) ),
		'soon_after'       => array( 'product', __( 'No price: text after the email', 'gstore' ), __( 'and we\'ll let you know.', 'gstore' ) ),
		'box1_title'       => array( 'product', __( 'Perk 1: title', 'gstore' ), '' ),
		'box1_text'        => array( 'product', __( 'Perk 1: text', 'gstore' ), '' ),
		'box2_title'       => array( 'product', __( 'Perk 2: title', 'gstore' ), '' ),
		'box2_text'        => array( 'product', __( 'Perk 2: text', 'gstore' ), '' ),
		'box3_title'       => array( 'product', __( 'Perk 3: title', 'gstore' ), '' ),
		'box3_text'        => array( 'product', __( 'Perk 3: text', 'gstore' ), '' ),
		'tab_specs'        => array( 'product', __( 'Attributes tab', 'gstore' ), __( 'Specifications', 'gstore' ) ),

		// Mi cuenta.
		'acc_dashboard'    => array( 'account', __( 'Dashboard', 'gstore' ), __( 'Dashboard', 'gstore' ) ),
		'acc_orders'       => array( 'account', __( 'Orders', 'gstore' ), __( 'My orders', 'gstore' ) ),
		'acc_payment'      => array( 'account', __( 'Payment methods', 'gstore' ), __( 'Payment methods', 'gstore' ) ),
		'acc_address'      => array( 'account', __( 'Addresses', 'gstore' ), __( 'Addresses', 'gstore' ) ),
		'acc_account'      => array( 'account', __( 'Account details', 'gstore' ), __( 'Account details', 'gstore' ) ),


		// Pie y contacto.
		'email'            => array( 'footer', __( 'Store contact email (empty = not shown)', 'gstore' ), '', 'email' ),
		'ft_top'           => array( 'footer', __( '"Back to top" button', 'gstore' ), __( 'Back to top', 'gstore' ) ),
		'ft1_title'        => array( 'footer', __( 'Trust strip 1: title', 'gstore' ), '' ),
		'ft1_text'         => array( 'footer', __( 'Trust strip 1: text', 'gstore' ), '' ),
		'ft2_title'        => array( 'footer', __( 'Trust strip 2: title', 'gstore' ), '' ),
		'ft2_text'         => array( 'footer', __( 'Trust strip 2: text', 'gstore' ), '' ),
		'ft3_title'        => array( 'footer', __( 'Trust strip 3: title', 'gstore' ), '' ),
		'ft3_text'         => array( 'footer', __( 'Trust strip 3: text', 'gstore' ), '' ),
		'ft4_title'        => array( 'footer', __( 'Trust strip 4: title (the text is the email)', 'gstore' ), __( 'Email support', 'gstore' ) ),
		'ft_about'         => array( 'footer', __( 'Text next to the footer logo', 'gstore' ), '', 'textarea' ),
		'ft_col1'          => array( 'footer', __( 'Column 1 title ("Footer: column 1" menu)', 'gstore' ), __( 'Get to know us', 'gstore' ) ),
		'ft_col2'          => array( 'footer', __( 'Column 2 title ("Footer: column 2" menu)', 'gstore' ), __( 'Let us help you', 'gstore' ) ),
		'ft_col3'          => array( 'footer', __( 'Column 3 title ("Footer: column 3" menu)', 'gstore' ), __( 'Legal information', 'gstore' ) ),
		'ft_cats'          => array( 'footer', __( 'Categories column title', 'gstore' ), __( 'Categories', 'gstore' ) ),
		'ft_notice'        => array( 'footer', __( 'Notice above the footer (empty = hidden)', 'gstore' ), '', 'textarea' ),
		'ft_notice_url'    => array( 'footer', __( 'Notice: "Learn more" link (optional)', 'gstore' ), '', 'url' ),
		'ft_notice_link'   => array( 'footer', __( 'Notice: link text', 'gstore' ), __( 'Learn more', 'gstore' ) ),
		'ft_copy'          => array( 'footer', __( 'Rights (goes after "© year Site name.")', 'gstore' ), __( 'All rights reserved.', 'gstore' ) ),
		'pay_icons'        => array( 'footer', __( 'Payment icons shown (none = not shown)', 'gstore' ), '', 'payicons' ),

		// Página 404.
		'e404_title'       => array( '404', __( 'Title', 'gstore' ), __( 'Sorry, we couldn\'t find this page', 'gstore' ) ),
		'e404_text'        => array( '404', __( 'Text', 'gstore' ), __( 'The link may have changed. Search for what you need or go back to the shop.', 'gstore' ) ),
		'e404_button'      => array( '404', __( 'Button', 'gstore' ), __( 'Go to the shop', 'gstore' ) ),

		// Segundo idioma: textos que TranslatePress no alcanza (se pintan con JavaScript).
		'alt_search_none'  => array( 'alt', __( 'Live search: no results', 'gstore' ), _x( 'No products match your search.', 'second language default', 'gstore' ) ),
		'alt_search_all'   => array( 'alt', __( 'Live search: see all', 'gstore' ), _x( 'See all results for', 'second language default', 'gstore' ) ),
		'alt_search_cat'   => array( 'alt', __( 'Live search: category label', 'gstore' ), _x( 'Category:', 'second language default', 'gstore' ) ),
		'alt_search_short' => array( 'alt', __( 'Search bar placeholder on mobile', 'gstore' ), _x( 'Search…', 'second language default', 'gstore' ) ),
		'alt_wish_add'     => array( 'alt', __( 'Wishlist (YITH): save', 'gstore' ), _x( 'Save', 'second language default', 'gstore' ) ),
		'alt_wish_added'   => array( 'alt', __( 'Wishlist (YITH): saved', 'gstore' ), _x( 'Saved', 'second language default', 'gstore' ) ),
		'alt_wish_view'    => array( 'alt', __( 'Wishlist (YITH): view list', 'gstore' ), _x( 'View list', 'second language default', 'gstore' ) ),
		'alt_wish_already' => array( 'alt', __( 'Wishlist (YITH): already added', 'gstore' ), _x( 'Already in your list', 'second language default', 'gstore' ) ),
		'alt_wish_title'   => array( 'alt', __( 'Wishlist (YITH): title', 'gstore' ), _x( 'My wish list', 'second language default', 'gstore' ) ),
	);
	// La búsqueda en vivo y los filtros de la tienda son del plugin GStore Tools: sin él, sus textos no se muestran.
	if ( ! defined( 'GSTORE_SHORTCODES_VERSION' ) ) {
		$plugin = array( 'search_none', 'search_see_all', 'search_cat', 'alt_search_none', 'alt_search_all', 'alt_search_cat' );
		// El panel de filtros y las categorías de la tienda son del tema: sus títulos se quedan.
		$theme  = array( 'f_title', 'f_button', 'f_cat', 'f_all_cats' );
		$fields = array_filter( $fields, fn( $f, $k ) => ( 'filters' !== $f[0] || in_array( $k, $theme, true ) ) && ! in_array( $k, $plugin, true ), ARRAY_FILTER_USE_BOTH );
	}
	return $fields;
}

/**
 * Secciones de la página de ajustes.
 */
function gstore_text_sections() {
	return array(
		'header'  => __( 'Header and side menu', 'gstore' ),
		'search'  => __( 'Search bar', 'gstore' ),
		'shop'    => __( 'Shop', 'gstore' ),
		'filters' => __( 'Shop filters', 'gstore' ),
		'product' => __( 'Product page', 'gstore' ),
		'account' => __( 'My account', 'gstore' ),
		'footer'  => __( 'Footer and contact', 'gstore' ),
		'404'     => __( 'Page not found (404)', 'gstore' ),
		'alt'     => __( 'Second language (TranslatePress only: what can\'t be translated with "Translate Page")', 'gstore' ),
	);
}

/**
 * Texto configurable: el guardado (aunque esté vacío) o, si nunca se guardó, el valor por defecto.
 */
function gstore_t( $key ) {
	static $saved = null;
	if ( null === $saved ) {
		$saved = (array) get_option( 'gstore_texts', array() );
	}
	if ( array_key_exists( $key, $saved ) ) {
		return (string) $saved[ $key ];
	}
	$fields = gstore_text_fields();
	return isset( $fields[ $key ] ) ? $fields[ $key ][2] : '';
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Store texts', 'gstore' ), __( 'Store texts', 'gstore' ), 'edit_theme_options', 'gmk-textos', 'gstore_texts_page' );
	}
);

// options.php pide manage_options por defecto: quien puede editar el tema puede guardar sus textos.
add_filter( 'option_page_capability_gstore_texts', fn() => 'edit_theme_options' );

add_action(
	'admin_init',
	function () {
		register_setting(
			'gstore_texts',
			'gstore_texts',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'gstore_texts_sanitize',
			)
		);
	}
);

/**
 * Limpia los valores guardados.
 */
function gstore_texts_sanitize( $input ) {
	$out = (array) get_option( 'gstore_texts', array() ); // lo que no está en el formulario se conserva
	foreach ( gstore_text_fields() as $key => $field ) {
		$type = isset( $field[3] ) ? $field[3] : 'text';
		if ( in_array( $type, array( 'attributes', 'payicons' ), true ) ) {
			// «-» = ninguno marcado (distinto de «nunca guardado»).
			$out[ $key ] = ! empty( $input[ $key ] ) ? implode( ',', array_map( 'sanitize_key', (array) $input[ $key ] ) ) : '-';
			continue;
		}
		if ( ! isset( $input[ $key ] ) ) {
			continue;
		}
		$value = $input[ $key ]; // options.php ya le quita las barras invertidas.
		switch ( $type ) {
			case 'textarea':
				$out[ $key ] = sanitize_textarea_field( $value );
				break;
			case 'email':
				$out[ $key ] = sanitize_email( $value );
				break;
			case 'url':
				$out[ $key ] = esc_url_raw( $value );
				break;
			case 'number':
				$out[ $key ] = (string) absint( $value );
				break;
			default:
				$out[ $key ] = sanitize_text_field( $value );
		}
	}
	return $out;
}

/**
 * Página de ajustes.
 */
function gstore_texts_page() {
	$fields   = gstore_text_fields();
	$saved    = (array) get_option( 'gstore_texts', array() );
	$sections = gstore_text_sections();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Store texts', 'gstore' ); ?></h1>
		<?php $gstore_tools_file = 'gstore-shortcodes/gstore-shortcodes.php'; ?>
		<div class="card" style="max-width:none;margin:12px 0 16px;padding:10px 16px">
			<h2 style="margin:4px 0 6px;font-size:14px"><?php esc_html_e( 'Recommended plugin', 'gstore' ); ?>: GStore Tools</h2>
			<p style="margin:0 0 8px"><?php esc_html_e( 'It adds the live search, the shop filters with their counts and the home page blocks. The theme works without it.', 'gstore' ); ?></p>
			<p style="margin:0 0 4px">
				<?php if ( defined( 'GSTORE_SHORTCODES_VERSION' ) ) : ?><strong><?php esc_html_e( 'Active', 'gstore' ); ?></strong>
				<?php elseif ( ! current_user_can( 'install_plugins' ) ) : ?>
				<?php elseif ( file_exists( WP_PLUGIN_DIR . '/' . $gstore_tools_file ) ) : ?><a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $gstore_tools_file ) ), 'activate-plugin_' . $gstore_tools_file ) ); ?>"><?php esc_html_e( 'Activate', 'gstore' ); ?></a>
				<?php else : ?><a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=gstore-shortcodes' ), 'install-plugin_gstore-shortcodes' ) ); ?>"><?php esc_html_e( 'Install', 'gstore' ); ?></a>
				<?php endif; ?>
				&nbsp; <a href="https://wordpress.org/plugins/gstore-shortcodes/" target="_blank" rel="noopener"><?php esc_html_e( 'View on WordPress.org', 'gstore' ); ?></a>
			</p>
		</div>
		<p><?php esc_html_e( 'Here you change the theme\'s fixed texts. Leave a field empty to hide that element. If you use TranslatePress, translate the rest with "Translate Page"; the "Second language" section is for what TranslatePress can\'t translate.', 'gstore' ); ?></p>
		<p>
			<?php
			printf(
				/* translators: 1: link to the Customizer, 2: link to the menus. */
				esc_html__( 'Colors and footer logo: %1$s. Menus: %2$s. Site logo and icon: Appearance › Customize › Site Identity.', 'gstore' ),
				'<a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=gstore_colors' ) ) . '">' . esc_html__( 'Appearance › Customize › GStore', 'gstore' ) . '</a>', // phpcs:ignore
				'<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Appearance › Menus', 'gstore' ) . '</a>' // phpcs:ignore
			);
			?>
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'gstore_texts' ); ?>
			<?php foreach ( $sections as $sid => $stitle ) : ?>
				<?php
				if ( ( 'alt' === $sid && ! function_exists( 'trp_custom_language_switcher' ) ) || ! array_filter( $fields, fn( $f ) => $f[0] === (string) $sid ) ) {
					continue;
				}
				?>
				<h2 class="title" style="margin-top:2em"><?php echo esc_html( $stitle ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					foreach ( $fields as $key => $field ) :
						if ( $field[0] !== (string) $sid ) { // la clave «404» llega como número
							continue;
						}
						$type  = isset( $field[3] ) ? $field[3] : 'text';
						$value = gstore_t( $key );
						$name  = 'gstore_texts[' . $key . ']';
						?>
						<tr>
							<th scope="row"><label for="gmk-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[1] ); ?></label></th>
							<td>
								<?php if ( 'textarea' === $type ) : ?>
									<textarea id="gmk-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
								<?php elseif ( 'attributes' === $type ) : ?>
									<?php
									$attrs = function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array();
									if ( ! $attrs ) {
										echo '<p class="description">' . esc_html__( 'There are no attributes yet. Create them in Products › Attributes.', 'gstore' ) . '</p>';
									}
									foreach ( $attrs as $attr ) :
										?>
										<label style="display:block;margin:2px 0"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( $attr->attribute_name ); ?>" <?php checked( '*' === $value || in_array( $attr->attribute_name, explode( ',', $value ), true ) ); ?>> <?php echo esc_html( $attr->attribute_label ); ?></label>
									<?php endforeach; ?>
								<?php elseif ( 'payicons' === $type ) : ?>
									<?php foreach ( require GSTORE_DIR . '/inc/pay-icons.php' as $icon => $data ) : ?>
										<label style="display:inline-block;margin:2px 14px 2px 0"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( $icon ); ?>" <?php checked( in_array( $icon, explode( ',', $value ), true ) ); ?>> <?php echo esc_html( $data[0] ); ?></label>
									<?php endforeach; ?>
								<?php else : ?>
									<?php
									$input_type = in_array( $type, array( 'number', 'email', 'url' ), true ) ? $type : 'text';
									$extra      = 'number' === $type ? ' min="0" max="24"' : '';
									$extra     .= 'url' === $type ? ' placeholder="https://"' : '';
									?>
									<input id="gmk-<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $input_type ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="<?php echo 'number' === $type ? 'small-text' : 'regular-text'; ?>"<?php echo $extra; // phpcs:ignore ?>>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button( __( 'Save texts', 'gstore' ) ); ?>
		</form>
		<p style="color:#646970"><?php esc_html_e( 'GStore · Theme developed by GMETI.', 'gstore' ); ?></p>
	</div>
	<?php
}
