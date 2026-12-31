<?php
/** Site footer. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="xm-footer">
	<div class="xm-wrap">
		<div class="xm-footer-grid">
			<div class="xm-footer-brand">
				<a class="xm-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Xpranzo' ); ?>">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/xpranzo-mark.svg' ); ?>" alt="" width="48" height="48">
					<span><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Xpranzo' ); ?></span>
				</a>
				<p><?php esc_html_e( 'Fresh groceries, delivered to your door.', 'xpranzo-market' ); ?></p>
			</div>
			<div class="xm-footer-column">
				<details open>
					<summary><h3><?php esc_html_e( 'Information', 'xpranzo-market' ); ?></h3></summary>
					<nav class="xm-footer-links" aria-label="<?php esc_attr_e( 'Information links', 'xpranzo-market' ); ?>">
						<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/delivery-information/' ) ); ?>"><?php esc_html_e( 'Delivery Information', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'xpranzo-market' ); ?></a>
					</nav>
				</details>
			</div>
			<div class="xm-footer-column">
				<details open>
					<summary><h3><?php esc_html_e( 'My Account', 'xpranzo-market' ); ?></h3></summary>
					<nav class="xm-footer-links" aria-label="<?php esc_attr_e( 'My account links', 'xpranzo-market' ); ?>">
						<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>"><?php esc_html_e( 'My Account', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : home_url( '/my-account/orders/' ) ); ?>"><?php esc_html_e( 'Order History', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'wishlist' ) : home_url( '/my-account/wishlist/' ) ); ?>"><?php esc_html_e( 'Wish List', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/newsletter/' ) ); ?>"><?php esc_html_e( 'Newsletter', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/returns/' ) ); ?>"><?php esc_html_e( 'Returns', 'xpranzo-market' ); ?></a>
					</nav>
				</details>
			</div>
			<div class="xm-footer-column">
				<details open>
					<summary><h3><?php esc_html_e( 'Extras', 'xpranzo-market' ); ?></h3></summary>
					<nav class="xm-footer-links" aria-label="<?php esc_attr_e( 'Extra links', 'xpranzo-market' ); ?>">
						<a href="<?php echo esc_url( home_url( '/brands/' ) ); ?>"><?php esc_html_e( 'Brands', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/affiliate/' ) ); ?>"><?php esc_html_e( 'Affiliate', 'xpranzo-market' ); ?></a>
						<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? add_query_arg( 'on_sale', '1', wc_get_page_permalink( 'shop' ) ) : home_url( '/deals/' ) ); ?>"><?php esc_html_e( 'Deals', 'xpranzo-market' ); ?></a>
					</nav>
				</details>
			</div>
			<div class="xm-footer-column xm-footer-contact">
				<h3><?php esc_html_e( 'Contact', 'xpranzo-market' ); ?></h3>
				<p><?php esc_html_e( 'Need help with your order or have a question?', 'xpranzo-market' ); ?></p>
				<a class="xm-footer-contact-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact our team', 'xpranzo-market' ); ?></a>
			</div>
		</div>
		<div class="xm-footer-bottom">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'xpranzo-market' ); ?></div>
	</div>
</footer>
<a class="xm-back-to-top" href="#top" aria-label="<?php esc_attr_e( 'Back to top', 'xpranzo-market' ); ?>" aria-hidden="true" tabindex="-1">
	<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 14 6-6 6 6"/></svg>
</a>
<?php wp_footer(); ?>
</body>
</html>
