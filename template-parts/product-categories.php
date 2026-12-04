<?php
/** Show actual top-level WooCommerce categories, ordered as in the catalog. */
$categories = baha_catalog_categories();
if ( ! $categories ) {
	return;
}
$heading_id = wp_unique_id( 'baha-category-title-' );
?>
<section id="product-categories" class="home-categories" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="home-section-title"><?php esc_html_e( 'خرید بر اساس دسته‌بندی', 'theme_baha' ); ?></h2>
	<ul class="category-grid">
		<?php foreach ( $categories as $category ) : ?>
			<?php
			$link = get_term_link( $category );
			if ( is_wp_error( $link ) ) {
				continue;
			}
			$thumbnail_id = (int) get_term_meta( $category->term_id, 'thumbnail_id', true );
			?>
			<li>
				<a class="category-card" href="<?php echo esc_url( $link ); ?>">
					<?php if ( $thumbnail_id ) : ?>
						<?php echo wp_get_attachment_image( $thumbnail_id, 'thumbnail', false, array( 'class' => 'category-image', 'alt' => '', 'loading' => 'lazy', 'sizes' => '76px' ) ); ?>
					<?php endif; ?>
					<span><?php echo esc_html( $category->name ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
