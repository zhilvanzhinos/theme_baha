<?php get_header(); ?>
<main id="content" class="site-content">
	<?php if ( is_archive() ) : ?>
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description(); ?>
	<?php elseif ( is_home() && get_option( 'page_for_posts' ) && have_posts() ) : ?>
		<h1><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ); ?></h1>
	<?php elseif ( is_search() ) : ?>
		<h1><?php printf( esc_html__( 'نتایج جست‌وجو برای %s', 'theme_baha' ), esc_html( get_search_query( false ) ) ); ?></h1>
	<?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<?php if ( is_singular() ) : ?>
					<?php the_title( '<h1>', '</h1>' ); ?>
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				<?php else : ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'محتوایی پیدا نشد', 'theme_baha' ); ?></h1>
		<?php get_search_form(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
