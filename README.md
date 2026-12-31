# Xpranzo Market WordPress Theme

A responsive WooCommerce storefront theme for the Xpranzo migration project.

## Requirements

- WordPress 6.5+
- PHP 8.0+
- WooCommerce

## Install on a staging site

1. Install a separate WordPress site and database. Do not overwrite the existing OpenCart site or reuse its database.
2. Install and activate WooCommerce, then create/assign its Shop, Cart, Checkout, and My Account pages.
3. Upload this `xpranzo-market` folder to `wp-content/themes/` and activate it in Appearance → Themes.
4. In WooCommerce → Settings → Accounts & Privacy, enable customer registration on the My Account page and choose the email/password account options.
5. Save Settings → Permalinks once after activation so the custom Wishlist account endpoint is registered.
6. Configure HTTPS, mail delivery, payments, shipping, taxes, and menus; populate WooCommerce with the real product catalog.

Customers who register/sign in can save products to their private My Account → Wishlist. Guests can browse and search but are asked to sign in/register before saving favourites. The Google and SMS/phone OTP methods are not bundled; they require separately selected provider integrations and private credentials configured in WordPress.

## Preview and deployment notes

The HTML preview and sample products/cart in the parent `wordpress-migration` folder are demonstration-only. The PHP theme uses WooCommerce products and user accounts. Test account registration, password reset, wishlist access controls, cart/checkout, and email delivery on staging before production deployment.

Never commit WordPress `wp-config.php`, database exports, API keys, passwords, Hostinger credentials, customer data, or the workspace's OpenCart `domains/` tree. Publishing should be to a private theme-only GitHub repository after reviewing the exact files and receiving explicit owner confirmation.
