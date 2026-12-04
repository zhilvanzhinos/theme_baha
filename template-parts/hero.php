<section class="home-hero" aria-labelledby="hero-title">
	<div class="home-hero-content">
		<p class="hero-kicker"><?php esc_html_e( 'فروشگاه پارچه و پوشاک', 'theme_baha' ); ?></p>
		<h1 id="hero-title"><?php esc_html_e( 'از انتخاب پارچه تا لباس آماده', 'theme_baha' ); ?></h1>
		<p class="hero-description"><?php esc_html_e( 'پارچهٔ مجلسی و حریر، روسری، گن‌های فرم‌دهندهٔ باسن و هیپ‌دیپ و پوشاک بچه‌گانه را در فروشگاه پیدا کنید.', 'theme_baha' ); ?></p>
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<div class="hero-actions">
				<a class="home-pill home-pill-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'مشاهدهٔ فروشگاه', 'theme_baha' ); ?> <span aria-hidden="true">←</span></a>
				<a class="home-pill home-pill-secondary" href="#latest-products"><?php esc_html_e( 'تازه‌های فروشگاه', 'theme_baha' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
	<div class="home-hero-media">
		<img
			src="<?php echo esc_url( get_theme_file_uri( 'assets/images/collection.webp' ) ); ?>"
			srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/collection-560.webp' ) ); ?> 560w, <?php echo esc_url( get_theme_file_uri( 'assets/images/collection-960.webp' ) ); ?> 960w, <?php echo esc_url( get_theme_file_uri( 'assets/images/collection.webp' ) ); ?> 1440w"
			sizes="(max-width: 44rem) min(80vw, 27rem), min(43vw, 40rem)"
			width="1440" height="960"
			alt="<?php esc_attr_e( 'کت زنانهٔ یاسی همراه با شلوار کرم و کیف زرشکی', 'theme_baha' ); ?>"
			fetchpriority="high"
		>
		<span class="hero-sparkle hero-sparkle-top" aria-hidden="true">✦</span>
		<span class="hero-sparkle hero-sparkle-bottom" aria-hidden="true">✧</span>
	</div>
</section>
