<?php
$shop       = function_exists( 'wc_get_page_permalink' );
$posts_page = (int) get_option( 'page_for_posts' );
$categories = is_active_sidebar( 'baha-footer-categories' ) ? array() : baha_catalog_categories();
$privacy    = get_privacy_policy_url();
?>
<footer class="site-footer" dir="rtl">
	<div class="footer-bar">
		<div class="footer-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( is_active_sidebar( 'baha-footer-contact' ) ) : ?>
			<div class="footer-contact"><?php dynamic_sidebar( 'baha-footer-contact' ); ?></div>
		<?php endif; ?>
	</div>
	<div class="footer-columns">
		<div class="footer-column footer-about">
			<?php if ( is_active_sidebar( 'baha-footer-about' ) ) : ?>
				<?php dynamic_sidebar( 'baha-footer-about' ); ?>
			<?php else : ?>
				<h2 class="footer-widget-title"><?php esc_html_e( 'معرفی فروشگاه', 'theme_baha' ); ?></h2>
				<p class="footer-about-name"><?php bloginfo( 'name' ); ?></p>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p><?php bloginfo( 'description' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'پارچهٔ مجلسی، حریر، روسری، پوشاک فرم‌دهنده و لباس بچه‌گانه.', 'theme_baha' ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<div class="footer-column">
			<?php if ( is_active_sidebar( 'baha-footer-links' ) ) : ?>
				<?php dynamic_sidebar( 'baha-footer-links' ); ?>
			<?php else : ?>
				<h2 class="footer-widget-title"><?php esc_html_e( 'دسترسی سریع', 'theme_baha' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'صفحهٔ نخست', 'theme_baha' ); ?></a></li>
					<?php if ( $shop ) : ?>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'فروشگاه', 'theme_baha' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $posts_page && 'publish' === get_post_status( $posts_page ) ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>"><?php esc_html_e( 'مجله', 'theme_baha' ); ?></a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ( $categories || is_active_sidebar( 'baha-footer-categories' ) ) : ?>
			<div class="footer-column">
				<?php if ( is_active_sidebar( 'baha-footer-categories' ) ) : ?>
					<?php dynamic_sidebar( 'baha-footer-categories' ); ?>
				<?php else : ?>
					<h2 class="footer-widget-title"><?php esc_html_e( 'دسته‌بندی‌ها', 'theme_baha' ); ?></h2>
					<ul>
						<?php foreach ( $categories as $category ) : ?>
							<?php $link = get_term_link( $category ); ?>
							<?php if ( ! is_wp_error( $link ) ) : ?>
								<li><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $shop || $privacy || is_active_sidebar( 'baha-footer-help' ) ) : ?>
			<div class="footer-column">
				<?php if ( is_active_sidebar( 'baha-footer-help' ) ) : ?>
					<?php dynamic_sidebar( 'baha-footer-help' ); ?>
				<?php else : ?>
					<h2 class="footer-widget-title"><?php esc_html_e( 'خدمات مشتریان', 'theme_baha' ); ?></h2>
					<ul>
						<?php if ( $shop ) : ?>
							<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'حساب من', 'theme_baha' ); ?></a></li>
							<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'سبد خرید', 'theme_baha' ); ?></a></li>
						<?php endif; ?>
						<?php if ( $privacy ) : ?>
							<li><a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'حریم خصوصی', 'theme_baha' ); ?></a></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( is_active_sidebar( 'baha-footer-licenses' ) ) : ?>
			<div class="footer-column footer-licenses">
				<h2 class="footer-widget-title"><?php esc_html_e( 'مجوزها', 'theme_baha' ); ?></h2>
				<?php dynamic_sidebar( 'baha-footer-licenses' ); ?>
			</div>
		<?php endif; ?>
	</div>
</footer>
<?php get_template_part( 'template-parts/mobile-nav' ); ?>
<?php wp_footer(); ?>
</body>
</html>
