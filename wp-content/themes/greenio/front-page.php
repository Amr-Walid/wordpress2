<?php
/**
 * Front page template — the Greenio landing page.
 *
 * Pulls all content from Carbon Fields metaboxes attached to the front page.
 *
 * @package Greenio
 */

get_header();

$pid = get_the_ID();

/* ---------- 1. HERO SLIDER ---------- */
$slides = greenio_meta( $pid, 'hero_slides', array() );
if ( empty( $slides ) ) {
	$slides = array( array(
		'eyebrow'  => '100% Raw & Unfiltered',
		'title'    => 'Golden Honey, Straight From the Hive',
		'subtitle' => 'Single-origin raw honey and small-batch herbal teas, harvested with care from organic meadows.',
		'cta_text' => 'Shop Now',
		'cta_link' => home_url( '/organic_product' ),
		'image'    => GREENIO_URI . '/assets/images/hero-1.svg',
	) );
}
?>
<section class="hero">
	<?php foreach ( $slides as $i => $slide ) : ?>
		<div class="hero-slide<?php echo 0 === $i ? ' active' : ''; ?>" data-slide="<?php echo esc_attr( $i ); ?>">
			<div class="hero-slide-inner">
				<div class="hero-copy">
					<?php if ( ! empty( $slide['eyebrow'] ) ) : ?>
						<span class="eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></span>
					<?php endif; ?>
					<h1><?php echo esc_html( $slide['title'] ); ?></h1>
					<?php if ( ! empty( $slide['subtitle'] ) ) : ?>
						<p class="sub"><?php echo esc_html( $slide['subtitle'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $slide['cta_text'] ) ) : ?>
						<a class="btn btn-light" href="<?php echo esc_url( $slide['cta_link'] ?: '#' ); ?>"><?php echo esc_html( $slide['cta_text'] ); ?> &rarr;</a>
					<?php endif; ?>
				</div>
				<div class="hero-media">
					<?php if ( ! empty( $slide['image'] ) ) : ?>
						<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>">
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>

	<?php if ( count( $slides ) > 1 ) : ?>
		<button class="hero-arrow prev" aria-label="Previous slide">&#8249;</button>
		<button class="hero-arrow next" aria-label="Next slide">&#8250;</button>
		<div class="hero-dots">
			<?php foreach ( $slides as $i => $slide ) : ?>
				<button class="<?php echo 0 === $i ? 'active' : ''; ?>" data-dot="<?php echo esc_attr( $i ); ?>" aria-label="Slide <?php echo esc_attr( $i + 1 ); ?>"></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<?php /* ---------- 2. FEATURES BAND ---------- */
$features = greenio_meta( $pid, 'features', array() );
if ( empty( $features ) ) {
	$features = array(
		array( 'icon' => '🌾', 'title' => 'Top Rank Farms',      'subtitle' => 'Sourced from trusted apiaries' ),
		array( 'icon' => '✅', 'title' => 'Certified Organic',    'subtitle' => 'Lab-tested purity guarantee' ),
		array( 'icon' => '🚚', 'title' => 'Fast Delivery',        'subtitle' => 'Shipped within 24 hours' ),
		array( 'icon' => '💬', 'title' => '24/7 Support',         'subtitle' => 'We are always here to help' ),
	);
}
?>
<section class="features">
	<div class="container">
		<div class="features-grid">
			<?php foreach ( $features as $f ) : ?>
				<div class="feature-card">
					<div class="fi"><?php echo esc_html( $f['icon'] ?? '⭐' ); ?></div>
					<h4><?php echo esc_html( $f['title'] ?? '' ); ?></h4>
					<?php if ( ! empty( $f['subtitle'] ) ) : ?><p><?php echo esc_html( $f['subtitle'] ); ?></p><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php /* ---------- 3. FEATURED PRODUCTS ---------- */
$featured = greenio_meta( $pid, 'featured_products', array() );
$product_ids = array();
if ( ! empty( $featured ) && is_array( $featured ) ) {
	foreach ( $featured as $item ) {
		if ( isset( $item['id'] ) ) {
			$product_ids[] = (int) $item['id'];
		}
	}
}
if ( empty( $product_ids ) ) {
	// Fallback: latest products.
	$product_ids = get_posts( array(
		'post_type'      => 'organic_product',
		'posts_per_page' => 6,
		'fields'         => 'ids',
	) );
}
?>
<?php if ( ! empty( $product_ids ) ) : ?>
<section class="section" id="featured">
	<div class="container">
		<div class="section-title">
			<h2><?php echo esc_html( greenio_meta( $pid, 'products_heading', 'Featured Products' ) ); ?></h2>
			<div class="rule"></div>
			<?php if ( $ps = greenio_meta( $pid, 'products_subheading' ) ) : ?><p><?php echo esc_html( $ps ); ?></p><?php endif; ?>
		</div>
		<div class="product-grid">
			<?php foreach ( $product_ids as $product_id ) : ?>
				<?php greenio_product_card( $product_id ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php /* ---------- 4. VALUES ---------- */
$values = greenio_meta( $pid, 'values', array() );
if ( empty( $values ) ) {
	$values = array(
		array( 'icon' => '🍯', 'title' => 'Pure & Raw',    'text' => 'Never heated, never filtered — honey exactly as the bees made it.' ),
		array( 'icon' => '🌿', 'title' => 'Botanical Teas', 'text' => 'Hand-blended herbal infusions from organic gardens.' ),
		array( 'icon' => '🐝', 'title' => 'Bee Friendly',   'text' => 'We protect pollinators and support sustainable apiaries.' ),
		array( 'icon' => '🌍', 'title' => 'Planet First',   'text' => 'Recyclable glass jars and carbon-neutral shipping.' ),
	);
}
?>
<section class="section values" id="values">
	<div class="container">
		<div class="section-title">
			<h2><?php echo esc_html( greenio_meta( $pid, 'values_heading', 'The Greenio Promise' ) ); ?></h2>
			<div class="rule"></div>
		</div>
		<div class="values-grid">
			<?php foreach ( $values as $v ) : ?>
				<div class="value-card">
					<div class="vi"><?php echo esc_html( $v['icon'] ?? '🍯' ); ?></div>
					<h4><?php echo esc_html( $v['title'] ?? '' ); ?></h4>
					<p><?php echo esc_html( $v['text'] ?? '' ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php /* ---------- 5. TESTIMONIALS ---------- */
$testimonials = greenio_meta( $pid, 'testimonials', array() );
if ( empty( $testimonials ) ) {
	$testimonials = array(
		array( 'quote' => 'The wildflower honey is unlike anything from the supermarket. You can taste the meadow!', 'name' => 'Ishita K.', 'role' => 'Nutrition Specialist', 'rating' => 5 ),
		array( 'quote' => 'Their chamomile tea has become my nightly ritual. Calming, pure and beautifully packaged.', 'name' => 'Smriti A.', 'role' => 'Wellness Coach', 'rating' => 5 ),
	);
}
?>
<section class="section testimonials">
	<div class="container">
		<div class="section-title">
			<h2><?php echo esc_html( greenio_meta( $pid, 'testi_heading', 'Loved by Honey Lovers' ) ); ?></h2>
			<div class="rule"></div>
		</div>
		<div class="testi-track" id="testiTrack">
			<?php foreach ( $testimonials as $i => $t ) : ?>
				<div class="testi-card<?php echo $i > 1 ? ' testi-hidden' : ''; ?>" data-testi="<?php echo esc_attr( $i ); ?>"<?php echo $i > 1 ? ' style="display:none"' : ''; ?>>
					<?php echo greenio_stars( $t['rating'] ?? 5 ); // phpcs:ignore ?>
					<p class="quote">&ldquo;<?php echo esc_html( $t['quote'] ?? '' ); ?>&rdquo;</p>
					<div class="testi-author">
						<span class="avatar"><?php echo esc_html( mb_strtoupper( mb_substr( $t['name'] ?? 'G', 0, 1 ) ) ); ?></span>
						<div>
							<div class="name"><?php echo esc_html( $t['name'] ?? '' ); ?></div>
							<div class="role"><?php echo esc_html( $t['role'] ?? '' ); ?></div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( count( $testimonials ) > 2 ) : ?>
			<div class="testi-dots" id="testiDots">
				<?php for ( $i = 0; $i < ceil( count( $testimonials ) / 2 ); $i++ ) : ?>
					<button class="<?php echo 0 === $i ? 'active' : ''; ?>" data-tdot="<?php echo esc_attr( $i ); ?>"></button>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php /* ---------- 6. TRUST LOGOS ---------- */
$trust = greenio_meta( $pid, 'trust_logos', array() );
if ( empty( $trust ) ) {
	$trust = array(
		array( 'icon' => '🏅', 'label' => 'USDA Organic' ),
		array( 'icon' => '🔬', 'label' => 'Lab Tested' ),
		array( 'icon' => '🌱', 'label' => 'Non-GMO' ),
		array( 'icon' => '♻️', 'label' => 'Eco Packaging' ),
		array( 'icon' => '🐝', 'label' => 'Bee Certified' ),
	);
}
?>
<section class="trust">
	<div class="container">
		<?php if ( $th = greenio_meta( $pid, 'trust_heading' ) ) : ?>
			<div class="section-title" style="margin-bottom:28px"><h2 style="font-size:1.4rem"><?php echo esc_html( $th ); ?></h2><div class="rule"></div></div>
		<?php endif; ?>
		<div class="trust-row">
			<?php foreach ( $trust as $tl ) : ?>
				<div class="trust-item">
					<div class="badge-icon"><?php echo esc_html( $tl['icon'] ?? '🏅' ); ?></div>
					<div class="label"><?php echo esc_html( $tl['label'] ?? '' ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php /* ---------- 7. CTA STRIP ---------- */ ?>
<section class="section cta-strip">
	<div class="container">
		<h2><?php echo esc_html( greenio_meta( $pid, 'cta_heading', 'Taste the difference of true raw honey' ) ); ?></h2>
		<p><?php echo esc_html( greenio_meta( $pid, 'cta_text', 'Join thousands of families who switched to Greenio.' ) ); ?></p>
		<a class="btn btn-light" href="<?php echo esc_url( greenio_meta( $pid, 'cta_btn_link', home_url( '/organic_product' ) ) ); ?>">
			<?php echo esc_html( greenio_meta( $pid, 'cta_btn_text', 'Shop All Products' ) ); ?> &rarr;
		</a>
	</div>
</section>

<?php get_footer(); ?>
