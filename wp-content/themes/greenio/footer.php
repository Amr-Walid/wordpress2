<?php
/**
 * Footer template.
 *
 * @package Greenio
 */
?>
</main><!-- #content -->

<footer class="site-footer" id="contact">
	<div class="container">
		<div class="footer-grid">

			<div class="footer-col footer-brand">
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
				<p><?php echo esc_html( greenio_opt( 'footer_about' ) ); ?></p>

				<ul class="footer-contact">
					<?php if ( $phone = greenio_opt( 'contact_phone' ) ) : ?>
						<li>📞 <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $email = greenio_opt( 'contact_email' ) ) : ?>
						<li>✉️ <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<?php endif; ?>
					<?php if ( $address = greenio_opt( 'contact_address' ) ) : ?>
						<li>📍 <?php echo esc_html( $address ); ?></li>
					<?php endif; ?>
				</ul>
			</div>

			<?php
			$columns = greenio_opt( 'footer_columns', array() );
			if ( ! empty( $columns ) && is_array( $columns ) ) :
				foreach ( $columns as $col ) : ?>
					<div class="footer-col">
						<h5><?php echo esc_html( $col['title'] ?? '' ); ?></h5>
						<ul>
							<?php
							if ( ! empty( $col['links'] ) && is_array( $col['links'] ) ) {
								foreach ( $col['links'] as $link ) {
									printf(
										'<li><a href="%s">%s</a></li>',
										esc_url( $link['url'] ?? '#' ),
										esc_html( $link['label'] ?? '' )
									);
								}
							}
							?>
						</ul>
					</div>
				<?php endforeach;
			else : ?>
				<div class="footer-col">
					<h5><?php esc_html_e( 'Helpful Links', 'greenio' ); ?></h5>
					<ul>
						<li><a href="#">Shipping Policy</a></li>
						<li><a href="#">Terms &amp; Conditions</a></li>
						<li><a href="#">Refunds Policy</a></li>
					</ul>
				</div>
				<div class="footer-col">
					<h5><?php esc_html_e( 'Quick Links', 'greenio' ); ?></h5>
					<ul>
						<li><a href="#">My Account</a></li>
						<li><a href="#contact">Contact Us</a></li>
						<li><a href="#">About Us</a></li>
					</ul>
				</div>
				<div class="footer-col">
					<h5><?php esc_html_e( 'Shop', 'greenio' ); ?></h5>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/organic_product' ) ); ?>">All Products</a></li>
						<li><a href="<?php echo esc_url( home_url( '/organic_product' ) ); ?>">Raw Honey</a></li>
						<li><a href="<?php echo esc_url( home_url( '/organic_product' ) ); ?>">Herbal Teas</a></li>
					</ul>
				</div>
			<?php endif; ?>

		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<?php echo esc_html( greenio_opt( 'footer_copyright', '© ' . date( 'Y' ) . ' Greenio Honey & Teas.' ) ); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
