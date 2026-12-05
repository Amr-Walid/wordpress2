<?php
/**
 * Product archive template.
 *
 * @package Greenio
 */

get_header();
?>
<div class="page-hero">
	<div class="container">
		<h1><?php esc_html_e( 'Our Honey & Herbal Teas', 'greenio' ); ?></h1>
		<p style="color:rgba(255,255,255,.9);max-width:600px;margin:0 auto;"><?php esc_html_e( 'Browse our full collection of raw honey varieties and hand-blended botanical teas.', 'greenio' ); ?></p>
	</div>
</div>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="product-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php greenio_product_card( get_the_ID() ); ?>
				<?php endwhile; ?>
			</div>
			<div style="margin-top:40px;text-align:center;">
				<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
			</div>
		<?php else : ?>
			<p class="text-center"><?php esc_html_e( 'No products found yet. Check back soon!', 'greenio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
