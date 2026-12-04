<?php
/** Theme features, stylesheet, and WooCommerce layout. */
defined( 'ABSPATH' ) || exit;

function baha_setup() {
	load_theme_textdomain( 'theme_baha', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array( 'product_grid' => array( 'default_columns' => 4 ) ) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array( 'primary' => __( 'منوی اصلی', 'theme_baha' ) ) );
}
add_action( 'after_setup_theme', 'baha_setup' );

function baha_styles() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'baha', get_template_directory_uri() . '/style.css', array(), $version );
	if ( is_child_theme() ) {
		wp_enqueue_style( 'baha-child', get_stylesheet_uri(), array( 'baha' ), wp_get_theme()->get( 'Version' ) );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'baha-home', get_theme_file_uri( 'assets/css/home.css' ), array( 'baha' ), $version );
	}
}
add_action( 'wp_enqueue_scripts', 'baha_styles' );

function baha_woocommerce_layout() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	add_action( 'woocommerce_before_main_content', 'baha_woocommerce_open', 10 );
	add_action( 'woocommerce_after_main_content', 'baha_woocommerce_close', 10 );
}
add_action( 'after_setup_theme', 'baha_woocommerce_layout', 20 );

function baha_woocommerce_open() {
	echo '<main id="content" class="site-content">';
}

function baha_woocommerce_close() {
	echo '</main>';
}
