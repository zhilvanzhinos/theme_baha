<?php get_header(); ?>
<main id="content">
	<?php get_template_part( 'template-parts/hero' ); ?>
	<?php if ( is_page() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( trim( get_the_content() ) !== '' ) : ?>
				<div class="site-content"><?php the_content(); ?></div>
			<?php endif; ?>
		<?php endwhile; ?>
	<?php endif; ?>
	<?php if ( function_exists( 'wc_get_page_permalink' ) && shortcode_exists( 'products' ) ) : ?>
		<section class="collection" aria-labelledby="latest-products">
			<div class="section-heading">
				<h2 id="latest-products"><?php esc_html_e( 'تازه‌های فروشگاه', 'theme_baha' ); ?></h2>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'همهٔ محصولات', 'theme_baha' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
		</section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
