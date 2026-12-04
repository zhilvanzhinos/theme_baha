<?php
/** Theme entry point. */
defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/button-colors.php';
require_once get_template_directory() . '/inc/product-page.php';

if ( is_admin() ) {
	require_once get_template_directory() . '/inc/catalog-import.php';
	require_once get_template_directory() . '/inc/updater.php';
}
