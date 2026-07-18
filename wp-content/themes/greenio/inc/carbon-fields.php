<?php
/**
 * Carbon Fields container definitions.
 *
 * Registered on the `carbon_fields_register_fields` hook (see functions.php).
 *
 * @package Greenio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Carbon_Fields\Container;
use Carbon_Fields\Field;

/* =========================================================================
 * A. THEME OPTIONS PAGE  (global settings)
 * ========================================================================= */
Container::make( 'theme_options', __( 'Theme Options', 'greenio' ) )
	->set_page_menu_title( __( 'Greenio Options', 'greenio' ) )
	->set_icon( 'dashicons-carrot' )

	// --- Branding tab ---
	->add_tab( __( 'Branding', 'greenio' ), array(
		Field::make( 'text', 'logo_text_1', __( 'Logo Text (line 1)', 'greenio' ) )
			->set_default_value( 'Greenio' ),
		Field::make( 'text', 'logo_text_2', __( 'Logo Text (line 2 / accent)', 'greenio' ) )
			->set_default_value( 'Honey & Teas' ),
		Field::make( 'image', 'logo_image', __( 'Logo Image (optional, overrides text)', 'greenio' ) )
			->set_value_type( 'url' ),
		Field::make( 'text', 'currency_symbol', __( 'Currency Symbol', 'greenio' ) )
			->set_default_value( '$' )
			->set_width( 30 ),
	) )

	// --- Header tab ---
	->add_tab( __( 'Header', 'greenio' ), array(
		Field::make( 'text', 'announcement_text', __( 'Announcement Bar Text', 'greenio' ) )
			->set_default_value( 'Welcome to Greenio — pure raw honey & botanical herbal teas, harvested with love.' ),
		Field::make( 'text', 'categories_label', __( 'Categories Button Label', 'greenio' ) )
			->set_default_value( 'Shop Categories' ),
		Field::make( 'text', 'header_cta_text', __( 'Header CTA Text', 'greenio' ) )
			->set_default_value( 'Login / Register' ),
		Field::make( 'text', 'header_cta_link', __( 'Header CTA Link', 'greenio' ) )
			->set_default_value( '#' ),
	) )

	// --- Contact tab ---
	->add_tab( __( 'Contact', 'greenio' ), array(
		Field::make( 'text', 'contact_phone', __( 'Phone', 'greenio' ) )
			->set_default_value( '+1 (800) 555-HONEY' ),
		Field::make( 'text', 'contact_email', __( 'Email', 'greenio' ) )
			->set_default_value( 'hello@greenio.test' ),
		Field::make( 'textarea', 'contact_address', __( 'Address', 'greenio' ) )
			->set_default_value( '42 Meadow Lane, Apiary Valley, VT 05401' ),
	) )

	// --- Footer tab ---
	->add_tab( __( 'Footer', 'greenio' ), array(
		Field::make( 'textarea', 'footer_about', __( 'Footer About Text', 'greenio' ) )
			->set_default_value( 'Greenio brings you the purest raw honey and hand-blended herbal teas, sourced directly from family apiaries and organic farms. Nature, bottled with care.' ),
		Field::make( 'complex', 'footer_columns', __( 'Footer Link Columns', 'greenio' ) )
			->set_layout( 'tabbed-horizontal' )
			->add_fields( array(
				Field::make( 'text', 'title', __( 'Column Title', 'greenio' ) ),
				Field::make( 'complex', 'links', __( 'Links', 'greenio' ) )
					->add_fields( array(
						Field::make( 'text', 'label', __( 'Label', 'greenio' ) ),
						Field::make( 'text', 'url', __( 'URL', 'greenio' ) ),
					) ),
			) ),
		Field::make( 'text', 'footer_copyright', __( 'Copyright Text', 'greenio' ) )
			->set_default_value( '© ' . date( 'Y' ) . ' Greenio Honey & Teas. All rights reserved.' ),
	) );

/* =========================================================================
 * B. FRONT PAGE METABOXES  (shown on the static front page)
 * ========================================================================= */
Container::make( 'post_meta', __( 'Greenio Front Page Builder', 'greenio' ) )
	->where( 'post_template', '=', 'front-page.php' )
	->or_where( 'post_id', '=', (int) get_option( 'page_on_front' ) )

	// --- Hero slider ---
	->add_tab( __( 'Hero Slider', 'greenio' ), array(
		Field::make( 'complex', 'hero_slides', __( 'Slides', 'greenio' ) )
			->set_layout( 'tabbed-vertical' )
			->add_fields( array(
				Field::make( 'text', 'eyebrow', __( 'Eyebrow / Tag', 'greenio' ) ),
				Field::make( 'text', 'title', __( 'Title', 'greenio' ) )->set_required( true ),
				Field::make( 'textarea', 'subtitle', __( 'Subtitle', 'greenio' ) ),
				Field::make( 'text', 'cta_text', __( 'Button Text', 'greenio' ) )->set_default_value( 'Shop Now' ),
				Field::make( 'text', 'cta_link', __( 'Button Link', 'greenio' ) )->set_default_value( '#' ),
				Field::make( 'image', 'image', __( 'Slide Image', 'greenio' ) )->set_value_type( 'url' ),
			) )
			->set_header_template( '<%- title %>' ),
	) )

	// --- Features band ---
	->add_tab( __( 'Features Band', 'greenio' ), array(
		Field::make( 'complex', 'features', __( 'Feature Columns (recommended: 4)', 'greenio' ) )
			->set_layout( 'grid' )
			->add_fields( array(
				Field::make( 'text', 'icon', __( 'Emoji / Icon', 'greenio' ) )->set_default_value( '⭐' )->set_width( 25 ),
				Field::make( 'text', 'title', __( 'Title', 'greenio' ) )->set_width( 35 ),
				Field::make( 'text', 'subtitle', __( 'Subtitle', 'greenio' ) )->set_width( 40 ),
			) )
			->set_header_template( '<%- title %>' ),
	) )

	// --- Featured products (association) ---
	->add_tab( __( 'Featured Products', 'greenio' ), array(
		Field::make( 'text', 'products_heading', __( 'Section Heading', 'greenio' ) )
			->set_default_value( 'Our Best-Loved Jars & Blends' ),
		Field::make( 'text', 'products_subheading', __( 'Section Subheading', 'greenio' ) )
			->set_default_value( 'Hand-picked favourites from our honey cellar and tea garden.' ),
		Field::make( 'association', 'featured_products', __( 'Select Products to Feature', 'greenio' ) )
			->set_types( array(
				array(
					'type'      => 'post',
					'post_type' => 'organic_product',
				),
			) )
			->set_max( 9 ),
	) )

	// --- Values / why-us ---
	->add_tab( __( 'Values', 'greenio' ), array(
		Field::make( 'text', 'values_heading', __( 'Section Heading', 'greenio' ) )
			->set_default_value( 'The Greenio Promise' ),
		Field::make( 'complex', 'values', __( 'Value Cards', 'greenio' ) )
			->set_layout( 'grid' )
			->add_fields( array(
				Field::make( 'text', 'icon', __( 'Emoji / Icon', 'greenio' ) )->set_default_value( '🍯' )->set_width( 25 ),
				Field::make( 'text', 'title', __( 'Title', 'greenio' ) )->set_width( 35 ),
				Field::make( 'textarea', 'text', __( 'Description', 'greenio' ) )->set_width( 40 ),
			) )
			->set_header_template( '<%- title %>' ),
	) )

	// --- Testimonials ---
	->add_tab( __( 'Testimonials', 'greenio' ), array(
		Field::make( 'text', 'testi_heading', __( 'Section Heading', 'greenio' ) )
			->set_default_value( 'Loved by Honey Lovers' ),
		Field::make( 'complex', 'testimonials', __( 'Testimonials', 'greenio' ) )
			->set_layout( 'tabbed-vertical' )
			->add_fields( array(
				Field::make( 'textarea', 'quote', __( 'Quote', 'greenio' ) )->set_required( true ),
				Field::make( 'text', 'name', __( 'Name', 'greenio' ) ),
				Field::make( 'text', 'role', __( 'Role / Title', 'greenio' ) ),
				Field::make( 'select', 'rating', __( 'Rating', 'greenio' ) )
					->set_options( array( '5' => '5 Stars', '4' => '4 Stars', '3' => '3 Stars' ) )
					->set_default_value( '5' ),
			) )
			->set_header_template( '<%- name %>' ),
	) )

	// --- Trust logos ---
	->add_tab( __( 'Trust Badges', 'greenio' ), array(
		Field::make( 'text', 'trust_heading', __( 'Section Heading (optional)', 'greenio' ) )
			->set_default_value( 'Certified & Trusted' ),
		Field::make( 'complex', 'trust_logos', __( 'Quality Badges', 'greenio' ) )
			->set_layout( 'grid' )
			->add_fields( array(
				Field::make( 'text', 'icon', __( 'Emoji / Icon', 'greenio' ) )->set_default_value( '🏅' )->set_width( 40 ),
				Field::make( 'text', 'label', __( 'Label', 'greenio' ) )->set_width( 60 ),
			) )
			->set_header_template( '<%- label %>' ),
	) )

	// --- CTA strip ---
	->add_tab( __( 'CTA Strip', 'greenio' ), array(
		Field::make( 'text', 'cta_heading', __( 'Heading', 'greenio' ) )
			->set_default_value( 'Taste the difference of true raw honey' ),
		Field::make( 'textarea', 'cta_text', __( 'Text', 'greenio' ) )
			->set_default_value( 'Join thousands of families who switched to Greenio for unfiltered, single-origin honey and small-batch herbal teas.' ),
		Field::make( 'text', 'cta_btn_text', __( 'Button Text', 'greenio' ) )->set_default_value( 'Shop All Products' ),
		Field::make( 'text', 'cta_btn_link', __( 'Button Link', 'greenio' ) )->set_default_value( '/organic_product' ),
	) );

/* =========================================================================
 * C. PRODUCT META  (per-product details)
 * ========================================================================= */
Container::make( 'post_meta', __( 'Product Details', 'greenio' ) )
	->where( 'post_type', '=', 'organic_product' )
	->add_fields( array(
		Field::make( 'text', 'category_label', __( 'Category Label', 'greenio' ) )
			->set_help_text( 'e.g. Raw Honey or Herbal Tea' )
			->set_width( 50 ),
		Field::make( 'text', 'price', __( 'Price', 'greenio' ) )->set_attribute( 'type', 'number' )->set_width( 25 ),
		Field::make( 'text', 'old_price', __( 'Old Price (optional)', 'greenio' ) )->set_attribute( 'type', 'number' )->set_width( 25 ),
		Field::make( 'select', 'rating', __( 'Rating', 'greenio' ) )
			->set_options( array( '5' => '5 Stars', '4' => '4 Stars', '3' => '3 Stars', '2' => '2 Stars', '1' => '1 Star' ) )
			->set_default_value( '5' )
			->set_width( 25 ),
		Field::make( 'text', 'weight', __( 'Weight / Size', 'greenio' ) )
			->set_help_text( 'e.g. 500g jar or 40 tea bags' )
			->set_width( 25 ),
		Field::make( 'text', 'origin', __( 'Origin', 'greenio' ) )
			->set_help_text( 'e.g. Highland Wildflower Meadows' )
			->set_width( 50 ),
		Field::make( 'textarea', 'ingredients', __( 'Ingredients', 'greenio' ) ),
		Field::make( 'complex', 'benefits', __( 'Health Benefits', 'greenio' ) )
			->add_fields( array(
				Field::make( 'text', 'benefit', __( 'Benefit', 'greenio' ) ),
			) )
			->set_header_template( '<%- benefit %>' ),
	) );
