<?php
/** Homepage template. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$xm_categories = xpranzo_market_product_categories( 8 );
$xm_category_emojis = array( '🥑', '🍎', '🥕', '🍇', '🥬', '🍞', '🥛', '🍊' );
$xm_category_images = array(
	'category-produce.jpg',
	'category-pantry.jpg',
	'category-bakery.jpg',
	'category-fruit.jpg',
	'category-vegetables.jpg',
	'category-snacks.jpg',
);
$xm_products = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'date', 'order' => 'DESC' ) ) : array();
$xm_deals = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => 1, 'on_sale' => true ) ) : array();
?>
<main id="main-content" class="xm-home">
	<div class="xm-wrap xm-home-grid">
		<aside class="xm-sidebar" aria-label="<?php esc_attr_e( 'Store categories and services', 'xpranzo-market' ); ?>">
			<section class="xm-panel">
				<h2 class="xm-panel-title"><?php esc_html_e( 'Categories', 'xpranzo-market' ); ?></h2>
				<ul class="xm-category-list">
					<?php if ( $xm_categories ) : ?>
						<?php foreach ( array_slice( $xm_categories, 0, 8 ) as $xm_category ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $xm_category ) ); ?>"><span><?php echo esc_html( $xm_category->name ); ?></span><span class="xm-chevron" aria-hidden="true">›</span></a></li>
						<?php endforeach; ?>
					<?php else : ?>
						<?php foreach ( array( __( 'Fresh Produce', 'xpranzo-market' ), __( 'Meat & Seafood', 'xpranzo-market' ), __( 'Pantry', 'xpranzo-market' ), __( 'Dairy & Eggs', 'xpranzo-market' ), __( 'Bakery', 'xpranzo-market' ), __( 'Beverages', 'xpranzo-market' ), __( 'Snacks', 'xpranzo-market' ), __( 'Household', 'xpranzo-market' ) ) as $xm_category_name ) : ?>
							<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><span><?php echo esc_html( $xm_category_name ); ?></span><span class="xm-chevron" aria-hidden="true">›</span></a></li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>
				<a class="xm-more-link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">＋ <?php esc_html_e( 'More Categories', 'xpranzo-market' ); ?></a>
			</section>

			<section class="xm-panel">
				<h2 class="xm-panel-title"><?php esc_html_e( 'Deal of the Day', 'xpranzo-market' ); ?></h2>
				<div class="xm-deal-body xm-deal-promo">
					<?php if ( ! empty( $xm_deals ) ) : ?>
						<?php $xm_deal = $xm_deals[0]; ?>
						<strong><a href="<?php echo esc_url( get_permalink( $xm_deal->get_id() ) ); ?>"><?php echo esc_html( $xm_deal->get_name() ); ?></a></strong>
						<p><?php echo wp_kses_post( $xm_deal->get_price_html() ); ?></p>
					<?php else : ?>
						<a class="xm-deal-image-link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hf_20261231_185024_c59591b5b146c18c21987e8b623b773e4338a2ed79fa60a19932f9c1b885fd8f_4a63fe18-c940-4e92-855c-268e741426d8.png' ); ?>" alt="<?php esc_attr_e( 'STAG Lager 275ml case promotion', 'xpranzo-market' ); ?>" loading="lazy"></a>
						<a class="xm-text-link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop the deal', 'xpranzo-market' ); ?></a>
					<?php endif; ?>
				</div>
			</section>

			<section class="xm-panel">
				<h2 class="xm-panel-title"><?php esc_html_e( 'Our Services', 'xpranzo-market' ); ?></h2>
				<div class="xm-services">
					<div class="xm-service"><span class="xm-service-icon" aria-hidden="true">⌂</span><span><b><?php esc_html_e( 'Convenient delivery', 'xpranzo-market' ); ?></b><small><?php esc_html_e( 'To your neighbourhood', 'xpranzo-market' ); ?></small></span></div>
					<div class="xm-service"><span class="xm-service-icon" aria-hidden="true">♡</span><span><b><?php esc_html_e( 'Quality you can trust', 'xpranzo-market' ); ?></b><small><?php esc_html_e( 'Carefully selected goods', 'xpranzo-market' ); ?></small></span></div>
					<div class="xm-service"><span class="xm-service-icon" aria-hidden="true">↻</span><span><b><?php esc_html_e( 'Easy order support', 'xpranzo-market' ); ?></b><small><?php esc_html_e( 'We’re here to help', 'xpranzo-market' ); ?></small></span></div>
				</div>
			</section>

			<section id="xm-newsletter" class="xm-newsletter" aria-labelledby="xm-newsletter-title">
				<h2 id="xm-newsletter-title"><?php esc_html_e( 'Newsletter', 'xpranzo-market' ); ?></h2>
				<div class="xm-newsletter-body">
					<svg class="xm-newsletter-icon" viewBox="0 0 64 64" aria-hidden="true" focusable="false"><path d="M8 29 55 8 38 56 29 35 8 29Z"/><path d="m29 35 26-27M29 35l-1 15-8-12"/></svg>
					<p><?php esc_html_e( 'Get email updates about our latest shop news and special offers.', 'xpranzo-market' ); ?></p>
					<form class="xm-newsletter-form" action="#xm-newsletter" method="post">
						<label class="xm-sr-only" for="xm-newsletter-email"><?php esc_html_e( 'Your email address', 'xpranzo-market' ); ?></label>
						<input id="xm-newsletter-email" type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email address', 'xpranzo-market' ); ?>" autocomplete="email" required>
						<button type="submit"><?php esc_html_e( 'Subscribe', 'xpranzo-market' ); ?></button>
						<p class="xm-newsletter-status" aria-live="polite"></p>
					</form>
				</div>
			</section>
		</aside>

		<div class="xm-main-content">
			<section class="xm-hero" aria-label="<?php esc_attr_e( 'Featured grocery offers', 'xpranzo-market' ); ?>" aria-roledescription="carousel">
				<div class="xm-hero-track">
					<article class="xm-hero-slide is-active" aria-hidden="false" aria-roledescription="slide" aria-label="1 of 4">
						<img class="xm-hero-image xm-hero-image-carnival" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hf_20261231_180648_13026b04f8c9fb282f8b0ba421fbad282bb7550cf4a7dff1013100c324048e2b_77a8f6e7-d1a5-4ae1-9edb-e533d18b2f8a.png' ); ?>" alt="Carnival promotion with prizes and featured brands" fetchpriority="high">
					</article>
					<article class="xm-hero-slide" aria-hidden="true" aria-roledescription="slide" aria-label="2 of 4" inert>
						<img class="xm-hero-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-grocery.jpg' ); ?>" alt="Fresh vegetables displayed at a grocery market" loading="lazy">
						<div class="xm-hero-copy"><span class="xm-eyebrow"><?php esc_html_e( 'Fresh from the market', 'xpranzo-market' ); ?></span><h1><?php esc_html_e( 'Good food starts here', 'xpranzo-market' ); ?></h1><p><?php esc_html_e( 'Shop fresh vegetables and everyday favourites for your table.', 'xpranzo-market' ); ?></p><a class="xm-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop now', 'xpranzo-market' ); ?></a></div>
					</article>
					<article class="xm-hero-slide" aria-hidden="true" aria-roledescription="slide" aria-label="3 of 4" inert>
						<img class="xm-hero-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-fruit.jpg' ); ?>" alt="A colorful selection of fresh tropical fruits" loading="lazy">
						<div class="xm-hero-copy"><span class="xm-eyebrow"><?php esc_html_e( 'Brighten your basket', 'xpranzo-market' ); ?></span><h2><?php esc_html_e( 'Fruitful days ahead', 'xpranzo-market' ); ?></h2><p><?php esc_html_e( 'Discover vibrant fruit and delicious picks for the whole family.', 'xpranzo-market' ); ?></p><a class="xm-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Explore fruit', 'xpranzo-market' ); ?></a></div>
					</article>
					<article class="xm-hero-slide" aria-hidden="true" aria-roledescription="slide" aria-label="4 of 4" inert>
						<img class="xm-hero-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-fresh.jpg' ); ?>" alt="A fresh, colorful bowl of vegetables and wholesome ingredients" loading="lazy">
						<div class="xm-hero-copy"><span class="xm-eyebrow"><?php esc_html_e( 'Make every meal matter', 'xpranzo-market' ); ?></span><h2><?php esc_html_e( 'Fresh choices, every day', 'xpranzo-market' ); ?></h2><p><?php esc_html_e( 'Bring home quality ingredients and make something wonderful.', 'xpranzo-market' ); ?></p><a class="xm-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Browse the shop', 'xpranzo-market' ); ?></a></div>
					</article>
				</div>
			</section>

			<section id="xm-category-strip" class="xm-category-strip" aria-label="<?php esc_attr_e( 'Shop popular categories', 'xpranzo-market' ); ?>">
				<?php if ( $xm_categories ) : ?>
					<?php foreach ( array_slice( $xm_categories, 0, 6 ) as $xm_index => $xm_category ) : ?>
						<?php $xm_thumb_id = absint( get_term_meta( $xm_category->term_id, 'thumbnail_id', true ) ); ?>
						<a class="xm-category-tile" href="<?php echo esc_url( get_term_link( $xm_category ) ); ?>">
							<span class="xm-category-art"><?php if ( $xm_thumb_id ) { echo wp_get_attachment_image( $xm_thumb_id, 'woocommerce_thumbnail', false, array( 'loading' => 'lazy' ) ); } else { $xm_category_image = $xm_category_images[ $xm_index % count( $xm_category_images ) ]; ?><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $xm_category_image ); ?>" alt="<?php echo esc_attr( $xm_category->name ); ?>" loading="lazy"><?php } ?></span>
							<span><?php echo esc_html( $xm_category->name ); ?></span>
						</a>
					<?php endforeach; ?>
				<?php else : ?>
					<?php foreach ( array( __( 'Produce', 'xpranzo-market' ), __( 'Pantry', 'xpranzo-market' ), __( 'Bakery', 'xpranzo-market' ), __( 'Fruit', 'xpranzo-market' ), __( 'Vegetables', 'xpranzo-market' ), __( 'Snacks', 'xpranzo-market' ) ) as $xm_index => $xm_category_name ) : ?>
						<a class="xm-category-tile" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><span class="xm-category-art"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $xm_category_images[ $xm_index ] ); ?>" alt="<?php echo esc_attr( $xm_category_name ); ?>" loading="lazy"></span><span><?php echo esc_html( $xm_category_name ); ?></span></a>
					<?php endforeach; ?>
				<?php endif; ?>
			</section>

			<section id="xm-latest-products" class="xm-section" aria-labelledby="xm-products-title">
				<div class="xm-section-head">
					<div><h2 id="xm-products-title"><?php esc_html_e( 'Fresh in the market', 'xpranzo-market' ); ?></h2><p><?php esc_html_e( 'A few favourites to get your basket started.', 'xpranzo-market' ); ?></p></div>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?><a class="xm-text-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'View all products', 'xpranzo-market' ); ?> →</a><?php endif; ?>
				</div>
				<div class="xm-products">
					<?php if ( $xm_products ) : ?>
						<?php foreach ( $xm_products as $xm_product ) { xpranzo_market_product_card( $xm_product ); } ?>
					<?php else : ?>
						<div class="xm-empty-note">
							<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
								<?php esc_html_e( 'Activate WooCommerce and add your products to show the live catalogue here.', 'xpranzo-market' ); ?>
							<?php else : ?>
								<?php esc_html_e( 'Your product catalogue will appear here once products are added.', 'xpranzo-market' ); ?>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<section class="xm-section xm-promo">
				<div><h2><?php esc_html_e( 'Your weekly shop, made simpler', 'xpranzo-market' ); ?></h2><p><?php esc_html_e( 'Browse the store and find something delicious for everyone.', 'xpranzo-market' ); ?></p></div>
				<a class="xm-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Explore the shop', 'xpranzo-market' ); ?></a>
			</section>
		</div>
	</div>
</main>
<?php get_footer(); ?>
