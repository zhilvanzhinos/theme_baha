<?php
/** Presentation for the native WooCommerce single product template. */
defined( 'ABSPATH' ) || exit;

function baha_single_product_layout() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	add_action( 'woocommerce_single_product_summary', 'baha_product_details_open', 1 );
	add_action( 'woocommerce_single_product_summary', 'baha_product_features', 22 );
	add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 25 );
	add_action( 'woocommerce_single_product_summary', 'baha_product_purchase_open', 28 );
	add_action( 'woocommerce_single_product_summary', 'baha_product_vendor', 29 );
	add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 29 );
	add_action( 'woocommerce_single_product_summary', 'baha_product_purchase_close', 55 );
	add_action( 'woocommerce_after_single_product_summary', 'baha_product_services', 5 );

	add_filter( 'woocommerce_sale_flash', 'baha_single_sale_badge' );
	add_filter( 'woocommerce_breadcrumb_defaults', 'baha_product_breadcrumb_labels' );
	add_filter( 'woocommerce_product_related_products_heading', 'baha_product_related_heading' );
	add_filter( 'woocommerce_product_tabs', 'baha_product_tab_labels', 20 );
	add_filter( 'woocommerce_product_description_heading', 'baha_product_description_heading' );
	add_filter( 'woocommerce_product_additional_information_heading', 'baha_product_features_heading' );
}
add_action( 'wp', 'baha_single_product_layout' );

function baha_product_details_open() {
	echo '<div class="baha-product-details">';
}

function baha_product_purchase_open() {
	echo '</div><section class="baha-product-purchase" aria-labelledby="baha-purchase-title"><h2 id="baha-purchase-title">';
	esc_html_e( 'خرید محصول', 'theme_baha' );
	echo '</h2>';
}

function baha_product_purchase_close() {
	echo '</section>';
}

function baha_product_features() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$features = array();
	foreach ( $product->get_attributes() as $attribute ) {
		if ( $attribute->get_visible() ) {
			$value = $product->get_attribute( $attribute->get_name() );
			if ( '' !== $value ) {
				$features[] = array( wc_attribute_label( $attribute->get_name(), $product ), $value );
			}
		}

		if ( count( $features ) >= 5 ) {
			break;
		}
	}

	if ( ! $features ) {
		return;
	}
	?>
	<section class="baha-product-features" aria-labelledby="baha-features-title">
		<h2 id="baha-features-title"><?php esc_html_e( 'ویژگی‌های محصول', 'theme_baha' ); ?></h2>
		<dl>
			<?php foreach ( $features as list( $label, $value ) ) : ?>
				<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</section>
	<?php
}

function baha_product_vendor() {
	global $product;
	if ( ! $product instanceof WC_Product || ! function_exists( 'dokan_get_vendor_by_product' ) ) {
		return;
	}

	$vendor = dokan_get_vendor_by_product( $product->get_id() );
	if ( ! is_object( $vendor ) || ! is_callable( array( $vendor, 'get_shop_url' ) ) || ! $vendor->get_shop_name()
		|| ( function_exists( 'dokan_is_seller_enabled' ) && ! dokan_is_seller_enabled( $vendor->get_id() ) ) ) {
		return;
	}
	?>
	<p class="baha-product-vendor">
		<span><?php esc_html_e( 'فروشنده', 'theme_baha' ); ?></span>
		<a href="<?php echo esc_url( $vendor->get_shop_url() ); ?>"><?php echo esc_html( $vendor->get_shop_name() ); ?></a>
	</p>
	<?php
}

function baha_product_services() {
	if ( ! is_active_sidebar( 'baha-product-services' ) ) {
		return;
	}
	?>
	<section class="baha-product-services" aria-label="<?php esc_attr_e( 'خدمات فروشگاه', 'theme_baha' ); ?>">
		<?php dynamic_sidebar( 'baha-product-services' ); ?>
	</section>
	<?php
}

function baha_single_sale_badge( $html ) {
	if ( ! in_the_loop() || (int) get_the_ID() !== get_queried_object_id() ) {
		return $html;
	}
	return '<span class="onsale">' . esc_html__( 'تخفیف', 'theme_baha' ) . '</span>';
}

function baha_product_description_heading() {
	return __( 'توضیحات محصول', 'theme_baha' );
}

function baha_product_features_heading() {
	return __( 'مشخصات تکمیلی', 'theme_baha' );
}

function baha_product_tab_labels( $tabs ) {
	global $product;
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = __( 'توضیحات', 'theme_baha' );
	}
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title'] = baha_product_features_heading();
	}
	if ( isset( $tabs['seller'] ) ) {
		$tabs['seller']['title'] = __( 'اطلاعات فروشنده', 'theme_baha' );
	}
	if ( isset( $tabs['more_seller_product'] ) ) {
		$tabs['more_seller_product']['title'] = __( 'محصولات دیگر فروشنده', 'theme_baha' );
	}
	if ( isset( $tabs['reviews'] ) && $product instanceof WC_Product ) {
		/* translators: %s: Number of reviews. */
		$tabs['reviews']['title'] = sprintf( __( 'دیدگاه‌ها (%s)', 'theme_baha' ), number_format_i18n( $product->get_review_count() ) );
	}
	return $tabs;
}


function baha_product_breadcrumb_labels( $defaults ) {
	$defaults['home'] = __( 'خانه', 'theme_baha' );
	return $defaults;
}

function baha_product_related_heading() {
	return __( 'محصولات مرتبط', 'theme_baha' );
}
