<?php
/**
 * Cabecera del sitio. Si existe una cabecera hecha con Elementor (Header & Footer Builder), se usa esa.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#contenido"><?php esc_html_e( 'Skip to content', 'gstore' ); ?></a>
<span id="arriba"></span>

<?php if ( gstore_hfe( 'header' ) ) : ?>
	<?php hfe_render_header(); ?>
<?php else : ?>
	<header class="gmk-header">
		<div class="gmk-header__main">
			<div class="gmk-logo"><?php gstore_logo(); ?><?php gstore_logo_icon(); ?></div>
			<?php echo gstore_part_deliver() . gstore_part_search() . gstore_part_lang() . gstore_part_account() . gstore_part_orders() . gstore_part_cart(); // phpcs:ignore ?>
		</div>
		<nav class="gmk-nav" aria-label="<?php esc_attr_e( 'Categories', 'gstore' ); ?>">
			<?php echo gstore_part_nav(); // phpcs:ignore ?>
			<?php if ( '' !== gstore_t( 'h_promo' ) ) : ?>
				<span class="gmk-nav__promo"><?php echo gstore_icon( 'globe' ); // phpcs:ignore ?> <?php echo esc_html( gstore_t( 'h_promo' ) ); ?></span>
			<?php endif; ?>
		</nav>
	</header>
<?php endif; ?>

<?php if ( has_header_image() ) : ?>
	<div class="gmk-custom-header"><?php the_header_image_tag(); ?></div>
<?php endif; ?>

<main id="contenido" class="gmk-main">
