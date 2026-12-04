<?php
$has_shop = function_exists( 'wc_get_page_permalink' );
?>
<header class="home-header" dir="rtl">
	<nav class="home-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'theme_baha' ); ?>">
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) ); ?>
		<?php else : ?>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-current="page"><?php esc_html_e( 'خانه', 'theme_baha' ); ?></a></li>
				<?php if ( $has_shop ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'فروشگاه', 'theme_baha' ); ?></a></li>
				<?php endif; ?>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'مجله', 'theme_baha' ); ?></a></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</nav>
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
	<div class="home-tools">
		<?php if ( $has_shop ) : ?>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="baha-product-search"><?php esc_html_e( 'جست‌وجوی محصول', 'theme_baha' ); ?></label>
				<input id="baha-product-search" name="s" type="search" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجوی محصول', 'theme_baha' ); ?>" required>
				<input name="post_type" type="hidden" value="product">
				<button type="submit" aria-label="<?php esc_attr_e( 'جست‌وجو', 'theme_baha' ); ?>">
					<svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
				</button>
			</form>
			<a class="home-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'سبد خرید', 'theme_baha' ); ?>">
				<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8h14l1.5 13h-17L5 8Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>
			</a>
			<a class="home-account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'حساب من', 'theme_baha' ); ?></a>
		<?php else : ?>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</header>
