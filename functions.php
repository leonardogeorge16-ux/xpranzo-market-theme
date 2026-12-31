<?php
/**
 * Theme setup and storefront helpers.
 *
 * @package Xpranzo_Market
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function xpranzo_market_setup() {
	load_theme_textdomain( 'xpranzo-market', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Primary navigation', 'xpranzo-market' ),
		'footer'  => __( 'Footer navigation', 'xpranzo-market' ),
	) );
}
add_action( 'after_setup_theme', 'xpranzo_market_setup' );

function xpranzo_market_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'xpranzo-market-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'xpranzo-market-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_script( 'xpranzo-market-script', get_template_directory_uri() . '/assets/js/storefront.js', array(), $version, true );
	wp_localize_script( 'xpranzo-market-script', 'xpranzoMarketSearch', array(
		'endpoint' => esc_url_raw( rest_url( 'xpranzo-market/v1/products' ) ),
	) );
	wp_localize_script( 'xpranzo-market-script', 'xpranzoMarketAccount', array(
		'isLoggedIn'    => is_user_logged_in(),
		'accountUrl'    => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ),
		'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
		'wishlistNonce' => wp_create_nonce( 'xm_wishlist' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'xpranzo_market_assets' );

/** Register the WooCommerce My Account wishlist endpoint. */
function xpranzo_market_register_wishlist_endpoint() {
	add_rewrite_endpoint( 'wishlist', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'xpranzo_market_register_wishlist_endpoint' );

/** Add wishlist actions to WooCommerce's authenticated account navigation. */
function xpranzo_market_account_menu_items( $items ) {
	$logout = isset( $items['customer-logout'] ) ? $items['customer-logout'] : null;
	unset( $items['customer-logout'] );
	$items['wishlist'] = __( 'Wishlist', 'xpranzo-market' );
	if ( null !== $logout ) {
		$items['customer-logout'] = $logout;
	}
	return $items;
}
add_filter( 'woocommerce_account_menu_items', 'xpranzo_market_account_menu_items' );

/** Render the current user's saved products within My Account. */
function xpranzo_market_render_wishlist_endpoint() {
	if ( ! is_user_logged_in() ) {
		echo '<p>' . esc_html__( 'Sign in or create an account to view your saved favourites.', 'xpranzo-market' ) . ' <a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'Sign in', 'xpranzo-market' ) . '</a></p>';
		return;
	}

	$product_ids = array_filter( array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_xm_wishlist', true ) ) );
	echo '<section class="xm-wishlist-page"><h2>' . esc_html__( 'My Wishlist', 'xpranzo-market' ) . '</h2>';
	if ( empty( $product_ids ) ) {
		echo '<p class="xm-empty-note">' . esc_html__( 'You have not saved any favourites yet. Use the heart on a product to add it here.', 'xpranzo-market' ) . '</p></section>';
		return;
	}

	echo '<div class="xm-products">';
	foreach ( $product_ids as $product_id ) {
		$product = wc_get_product( $product_id );
		if ( $product && 'publish' === get_post_status( $product_id ) ) {
			xpranzo_market_product_card( $product );
		}
	}
	echo '</div></section>';
}
add_action( 'woocommerce_account_wishlist_endpoint', 'xpranzo_market_render_wishlist_endpoint' );

/** Toggle a published product in the signed-in user's wishlist. */
function xpranzo_market_ajax_toggle_wishlist() {
	if ( ! check_ajax_referer( 'xm_wishlist', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Your session expired. Refresh the page and try again.', 'xpranzo-market' ) ), 403 );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( wp_unslash( $_POST['product_id'] ) ) : 0;
	$product    = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : false;
	if ( ! $product || 'publish' !== get_post_status( $product_id ) ) {
		wp_send_json_error( array( 'message' => __( 'That product is not available.', 'xpranzo-market' ) ), 404 );
	}

	$user_id     = get_current_user_id();
	$product_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) get_user_meta( $user_id, '_xm_wishlist', true ) ) ) ) );
	$is_saved    = in_array( $product_id, $product_ids, true );
	if ( $is_saved ) {
		$product_ids = array_values( array_diff( $product_ids, array( $product_id ) ) );
	} else {
		$product_ids[] = $product_id;
	}
	update_user_meta( $user_id, '_xm_wishlist', $product_ids );

	wp_send_json_success( array(
		'saved' => ! $is_saved,
		'count' => count( $product_ids ),
	) );
}
add_action( 'wp_ajax_xm_toggle_wishlist', 'xpranzo_market_ajax_toggle_wishlist' );

/** Provide a saved-favourite control for WooCommerce product archive cards. */
function xpranzo_market_loop_wishlist_button() {
	global $product;
	if ( $product instanceof WC_Product ) {
		xpranzo_market_wishlist_button( $product->get_id() );
	}
}
add_action( 'woocommerce_after_shop_loop_item', 'xpranzo_market_loop_wishlist_button', 15 );

/** Show a non-blocking setup reminder if WooCommerce account registration is disabled. */
function xpranzo_market_registration_setup_notice() {
	if ( current_user_can( 'manage_woocommerce' ) && function_exists( 'WC' ) && 'yes' !== get_option( 'woocommerce_enable_myaccount_registration' ) ) {
		echo '<div class="notice notice-info"><p>' . wp_kses_post( __( 'Xpranzo wishlist accounts need customer registration enabled. Configure it under WooCommerce → Settings → Accounts &amp; Privacy → Account creation.', 'xpranzo-market' ) ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'xpranzo_market_registration_setup_notice' );

/** Register public product-search suggestions backed by the complete published WooCommerce catalogue. */
function xpranzo_market_register_search_route() {
	register_rest_route( 'xpranzo-market/v1', '/products', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'xpranzo_market_search_products',
		'permission_callback' => '__return_true',
		'args'                => array(
			'q' => array(
				'required'          => true,
				'sanitize_callback' => 'sanitize_text_field',
			),
		),
	) );
}
add_action( 'rest_api_init', 'xpranzo_market_register_search_route' );

/** Return a short suggestion list from all published products matching the visitor's query. */
function xpranzo_market_search_products( $request ) {
	$query = trim( (string) $request->get_param( 'q' ) );
	if ( strlen( $query ) < 2 || ! function_exists( 'wc_get_products' ) ) {
		return rest_ensure_response( array() );
	}

	$products = wc_get_products( array(
		'status'  => 'publish',
		'limit'   => 8,
		'orderby' => 'relevance',
		'order'   => 'ASC',
		's'       => $query,
	) );
	$suggestions = array();

	foreach ( $products as $product ) {
		$image_id      = $product->get_image_id();
		$image_url     = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : '';
		$suggestions[] = array(
			'id'    => (string) $product->get_id(),
			'name'  => $product->get_name(),
			'price' => wp_strip_all_tags( $product->get_price_html() ),
			'image' => $image_url ? $image_url : wc_placeholder_img_src( 'woocommerce_thumbnail' ),
			'url'   => get_permalink( $product->get_id() ),
		);
	}

	return rest_ensure_response( $suggestions );
}

/** Get a small set of product categories for the homepage. */
function xpranzo_market_product_categories( $limit = 8 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => absint( $limit ),
		'parent'     => 0,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
	) );

	return is_wp_error( $terms ) ? array() : $terms;
}

/** Draw a WooCommerce product card used on the landing page. */
function xpranzo_market_wishlist_button( $product_id ) {
	$product_id = absint( $product_id );
	$is_saved   = is_user_logged_in() && in_array( $product_id, array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_xm_wishlist', true ) ), true );
	$label      = $is_saved ? __( 'Remove from favourites', 'xpranzo-market' ) : __( 'Save to favourites', 'xpranzo-market' );
	?>
	<button class="xm-wishlist-toggle<?php echo $is_saved ? ' is-saved' : ''; ?>" type="button" data-wishlist-product="<?php echo esc_attr( $product_id ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" aria-pressed="<?php echo $is_saved ? 'true' : 'false'; ?>">
		<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.1a4.8 4.8 0 0 1 8.8 2.7Z"/></svg>
	</button>
	<?php
}

function xpranzo_market_product_card( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$product_id = $product->get_id();
	$image_id   = $product->get_image_id();
	$terms      = get_the_terms( $product_id, 'product_cat' );
	$category   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Market pick', 'xpranzo-market' );
	?>
	<article class="xm-product">
		<a class="xm-product-image" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
			<?php if ( $image_id ) : ?>
				<?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<span aria-hidden="true">🥬</span>
			<?php endif; ?>
		</a>
		<?php xpranzo_market_wishlist_button( $product_id ); ?>
		<div class="xm-product-info">
			<span class="xm-product-category"><?php echo esc_html( $category ); ?></span>
			<a class="xm-product-name" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
			<div class="xm-product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<?php
			if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) {
				echo wp_kses_post( sprintf(
					'<a href="%1$s" data-quantity="1" class="button add_to_cart_button ajax_add_to_cart" data-product_id="%2$d" data-product_sku="%3$s" aria-label="%4$s" rel="nofollow">%5$s</a>',
					esc_url( $product->add_to_cart_url() ),
					absint( $product_id ),
					esc_attr( $product->get_sku() ),
					esc_attr( $product->add_to_cart_description() ),
					esc_html( $product->add_to_cart_text() )
				) );
			} else {
				echo '<a class="button" href="' . esc_url( get_permalink( $product_id ) ) . '">' . esc_html__( 'View product', 'xpranzo-market' ) . '</a>';
			}
			?>
		</div>
	</article>
	<?php
}

/** Keep menu output usable before a site menu has been configured. */
function xpranzo_market_primary_menu_fallback() {
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'xpranzo-market' ); ?></a></li>
		<?php if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) : ?>
			<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Deals', 'xpranzo-market' ); ?></a></li>
		<?php endif; ?>
		<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'xpranzo-market' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'xpranzo-market' ); ?></a></li>
	</ul>
	<?php
}

/** Rename configured WordPress menu and footer-style labels automatically so live menu items named Shop or Specials become Deals. */
function xpranzo_market_rename_menu_labels( $items ) {
	foreach ( $items as $item ) {
		if ( in_array( trim( wp_strip_all_tags( $item->title ) ), array( 'Shop', 'Specials' ), true ) ) {
			$item->title = __( 'Deals', 'xpranzo-market' );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'xpranzo_market_rename_menu_labels' );
