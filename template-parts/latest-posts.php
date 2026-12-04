<?php
$articles = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish', 'has_password' => false ) );
if ( ! $articles ) {
	return;
}

$section_id = wp_unique_id( 'baha-journal-title-' );
$posts_page = (int) get_option( 'page_for_posts' );
?>
<section class="home-journal" aria-labelledby="<?php echo esc_attr( $section_id ); ?>">
	<h2 id="<?php echo esc_attr( $section_id ); ?>" class="home-section-title"><?php esc_html_e( 'آخرین مطالب مجله', 'theme_baha' ); ?></h2>
	<div class="journal-grid">
		<?php foreach ( $articles as $article ) : ?>
			<?php
			$title = get_the_title( $article ) ?: __( 'نوشتهٔ مجله', 'theme_baha' );
			$image = get_the_post_thumbnail( $article, 'medium', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 40rem) 32vw, 15vw' ) );
			?>
			<article class="journal-card<?php echo $image ? ' journal-card-has-image' : ''; ?>">
				<a class="journal-link" href="<?php echo esc_url( get_permalink( $article ) ); ?>">
					<div class="journal-copy">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $article ) ); ?>"><?php echo esc_html( get_the_date( '', $article ) ); ?></time>
						<h3><?php echo esc_html( $title ); ?></h3>
						<span class="journal-read" aria-hidden="true"><?php esc_html_e( 'مطالعهٔ مطلب', 'theme_baha' ); ?> <span>←</span></span>
					</div>
					<?php if ( $image ) : ?>
						<div class="journal-image"><?php echo $image; ?></div>
					<?php endif; ?>
				</a>
			</article>
		<?php endforeach; ?>
	</div>
	<?php if ( $posts_page && 'publish' === get_post_status( $posts_page ) ) : ?>
		<a class="journal-archive" href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>"><?php esc_html_e( 'همهٔ مطالب مجله', 'theme_baha' ); ?> <span aria-hidden="true">←</span></a>
	<?php endif; ?>
</section>
