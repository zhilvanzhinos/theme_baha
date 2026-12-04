<?php
/** Button colors in the WordPress Customizer. */
defined( 'ABSPATH' ) || exit;

function baha_button_color_options() {
	return array(
		'primary_background'   => array( __( 'زمینهٔ دکمهٔ اصلی', 'theme_baha' ), '#593468' ),
		'primary_text'         => array( __( 'نوشتهٔ دکمهٔ اصلی', 'theme_baha' ), '#ffffff' ),
		'secondary_background' => array( __( 'زمینهٔ دکمهٔ فرعی', 'theme_baha' ), '#f5dce7' ),
		'secondary_text'       => array( __( 'نوشتهٔ دکمهٔ فرعی', 'theme_baha' ), '#633b5d' ),
	);
}

function baha_register_button_colors( $customizer ) {
	$customizer->add_section(
		'baha_button_colors',
		array( 'title' => __( 'رنگ دکمه‌های بها', 'theme_baha' ), 'priority' => 45 )
	);
	foreach ( baha_button_color_options() as $key => list( $label, $default ) ) {
		$id = 'baha_button_' . $key;
		$customizer->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color' ) );
		$customizer->add_control(
			new WP_Customize_Color_Control(
				$customizer,
				$id,
				array( 'label' => $label, 'section' => 'baha_button_colors' )
			)
		);
	}
}
add_action( 'customize_register', 'baha_register_button_colors' );

function baha_enqueue_button_colors() {
	$variables = array();
	foreach ( baha_button_color_options() as $key => list( , $default ) ) {
		$color       = sanitize_hex_color( get_theme_mod( 'baha_button_' . $key, $default ) ) ?: $default;
		$variables[] = '--baha-button-' . str_replace( '_', '-', $key ) . ': ' . $color;
	}
	wp_add_inline_style( 'baha', ':root { ' . implode( '; ', $variables ) . '; }' );
}
add_action( 'wp_enqueue_scripts', 'baha_enqueue_button_colors', 20 );
