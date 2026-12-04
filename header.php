<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'رفتن به محتوا', 'theme_baha' ); ?></a>
<?php if ( is_front_page() ) : ?>
	<?php get_template_part( 'template-parts/home-header' ); ?>
<?php else : ?>
<header class="site-header">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<?php endif; ?>
	<nav class="site-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'theme_baha' ); ?>">
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) ); ?>
		<?php else : ?>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'خانه', 'theme_baha' ); ?></a></li>
				<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'فروشگاه', 'theme_baha' ); ?></a></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</nav>
	<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
		<div class="header-links">
			<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'حساب من', 'theme_baha' ); ?></a>
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'سبد خرید', 'theme_baha' ); ?></a>
		</div>
	<?php endif; ?>
</header>
<?php endif; ?>
