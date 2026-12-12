<?php
/**
 * Pie del sitio. Si existe un pie hecho con Elementor (Header & Footer Builder), se usa ese.
 * Textos: Apariencia › Textos de la tienda › Pie y contacto.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gstore_trust = array(
	array( 'globe', gstore_t( 'ft1_title' ), esc_html( gstore_t( 'ft1_text' ) ) ),
	array( 'truck', gstore_t( 'ft2_title' ), esc_html( gstore_t( 'ft2_text' ) ) ),
	array( 'shield', gstore_t( 'ft3_title' ), esc_html( gstore_t( 'ft3_text' ) ) ),
	array( 'mail', gstore_email() ? gstore_t( 'ft4_title' ) : '', '<a href="mailto:' . esc_attr( gstore_email() ) . '">' . esc_html( gstore_email() ) . '</a>' ),
);
$gstore_trust = array_filter( $gstore_trust, fn( $item ) => '' !== $item[1] ); // sin título (o sin correo) no se muestra
$gstore_menus = array();
foreach ( array( 'footer_1' => 'ft_col1', 'footer_2' => 'ft_col2', 'footer_3' => 'ft_col3' ) as $gstore_loc => $gstore_key ) {
	if ( has_nav_menu( $gstore_loc ) ) {
		$gstore_menus[ $gstore_loc ] = gstore_t( $gstore_key );
	}
}
$gstore_cats = array_slice( gstore_product_cats(), 0, 8 );
?>
</main>

<?php if ( gstore_hfe( 'footer' ) ) : ?>
	<?php hfe_render_footer(); ?>
<?php else : ?>
<footer class="gmk-footer">
	<?php if ( '' !== gstore_t( 'ft_top' ) ) : ?>
		<a class="gmk-footer__top" href="#arriba"><?php echo esc_html( gstore_t( 'ft_top' ) ); ?></a>
	<?php endif; ?>

	<?php if ( $gstore_trust ) : ?>
		<div class="gmk-footer__trust" style="--gmk-n: <?php echo (int) count( $gstore_trust ); ?>">
			<?php foreach ( $gstore_trust as $gstore_item ) : ?>
				<div><?php echo gstore_icon( $gstore_item[0] ); // phpcs:ignore ?><span><strong><?php echo esc_html( $gstore_item[1] ); ?></strong><?php echo $gstore_item[2]; // phpcs:ignore ?></span></div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="gmk-footer__cols" style="--gmk-n: <?php echo (int) max( 1, count( $gstore_menus ) + ( $gstore_cats ? 1 : 0 ) ); ?>">
		<div class="gmk-footer__col gmk-footer__col--brand">
			<?php gstore_footer_logo(); ?>
			<?php if ( '' !== gstore_t( 'ft_about' ) ) : ?>
				<p><?php echo esc_html( gstore_t( 'ft_about' ) ); ?></p>
			<?php endif; ?>
			<?php if ( gstore_email() ) : ?>
				<a class="gmk-footer__mail" href="mailto:<?php echo esc_attr( gstore_email() ); ?>"><?php echo gstore_icon( 'mail' ); // phpcs:ignore ?> <?php echo esc_html( gstore_email() ); ?></a>
			<?php endif; ?>
		</div>
		<?php foreach ( $gstore_menus as $gstore_loc => $gstore_title ) : ?>
			<div class="gmk-footer__col">
				<?php if ( '' !== $gstore_title ) : ?>
					<h4><?php echo esc_html( $gstore_title ); ?></h4>
				<?php endif; ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => $gstore_loc,
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => '__return_empty_string',
					)
				);
				?>
			</div>
		<?php endforeach; ?>
		<?php if ( $gstore_cats ) : ?>
			<div class="gmk-footer__col">
				<?php if ( '' !== gstore_t( 'ft_cats' ) ) : ?>
					<h4><?php echo esc_html( gstore_t( 'ft_cats' ) ); ?></h4>
				<?php endif; ?>
				<ul>
					<?php foreach ( $gstore_cats as $term ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( '' !== gstore_t( 'ft_notice' ) ) : ?>
		<div class="gmk-footer__notice">
			<p>
				<?php echo esc_html( gstore_t( 'ft_notice' ) ); ?>
				<?php if ( gstore_t( 'ft_notice_url' ) && gstore_t( 'ft_notice_link' ) ) : ?>
					<a href="<?php echo esc_url( gstore_t( 'ft_notice_url' ) ); ?>"><?php echo esc_html( gstore_t( 'ft_notice_link' ) ); ?></a>
				<?php endif; ?>
			</p>
		</div>
	<?php endif; ?>

	<div class="gmk-footer__bottom">
		<?php echo gstore_pay_icons(); // phpcs:ignore ?>
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( gstore_t( 'ft_copy' ) ); ?></p>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
