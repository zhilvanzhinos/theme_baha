<?php
get_header();

$elementor_document = is_page() && did_action( 'elementor/loaded' )
	? \Elementor\Plugin::$instance->documents->get( get_queried_object_id() )
	: null;
if ( $elementor_document && $elementor_document->is_built_with_elementor() ) :
	?>
	<main id="content" class="baha-home baha-elementor" dir="rtl">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php the_content(); ?>
		<?php endwhile; ?>
	</main>
	<?php get_footer(); ?>
	<?php return; ?>
<?php endif; ?>
<main id="content" class="baha-home" dir="rtl">
	<?php get_template_part( 'template-parts/hero' ); ?>
	<?php if ( is_page() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php if ( trim( get_the_content() ) !== '' ) : ?>
				<div class="site-content"><?php the_content(); ?></div>
			<?php endif; ?>
		<?php endwhile; ?>
	<?php endif; ?>
	<?php if ( function_exists( 'wc_get_page_permalink' ) && shortcode_exists( 'products' ) ) : ?>
		<?php get_template_part( 'template-parts/product-categories' ); ?>
		<section class="home-collection" aria-labelledby="latest-products">
			<div class="collection-heading">
				<h2 id="latest-products" class="home-section-title"><?php esc_html_e( 'تازه‌های فروشگاه', 'theme_baha' ); ?></h2>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'همهٔ محصولات', 'theme_baha' ); ?> <span aria-hidden="true">←</span></a>
			</div>
			<?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/latest-posts' ); ?>
</main>
<?php get_footer(); ?>
