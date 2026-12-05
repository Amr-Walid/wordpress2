<?php
/**
 * Header template.
 *
 * @package Greenio
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php $announcement = greenio_opt( 'announcement_text' ); ?>
<?php if ( $announcement ) : ?>
	<div class="topbar"><?php echo esc_html( $announcement ); ?></div>
<?php endif; ?>

<header class="site-header">
	<div class="container header-inner">

		<?php
		$logo_img = greenio_opt( 'logo_image' );
		$logo_t1  = greenio_opt( 'logo_text_1', 'Greenio' );
		$logo_t2  = greenio_opt( 'logo_text_2', 'Honey & Teas' );
		?>
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $logo_img ) : ?>
				<img class="logo-img" src="<?php echo esc_url( $logo_img ); ?>" alt="<?php bloginfo( 'name' ); ?>">
			<?php else : ?>
				<span class="logo-mark">🍯</span>
				<span class="logo-text">
					<span class="t1"><?php echo esc_html( $logo_t1 ); ?></span>
					<span class="t2"><?php echo esc_html( $logo_t2 ); ?></span>
				</span>
			<?php endif; ?>
		</a>

		<a class="cat-btn" href="<?php echo esc_url( home_url( '/organic_product' ) ); ?>">
			&#9776; <?php echo esc_html( greenio_opt( 'categories_label', 'Shop Categories' ) ); ?>
		</a>

		<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" name="s" placeholder="<?php esc_attr_e( 'Search for honey & teas…', 'greenio' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'greenio' ); ?>">&#128269;</button>
		</form>

		<div class="header-actions">
			<a class="action-link" href="<?php echo esc_url( greenio_opt( 'header_cta_link', '#' ) ); ?>">
				<span class="dashicons dashicons-admin-users">👤</span>
				<span class="txt"><?php echo esc_html( greenio_opt( 'header_cta_text', 'Login / Register' ) ); ?></span>
			</a>
			<span class="icon-badge">♡<span class="count">0</span></span>
			<span class="icon-badge">🛒<span class="count">0</span></span>
			<span class="cart-total"><?php echo greenio_price( 0 ); // phpcs:ignore ?></span>
		</div>
	</div>

	<nav class="main-nav">
		<div class="container">
			<button class="menu-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'greenio' ); ?>" aria-expanded="false">&#9776;</button>
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-menu',
					'fallback_cb'    => false,
				) );
			} else {
				// Fallback menu when none assigned.
				echo '<ul class="primary-menu">';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'greenio' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/organic_product' ) ) . '">' . esc_html__( 'Shop', 'greenio' ) . '</a></li>';
				echo '<li><a href="#featured">' . esc_html__( 'Featured', 'greenio' ) . '</a></li>';
				echo '<li><a href="#values">' . esc_html__( 'Our Promise', 'greenio' ) . '</a></li>';
				echo '<li><a href="#contact">' . esc_html__( 'Contact', 'greenio' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>
	</nav>
</header>

<main id="content" class="site-main">
