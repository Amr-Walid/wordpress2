<?php
/**
 * Single product template.
 *
 * @package Greenio
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pid       = get_the_ID();
	$price     = greenio_meta( $pid, 'price' );
	$old_price = greenio_meta( $pid, 'old_price' );
	$rating    = greenio_meta( $pid, 'rating', 5 );
	$cat       = greenio_meta( $pid, 'category_label' );
	$weight    = greenio_meta( $pid, 'weight' );
	$origin    = greenio_meta( $pid, 'origin' );
	$ingredients = greenio_meta( $pid, 'ingredients' );
	$benefits  = greenio_meta( $pid, 'benefits', array() );
	$discount  = 0;
	if ( $old_price && $price && (float) $old_price > (float) $price ) {
		$discount = round( ( ( (float) $old_price - (float) $price ) / (float) $old_price ) * 100 );
	}
	$thumb = has_post_thumbnail()
		? get_the_post_thumbnail_url( $pid, 'full' )
		: GREENIO_URI . '/assets/images/placeholder.svg';
	?>
	<article class="single-product">
		<div class="container">
			<div class="sp-grid">

				<div class="sp-gallery">
					<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>">
				</div>

				<div class="sp-info">
					<?php if ( $cat ) : ?><div class="sp-cat"><?php echo esc_html( $cat ); ?></div><?php endif; ?>
					<h1 class="sp-title"><?php the_title(); ?></h1>
					<?php echo greenio_stars( $rating ); // phpcs:ignore ?>

					<div class="sp-price" style="margin-top:12px">
						<?php if ( $discount > 0 ) : ?><span class="old"><?php echo greenio_price( $old_price ); // phpcs:ignore ?></span><?php endif; ?>
						<?php echo greenio_price( $price ); // phpcs:ignore ?>
						<?php if ( $discount > 0 ) : ?><span class="badge" style="position:static;display:inline-block;margin-left:10px;vertical-align:middle;">-<?php echo esc_html( $discount ); ?>%</span><?php endif; ?>
					</div>

					<div class="sp-desc"><?php echo wpautop( wp_kses_post( get_the_content() ) ); // phpcs:ignore ?></div>

					<div class="sp-meta">
						<?php if ( $weight ) : ?>
							<div class="m"><div class="k">Weight / Size</div><div class="v"><?php echo esc_html( $weight ); ?></div></div>
						<?php endif; ?>
						<?php if ( $origin ) : ?>
							<div class="m"><div class="k">Origin</div><div class="v"><?php echo esc_html( $origin ); ?></div></div>
						<?php endif; ?>
					</div>

					<?php if ( $ingredients ) : ?>
						<div class="sp-block">
							<h3><?php esc_html_e( 'Ingredients', 'greenio' ); ?></h3>
							<p><?php echo nl2br( esc_html( $ingredients ) ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $benefits ) && is_array( $benefits ) ) : ?>
						<div class="sp-block">
							<h3><?php esc_html_e( 'Health Benefits', 'greenio' ); ?></h3>
							<ul class="benefits">
								<?php foreach ( $benefits as $b ) : ?>
									<?php if ( ! empty( $b['benefit'] ) ) : ?>
										<li><?php echo esc_html( $b['benefit'] ); ?></li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<a class="btn btn-primary" href="#">🛒 <?php esc_html_e( 'Add to Cart', 'greenio' ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/organic_product' ) ); ?>"><?php esc_html_e( 'Back to Shop', 'greenio' ); ?></a>
				</div>

			</div>

			<?php
			/* Related products */
			$related = get_posts( array(
				'post_type'      => 'organic_product',
				'posts_per_page' => 3,
				'post__not_in'   => array( $pid ),
				'orderby'        => 'rand',
				'fields'         => 'ids',
			) );
			if ( ! empty( $related ) ) : ?>
				<div class="section-title" style="margin-top:64px">
					<h2><?php esc_html_e( 'You May Also Like', 'greenio' ); ?></h2>
					<div class="rule"></div>
				</div>
				<div class="product-grid">
					<?php foreach ( $related as $rid ) : ?>
						<?php greenio_product_card( $rid ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
