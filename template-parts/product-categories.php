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
?>
<section class="home-categories" aria-labelledby="category-title">
	<h2 id="category-title" class="home-section-title"><?php esc_html_e( 'خرید بر اساس دسته‌بندی', 'theme_baha' ); ?></h2>
	<ul class="category-grid">
		<?php foreach ( $categories as $category ) : ?>
			<?php
			$link = get_term_link( $category );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$image = (int) get_term_meta( $category->term_id, 'thumbnail_id', true );
			?>
			<li>
				<a class="category-card" href="<?php echo esc_url( $link ); ?>">
					<?php if ( $image ) : ?>
						<?php echo wp_get_attachment_image( $image, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<span class="category-mark" aria-hidden="true">✦</span>
					<?php endif; ?>
					<span><?php echo esc_html( $category->name ); ?></span>
					<span class="category-arrow" aria-hidden="true">←</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
