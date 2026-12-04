<?php
/** Show actual top-level WooCommerce categories, ordered as in the catalog. */
$uncategorized = (int) get_option( 'default_product_cat' );
$categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'exclude'    => $uncategorized ? array( $uncategorized ) : array(),
		'number'     => 6,
		'orderby'    => 'menu_order',
	)
);
if ( is_wp_error( $categories ) || ! $categories ) {
	return;
}
$icons = array(
	'evening'          => 'evening',
	'پارچه مجلسی'      => 'evening',
	'پارچهٔ مجلسی'     => 'evening',
	'chiffon'          => 'chiffon',
	'حریر'             => 'chiffon',
	'scarf'            => 'scarf',
	'روسری'            => 'scarf',
	'shapewear'        => 'shapewear',
	'گن فرم‌دهنده باسن و هیپ‌دیپ' => 'shapewear',
	'گن فرم‌دهندهٔ باسن و هیپ‌دیپ' => 'shapewear',
	'kids'             => 'kids',
	'لباس بچه‌گانه'    => 'kids',
);
$heading_id = wp_unique_id( 'baha-category-title-' );
?>
<section class="home-categories" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="home-section-title"><?php esc_html_e( 'خرید بر اساس دسته‌بندی', 'theme_baha' ); ?></h2>
	<ul class="category-grid">
		<?php foreach ( $categories as $category ) : ?>
			<?php
			$link = get_term_link( $category );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$icon = $icons[ urldecode( $category->slug ) ] ?? $icons[ $category->name ] ?? 'default';
			?>
			<li>
				<a class="category-card" href="<?php echo esc_url( $link ); ?>">
					<img class="category-icon" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/categories/' . $icon . '.svg' ) ); ?>" width="64" height="64" alt="">
					<span><?php echo esc_html( $category->name ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
