<?php
/**
 * Greenio Honey & Teas - functions.php
 *
 * Theme setup, asset enqueues, custom post types, and Carbon Fields bootstrap.
 *
 * @package Greenio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'GREENIO_VERSION', '1.0.0' );
define( 'GREENIO_DIR', get_template_directory() );
define( 'GREENIO_URI', get_template_directory_uri() );

/* =========================================================================
 * 1. Boot Carbon Fields (bundled via Composer in /vendor)
 * ========================================================================= */
add_action( 'after_setup_theme', 'greenio_boot_carbon_fields' );
function greenio_boot_carbon_fields() {
	// Autoload the bundled Carbon Fields library.
	if ( file_exists( GREENIO_DIR . '/vendor/autoload.php' ) ) {
		require_once GREENIO_DIR . '/vendor/autoload.php';
	}
	// Boot Carbon Fields if available.
	if ( class_exists( '\Carbon_Fields\Carbon_Fields' ) ) {
		\Carbon_Fields\Carbon_Fields::boot();
	}
}

/* =========================================================================
 * 2. Register all Carbon Fields containers
 * ========================================================================= */
add_action( 'carbon_fields_register_fields', 'greenio_register_fields' );
function greenio_register_fields() {
	require_once GREENIO_DIR . '/inc/carbon-fields.php';
}

/* Small helper: safely fetch a Carbon Field value with a fallback. */
function greenio_opt( $key, $default = '' ) {
	if ( function_exists( 'carbon_get_theme_option' ) ) {
		$val = carbon_get_theme_option( $key );
		if ( $val !== '' && $val !== null && $val !== false && $val !== array() ) {
			return $val;
		}
	}
	return $default;
}
function greenio_meta( $post_id, $key, $default = '' ) {
	if ( function_exists( 'carbon_get_post_meta' ) ) {
		$val = carbon_get_post_meta( $post_id, $key );
		if ( $val !== '' && $val !== null && $val !== false && $val !== array() ) {
			return $val;
		}
	}
	return $default;
}

/* =========================================================================
 * 3. Theme setup
 * ========================================================================= */
add_action( 'after_setup_theme', 'greenio_theme_setup' );
function greenio_theme_setup() {
	load_theme_textdomain( 'greenio', GREENIO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'greenio_product', 600, 600, true );
	add_image_size( 'greenio_hero', 900, 700, true );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'greenio' ),
		'footer'  => __( 'Footer Menu', 'greenio' ),
	) );
}

/* =========================================================================
 * 4. Enqueue styles & scripts
 * ========================================================================= */
add_action( 'wp_enqueue_scripts', 'greenio_enqueue_assets' );
function greenio_enqueue_assets() {
	// Main stylesheet (theme root style.css).
	wp_enqueue_style( 'greenio-style', get_stylesheet_uri(), array(), GREENIO_VERSION );

	// Google fonts.
	wp_enqueue_style( 'greenio-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&display=swap', array(), null );

	// Front-end interactivity (slider, menu, testimonials).
	wp_enqueue_script( 'greenio-main', GREENIO_URI . '/assets/js/main.js', array(), GREENIO_VERSION, true );
}

/* =========================================================================
 * 5. Register the Product custom post type
 * ========================================================================= */
add_action( 'init', 'greenio_register_cpt' );
function greenio_register_cpt() {
	$labels = array(
		'name'               => __( 'Products', 'greenio' ),
		'singular_name'      => __( 'Product', 'greenio' ),
		'add_new'            => __( 'Add New', 'greenio' ),
		'add_new_item'       => __( 'Add New Product', 'greenio' ),
		'edit_item'          => __( 'Edit Product', 'greenio' ),
		'new_item'           => __( 'New Product', 'greenio' ),
		'view_item'          => __( 'View Product', 'greenio' ),
		'search_items'       => __( 'Search Products', 'greenio' ),
		'not_found'          => __( 'No products found', 'greenio' ),
		'all_items'          => __( 'All Products', 'greenio' ),
		'menu_name'          => __( 'Products', 'greenio' ),
	);

	register_post_type( 'organic_product', array(
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => true,
		'menu_position' => 5,
		'menu_icon'     => 'dashicons-carrot',
		'rewrite'       => array( 'slug' => 'organic_product' ),
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'  => true,
	) );

	// Optional taxonomy for product categories (Honey / Herbal Tea).
	register_taxonomy( 'product_type', 'organic_product', array(
		'labels'       => array(
			'name'          => __( 'Product Types', 'greenio' ),
			'singular_name' => __( 'Product Type', 'greenio' ),
		),
		'public'       => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'product-type' ),
	) );
}

/* =========================================================================
 * 6. Helpers used by templates
 * ========================================================================= */

/** Output a row of star icons for a given rating (0-5). */
function greenio_stars( $rating ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	$out = '<div class="stars" aria-label="' . esc_attr( $rating ) . ' out of 5 stars">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= $i <= $rating ? '&#9733;' : '<span class="empty">&#9733;</span>';
	}
	$out .= '</div>';
	return $out;
}

/** Format a price value with currency symbol from theme options. */
function greenio_price( $amount ) {
	$symbol = greenio_opt( 'currency_symbol', '$' );
	$amount = (float) $amount;
	return esc_html( $symbol ) . number_format( $amount, 2 );
}

/** Render a single product card (used on front page & archives). */
function greenio_product_card( $post_id ) {
	$price     = greenio_meta( $post_id, 'price' );
	$old_price = greenio_meta( $post_id, 'old_price' );
	$rating    = greenio_meta( $post_id, 'rating', 5 );
	$cat       = greenio_meta( $post_id, 'category_label' );
	$discount  = 0;
	if ( $old_price && $price && (float) $old_price > (float) $price ) {
		$discount = round( ( ( (float) $old_price - (float) $price ) / (float) $old_price ) * 100 );
	}
	$thumb = has_post_thumbnail( $post_id )
		? get_the_post_thumbnail_url( $post_id, 'greenio_product' )
		: GREENIO_URI . '/assets/images/placeholder.svg';
	?>
	<article class="product-card">
		<?php if ( $discount > 0 ) : ?>
			<span class="badge">-<?php echo esc_html( $discount ); ?>%</span>
		<?php endif; ?>
		<a class="thumb" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy">
		</a>
		<div class="pcard-body">
			<?php if ( $cat ) : ?><div class="pcard-cat"><?php echo esc_html( $cat ); ?></div><?php endif; ?>
			<h3 class="pcard-title"><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
			<?php echo greenio_stars( $rating ); // phpcs:ignore ?>
			<div class="price">
				<?php if ( $discount > 0 ) : ?><span class="old"><?php echo greenio_price( $old_price ); // phpcs:ignore ?></span><?php endif; ?>
				<?php echo greenio_price( $price ); // phpcs:ignore ?>
			</div>
		</div>
	</article>
	<?php
}

/* Flush rewrite rules on theme activation so CPT permalinks work. */
add_action( 'after_switch_theme', function () {
	greenio_register_cpt();
	flush_rewrite_rules();
} );
