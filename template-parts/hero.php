<section class="hero" aria-labelledby="hero-title">
	<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/collection.webp' ) ); ?>" width="1440" height="960" alt="" fetchpriority="high">
	<div class="hero-content">
		<h1 id="hero-title"><?php esc_html_e( 'استایلِ هر روز', 'theme_baha' ); ?></h1>
		<p><?php esc_html_e( 'پوشاکی برای لحظه‌های روزمره و قرارهای خاص.', 'theme_baha' ); ?></p>
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<a class="baha-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'دیدن مجموعه', 'theme_baha' ); ?></a>
		<?php endif; ?>
	</div>
</section>
