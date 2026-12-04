<?php
/** Theme entry point. */
defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/setup.php';

if ( is_admin() ) {
	require_once get_template_directory() . '/inc/updater.php';
}
