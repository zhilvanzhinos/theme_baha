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
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'baha-product', get_theme_file_uri( 'assets/css/product.css' ), array( 'baha' ), $version );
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
	if ( is_product() ) {
		echo '<main id="content" class="site-content baha-single-product" dir="rtl">';
		return;
	}
	echo '<main id="content" class="site-content">';
}

function baha_woocommerce_close() {
	echo '</main>';
}

/** Render the same category section in Elementor's Shortcode widget. */
function baha_product_categories_shortcode() {
	ob_start();
	get_template_part( 'template-parts/product-categories' );
	return ob_get_clean();
}
add_shortcode( 'baha_product_categories', 'baha_product_categories_shortcode' );

/** Supply a homepage description when a dedicated SEO plugin is absent. */
function baha_home_meta_description() {
	if ( ! is_front_page()
		|| defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		return;
	}

	$page = is_page() ? get_queried_object() : null;
	$description = $page instanceof WP_Post ? $page->post_excerpt : '';
	if ( '' === trim( $description ) ) {
		$description = __( 'فروشگاه اینترنتی پارچهٔ مجلسی، حریر، روسری، گن فرم‌دهندهٔ باسن و هیپ‌دیپ و پوشاک بچه‌گانه.', 'theme_baha' );
	}

	$description = trim( wp_strip_all_tags( (string) apply_filters( 'baha_home_meta_description', $description ), true ) );
	if ( '' !== $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	}
}
add_action( 'wp_head', 'baha_home_meta_description' );

/** Localize purchase buttons while preserving links to product options or external shops. */
function baha_shop_add_to_cart_text( $text, $product ) {
	if ( $product->is_type( 'variable' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return __( 'انتخاب گزینه‌ها', 'theme_baha' );
	}
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return __( 'افزودن به سبد خرید', 'theme_baha' );
	}
	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'baha_shop_add_to_cart_text', 10, 2 );

function baha_product_add_to_cart_text( $text, $product ) {
	return $product->is_type( 'external' ) ? $text : __( 'افزودن به سبد خرید', 'theme_baha' );
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'baha_product_add_to_cart_text', 10, 2 );

function baha_shop_add_to_cart_description( $text, $product ) {
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		/* translators: %s: Product name. */
		return sprintf( __( 'افزودن به سبد خرید: %s', 'theme_baha' ), $product->get_name() );
	}
	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_description', 'baha_shop_add_to_cart_description', 10, 2 );

/** Actual top-level WooCommerce categories used for navigation. */
function baha_catalog_categories() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$default = (int) get_option( 'default_product_cat' );
	$terms   = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => $default ? array( $default ) : array(),
			'number'     => 6,
			'orderby'    => 'menu_order',
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

function baha_register_widget_areas() {
	$areas = array(
		'baha-footer-contact'    => __( 'پابرگ · نوار تماس و شبکه‌های اجتماعی', 'theme_baha' ),
		'baha-footer-about'      => __( 'پابرگ · معرفی فروشگاه (راست)', 'theme_baha' ),
		'baha-footer-links'      => __( 'پابرگ · دسترسی سریع', 'theme_baha' ),
		'baha-footer-categories' => __( 'پابرگ · دسته‌بندی‌ها', 'theme_baha' ),
		'baha-footer-help'       => __( 'پابرگ · خدمات مشتریان', 'theme_baha' ),
		'baha-footer-licenses'  => __( 'پابرگ · مجوزها (چپ)', 'theme_baha' ),
		'baha-product-services' => __( 'صفحهٔ محصول · خدمات فروشگاه', 'theme_baha' ),
	);

	foreach ( $areas as $id => $name ) {
		register_sidebar(
			array(
				'id'            => $id,
				'name'          => $name,
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="footer-widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'baha_register_widget_areas' );

function baha_latest_posts_shortcode() {
	ob_start();
	get_template_part( 'template-parts/latest-posts' );
	return ob_get_clean();
}
add_shortcode( 'baha_latest_posts', 'baha_latest_posts_shortcode' );

function baha_is_offer_catalog() {
	return function_exists( 'is_shop' ) && is_shop() && '1' === ( $_GET['baha_offers'] ?? '' );
}

function baha_filter_offer_catalog( $query ) {
	if ( ! baha_is_offer_catalog() ) {
		return;
	}

	$on_sale = wc_get_product_ids_on_sale();
	$include = (array) $query->get( 'post__in', array() );
	if ( $include ) {
		$on_sale = array_intersect( $include, $on_sale );
	}
	$query->set( 'post__in', $on_sale ? array_values( $on_sale ) : array( 0 ) );
}
add_action( 'woocommerce_product_query', 'baha_filter_offer_catalog' );

function baha_offer_catalog_title( $title ) {
	return baha_is_offer_catalog() ? __( 'پیشنهاد ویژه', 'theme_baha' ) : $title;
}
add_filter( 'woocommerce_page_title', 'baha_offer_catalog_title' );

/** Keep the three storefront shortcuts out of the header's primary menu. */
function baha_header_menu_items( $items, $args ) {
	if ( 'primary' !== ( $args->theme_location ?? '' ) ) {
		return $items;
	}

	$urls = array( home_url( '/' ) );
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$urls[] = wc_get_page_permalink( 'shop' );
		$urls[] = get_post_type_archive_link( 'product' );
	}
	if ( get_option( 'page_for_posts' ) ) {
		$urls[] = get_permalink( (int) get_option( 'page_for_posts' ) );
	}

	$paths = array_map( 'untrailingslashit', array_filter( $urls ) );
	$labels = array( __( 'خانه', 'theme_baha' ), __( 'فروشگاه', 'theme_baha' ), __( 'مجله', 'theme_baha' ) );

	return array_filter(
		$items,
		static function ( $item ) use ( $paths, $labels ) {
			return ! in_array( untrailingslashit( $item->url ), $paths, true )
				&& ! in_array( trim( wp_strip_all_tags( $item->title ) ), $labels, true );
		}
	);
}
add_filter( 'wp_nav_menu_objects', 'baha_header_menu_items', 10, 2 );

function baha_product_child_categories() {
	if ( ! is_product_category() || 'products' !== woocommerce_get_loop_display_mode() ) {
		return;
	}
	$children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => get_queried_object_id(),
			'hide_empty' => false,
		)
	);
	if ( ! $children || is_wp_error( $children ) ) {
		return;
	}
	?>
	<nav class="baha-child-categories" aria-label="<?php esc_attr_e( 'زیرمجموعه‌ها', 'theme_baha' ); ?>">
		<ul>
			<?php foreach ( $children as $child ) : ?>
				<?php $url = get_term_link( $child ); ?>
				<?php if ( ! is_wp_error( $url ) ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $child->name ); ?></a></li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
}
add_action( 'woocommerce_archive_description', 'baha_product_child_categories', 20 );
