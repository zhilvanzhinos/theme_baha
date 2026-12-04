<?php
$has_shop = function_exists( 'wc_get_page_permalink' );
?>
<header class="home-header" dir="rtl">
	<?php get_template_part( 'template-parts/header-nav', null, array( 'class' => 'home-nav' ) ); ?>
	<div class="home-brand">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand-mark" aria-hidden="true">✦</span>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>
		<?php endif; ?>
	</div>
	<?php get_template_part( 'template-parts/header-cart' ); ?>
	<div class="home-search">
		<?php if ( $has_shop ) : ?>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="baha-product-search"><?php esc_html_e( 'جست‌وجوی محصول', 'theme_baha' ); ?></label>
				<input id="baha-product-search" name="s" type="search" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجوی محصول', 'theme_baha' ); ?>" required>
				<input name="post_type" type="hidden" value="product">
				<button type="submit" aria-label="<?php esc_attr_e( 'جست‌وجو', 'theme_baha' ); ?>">
					<svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
				</button>
			</form>
		<?php else : ?>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</header>
