<?php
/**
 * WooCommerce frontend asset controls.
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Limits WooCommerce cart fragments to the purchase flow.
 */
final class RDAV_WooCommerce_Assets {
	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_remove_cart_fragments' ), PHP_INT_MAX );
		add_action( 'wp_print_footer_scripts', array( __CLASS__, 'maybe_remove_cart_fragments' ), 1 );
	}

	/**
	 * Remove cart fragments outside WooCommerce shopping and checkout pages.
	 *
	 * Elementor can enqueue the script while rendering its global Menu Cart,
	 * so this runs during enqueueing and again before footer scripts print.
	 *
	 * @return void
	 */
	public static function maybe_remove_cart_fragments() {
		if ( self::should_load_cart_fragments() ) {
			return;
		}

		wp_dequeue_script( 'wc-cart-fragments' );
		wp_deregister_script( 'wc-cart-fragments' );
	}

	/**
	 * Determine whether the current request is part of the purchase flow.
	 *
	 * @return bool
	 */
	private static function should_load_cart_fragments() {
		if ( is_admin() ) {
			return true;
		}

		return function_exists( 'is_shop' ) && (
			is_shop()
			|| is_product_taxonomy()
			|| is_product()
			|| is_cart()
			|| is_checkout()
		);
	}
}

RDAV_WooCommerce_Assets::init();
