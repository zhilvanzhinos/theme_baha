<?php
if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}

$shop_url = get_post_type_archive_link( 'product' ) ?: wc_get_page_permalink( 'shop' );
$items    = array(
	'home'    => array(
		'label'   => __( 'خانه', 'theme_baha' ),
		'url'     => home_url( '/' ),
		'current' => is_front_page(),
		'path'    => 'm3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v6H4a1 1 0 0 1-1-1Z',
	),
	'shop'    => array(
		'label'   => __( 'فروشگاه', 'theme_baha' ),
		'url'     => $shop_url,
		'current' => is_shop() && ! baha_is_offer_catalog(),
		'path'    => 'M4 10v10h16V10M2 10l2-6h16l2 6c0 3-4 3-5 1-1 2-4 2-5 0-1 2-4 2-5 0-1 2-5 2-5-1Zm7 10v-6h6v6',
	),
	'offers'  => array(
		'label'   => __( 'پیشنهاد ویژه', 'theme_baha' ),
		'url'     => add_query_arg( 'baha_offers', '1', $shop_url ),
		'current' => baha_is_offer_catalog(),
		'path'    => 'M3 4a1 1 0 0 1 1-1h7l10 10a2 2 0 0 1 0 2.8l-5.2 5.2a2 2 0 0 1-2.8 0L3 11Zm4.5 4h.01',
	),
	'account' => array(
		'label'   => __( 'حساب کاربری', 'theme_baha' ),
		'url'     => wc_get_page_permalink( 'myaccount' ),
		'current' => is_account_page(),
		'path'    => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21a8 8 0 0 1 16 0',
	),
);
?>
<nav class="baha-mobile-nav" dir="rtl" aria-label="<?php esc_attr_e( 'دسترسی سریع فروشگاه در موبایل', 'theme_baha' ); ?>">
	<ul>
		<?php foreach ( $items as $item ) : ?>
			<li>
				<a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>>
					<svg aria-hidden="true" focusable="false" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr( $item['path'] ); ?>"/></svg>
					<span><?php echo esc_html( $item['label'] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
