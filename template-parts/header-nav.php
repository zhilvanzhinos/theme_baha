<?php
if ( ! has_nav_menu( 'primary' ) ) {
	return;
}

$menu = wp_nav_menu(
	array(
		'theme_location' => 'primary',
		'container'      => false,
		'fallback_cb'    => false,
		'echo'           => false,
	)
);
if ( $menu ) :
	?>
	<nav class="<?php echo esc_attr( $args['class'] ); ?>" aria-label="<?php esc_attr_e( 'منوی اصلی', 'theme_baha' ); ?>">
		<?php echo $menu; ?>
	</nav>
<?php endif; ?>
