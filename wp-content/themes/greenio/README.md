# Greenio Honey & Teas — WordPress Theme

A premium **organic e-commerce showcase** theme for raw honey varieties and herbal teas.
Built from scratch with **Carbon Fields** (bundled via Composer) for block-free, flexible content management.

## Brand
- **Honey Amber** `#D97706`
- **Cream** `#FCFBF7`
- **Forest Green** `#15803D`

## Tech
- Field control: **Carbon Fields v3.6** (`htmlburger/carbon-fields`) bundled in `/vendor` — **no ACF**.
- Autoloaded from `vendor/autoload.php` on `after_setup_theme` and booted there.
- All containers registered on the `carbon_fields_register_fields` hook (`inc/carbon-fields.php`).

## Structure
```
greenio/
├── style.css                       Theme header + full responsive styling
├── functions.php                   Setup, enqueues, CPT, Carbon Fields boot & registration
├── header.php                      Dynamic header (reads Theme Options)
├── footer.php                      Dynamic footer (reads Theme Options)
├── front-page.php                  Landing page (hero, features, products, values, testimonials, trust, CTA)
├── single-organic_product.php      Product detail (image, price, description, ingredients, benefits, origin, weight)
├── archive-organic_product.php     Product listing / shop
├── page.php / single.php / index.php
├── inc/carbon-fields.php           Theme Options + Front Page builder + Product meta
├── assets/                         css / js / images
├── composer.json                   Requires htmlburger/carbon-fields ^3.6
└── vendor/                         Carbon Fields library (installed via `composer install`)
```

## Custom Post Type
- `organic_product` (slug `organic_product`), with a `product_type` taxonomy.

## Carbon Fields
**Theme Options** (Branding, Header, Contact, Footer) · **Front Page Builder**
(Hero slider, Features band, Featured Products association, Values, Testimonials,
Trust badges, CTA strip) · **Product Details** (price, old price, rating, weight,
origin, ingredients, benefits repeater).

## Install
```bash
cd wp-content/themes/greenio
composer install      # downloads Carbon Fields into /vendor
```
Then activate the **Greenio Honey & Teas** theme in WordPress and set a static front page
using the "Home" page with the `front-page.php` template.
