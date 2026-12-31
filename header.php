<?php
/** Site header. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$xm_cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="xm-sr-only" href="#main-content"><?php esc_html_e( 'Skip to content', 'xpranzo-market' ); ?></a>
<header class="xm-site-header">
	<div class="xm-topbar">
		<div class="xm-wrap xm-topbar-inner">
			<span><?php esc_html_e( 'Your neighbourhood market, delivered to your door', 'xpranzo-market' ); ?></span>
			<div class="xm-top-links">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Customer Support', 'xpranzo-market' ); ?></a>
				<a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'wishlist' ) : home_url( '/my-account/wishlist/' ) ); ?>"><?php esc_html_e( 'Wishlist', 'xpranzo-market' ); ?></a>
			</div>
		</div>
	</div>
	<div class="xm-main-head">
		<div class="xm-wrap xm-head-grid">
			<a class="xm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<img class="xm-logo xm-logo-full" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/xpranzo-logo.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Xpranzo' ); ?>">
				<img class="xm-logo xm-logo-mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/xpranzo-mark.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'Xpranzo' ); ?>">
			</a>
			<form class="xm-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="xm-sr-only" for="xm-category"><?php esc_html_e( 'Search category', 'xpranzo-market' ); ?></label>
				<span class="xm-category-select">
					<select id="xm-category" name="product_cat">
						<option value=""><?php esc_html_e( 'All Categories', 'xpranzo-market' ); ?></option>
						<?php foreach ( xpranzo_market_product_categories( 40 ) as $xm_category ) : ?>
							<option value="<?php echo esc_attr( $xm_category->slug ); ?>" <?php selected( isset( $_GET['product_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['product_cat'] ) ) : '', $xm_category->slug ); ?>><?php echo esc_html( $xm_category->name ); ?></option>
						<?php endforeach; ?>
					</select>
					<svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m3 6 5 5 5-5"/></svg>
				</span>
				<label class="xm-sr-only" for="xm-search-input"><?php esc_html_e( 'Search products', 'xpranzo-market' ); ?></label>
				<input id="xm-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'xpranzo-market' ); ?>" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="xm-search-suggestions">
				<input type="hidden" name="post_type" value="product">
				<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'xpranzo-market' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m15.5 15.5 4.2 4.2"/></svg></button>
				<ul id="xm-search-suggestions" class="xm-search-suggestions" role="listbox" aria-label="<?php esc_attr_e( 'Product suggestions', 'xpranzo-market' ); ?>" hidden></ul>
			</form>
			<div class="xm-head-actions">
				<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
					<a class="xm-icon-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'View shopping cart', 'xpranzo-market' ); ?>">
						<span class="xm-cart-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M6.5 8h11l1.2 12h-13L6.5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="xm-cart-count"><?php echo esc_html( $xm_cart_count ); ?></span></span>
						<span class="xm-account-label"><?php esc_html_e( 'My Cart - ', 'xpranzo-market' ); ?><?php echo wp_kses_post( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_total() : ( function_exists( 'wc_price' ) ? wc_price( 0 ) : '$0.00' ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="xm-nav-bar">
		<div class="xm-wrap xm-nav-inner">
			<button class="xm-menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'xpranzo-market' ); ?>" aria-expanded="false" aria-controls="xm-primary-menu"><span class="xm-menu-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span></button>
			<nav id="xm-primary-menu" class="xm-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'xpranzo-market' ); ?>">
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'xpranzo_market_primary_menu_fallback' ) ); ?>
			</nav>
			<div class="xm-stores-wrap">
				<button class="xm-stores-button" type="button" aria-expanded="false" aria-controls="xm-stores-menu"><?php esc_html_e( 'Stores', 'xpranzo-market' ); ?><svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m3 6 5 5 5-5"/></svg></button>
				<ul id="xm-stores-menu" class="xm-stores-menu">
					<li><a href="#"><span class="xm-store-logo xm-store-logo--xtra"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/stores/' . rawurlencode( 'XTRA FOODS.png' ) ); ?>" alt=""></span><span>Xtra Foods</span></a></li>
					<li><a href="#"><span class="xm-store-logo xm-store-logo--jta"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/stores/' . rawurlencode( 'JTA Supermarket.png' ) ); ?>" alt=""></span><span>JTA Supermarkets</span></a></li>
					<li><a href="#"><span class="xm-store-logo xm-store-logo--tru-valu"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/stores/' . rawurlencode( 'Tru Valu.png' ) ); ?>" alt=""></span><span>Tru Valu</span></a></li>
					<li><a href="#"><span class="xm-store-logo xm-store-logo--ss-persad"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/stores/' . rawurlencode( 'S&S PERSAD Supermarket.png' ) ); ?>" alt=""></span><span>S&amp;S Persad</span></a></li>
					<li><a href="#"><span class="xm-store-logo xm-store-logo--massy"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/stores/' . rawurlencode( 'Massy Stores Supermarket.png' ) ); ?>" alt=""></span><span>Massy Stores</span></a></li>
					<li><a href="#"><span class="xm-store-logo xm-store-logo--food-basket"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/stores/' . rawurlencode( 'Food Basket Superstore.png' ) ); ?>" alt=""></span><span>Food Basket</span></a></li>
				</ul>
			</div>
			<?php if ( function_exists( 'wc_get_page_permalink' ) && function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'myaccount' ) > 0 ) : ?>
				<div class="xm-account-wrap">
					<?php $xm_account_user = wp_get_current_user(); $xm_account_label = is_user_logged_in() ? ( $xm_account_user->display_name ?: $xm_account_user->user_login ) : __( 'Account', 'xpranzo-market' ); ?>
					<button class="xm-account" type="button" aria-label="<?php echo esc_attr( sprintf( __( '%s menu', 'xpranzo-market' ), $xm_account_label ) ); ?>" aria-expanded="false" aria-controls="xm-account-menu"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.25"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg><span><?php echo esc_html( $xm_account_label ); ?></span><svg class="xm-account-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m3 6 5 5 5-5"/></svg></button>
					<ul id="xm-account-menu" class="xm-account-menu">
						<?php if ( is_user_logged_in() ) : ?>
							<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'xpranzo-market' ); ?></a></li>
							<li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'Orders', 'xpranzo-market' ); ?></a></li>
							<li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>"><?php esc_html_e( 'Downloads', 'xpranzo-market' ); ?></a></li>
							<li><a href="<?php echo esc_url( wc_logout_url() ); ?>"><?php esc_html_e( 'Log out', 'xpranzo-market' ); ?></a></li>
						<?php else : ?>
							<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
								<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Register', 'xpranzo-market' ); ?></a></li>
							<?php endif; ?>
							<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Login', 'xpranzo-market' ); ?></a></li>
						<?php endif; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>
