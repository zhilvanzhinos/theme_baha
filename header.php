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
<header class="site-header" dir="rtl">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/header-nav', null, array( 'class' => 'site-nav' ) ); ?>
	<?php get_template_part( 'template-parts/header-cart' ); ?>
</header>
<?php endif; ?>
