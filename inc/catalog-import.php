<?php
/** Optional, additive WooCommerce category import. */
defined( 'ABSPATH' ) || exit;

function baha_import_catalog_categories() {
	$file = __DIR__ . '/catalog/product-categories.json';
	$rows = is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : null;
	if ( ! taxonomy_exists( 'product_cat' ) || ! is_array( $rows ) ) {
		return new WP_Error( 'baha_catalog_unavailable', __( 'ووکامرس یا فایل دسته‌بندی در دسترس نیست.', 'theme_baha' ) );
	}

	$term_ids = array( '' => 0 );
	$result   = array( 'created' => 0, 'existing' => 0, 'errors' => array() );

	foreach ( $rows as $row ) {
		$slug = $row['slug'];
		$name = $row['name'];
		if ( ! array_key_exists( $row['parent'], $term_ids ) ) {
			$result['errors'][] = $name;
			continue;
		}

		$parent = $term_ids[ $row['parent'] ];
		$term   = get_term_by( 'slug', $slug, 'product_cat' );

		if ( $term && (int) $term->parent !== $parent ) {
			$result['errors'][] = $name;
			continue;
		}

		$existing = $term ? array( 'term_id' => $term->term_id ) : term_exists( $name, 'product_cat', $parent );
		if ( $existing ) {
			$term_ids[ $slug ] = (int) $existing['term_id'];
			++$result['existing'];
			continue;
		}

		$inserted = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'parent' => $parent ) );
		if ( is_wp_error( $inserted ) ) {
			$result['errors'][] = $name;
			continue;
		}

		$term_ids[ $slug ] = (int) $inserted['term_id'];
		++$result['created'];
	}

	return $result;
}

function baha_catalog_admin_menu() {
	if ( taxonomy_exists( 'product_cat' ) ) {
		add_submenu_page(
			'edit.php?post_type=product',
			__( 'دسته‌بندی‌های پیشنهادی بها', 'theme_baha' ),
			__( 'دسته‌بندی‌های پیشنهادی بها', 'theme_baha' ),
			'manage_product_terms',
			'baha-catalog',
			'baha_catalog_admin_page'
		);
	}
}
add_action( 'admin_menu', 'baha_catalog_admin_menu' );

function baha_catalog_admin_page() {
	if ( ! current_user_can( 'manage_product_terms' ) ) {
		wp_die( esc_html__( 'دسترسی کافی ندارید.', 'theme_baha' ), '', array( 'response' => 403 ) );
	}

	$result = null;
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		check_admin_referer( 'baha_import_catalog' );
		$result = baha_import_catalog_categories();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'دسته‌بندی‌های پیشنهادی بها', 'theme_baha' ); ?></h1>
		<?php if ( is_wp_error( $result ) ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $result->get_error_message() ); ?></p></div>
		<?php elseif ( is_array( $result ) ) : ?>
			<div class="notice <?php echo $result['errors'] ? 'notice-warning' : 'notice-success'; ?>">
				<p><?php printf( esc_html__( '%1$d دسته افزوده شد و %2$d دسته از قبل وجود داشت.', 'theme_baha' ), (int) $result['created'], (int) $result['existing'] ); ?></p>
				<?php if ( $result['errors'] ) : ?>
					<p><?php printf( esc_html__( 'دسته‌های افزوده‌نشده را بررسی کنید: %s', 'theme_baha' ), esc_html( implode( '، ', $result['errors'] ) ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<p><?php esc_html_e( 'پنج گروه اصلی پارچهٔ مجلسی، حریر، روسری، گن فرم‌دهنده و لباس بچه‌گانه به همراه زیرمجموعه‌ها وارد می‌شوند. دسته‌ها و محصولات موجود حفظ می‌شوند.', 'theme_baha' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'baha_import_catalog' ); ?>
			<?php submit_button( __( 'وارد کردن دسته‌بندی‌ها', 'theme_baha' ) ); ?>
		</form>
		<p><a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ); ?>"><?php esc_html_e( 'مدیریت دسته‌های محصولات', 'theme_baha' ); ?></a></p>
	</div>
	<?php
}
