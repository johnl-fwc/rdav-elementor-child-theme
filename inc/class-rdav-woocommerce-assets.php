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
 * Loads the global Elementor Menu Cart without refreshing it on every page.
 */
final class RDAV_WooCommerce_Assets {
	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'configure_cart_fragments' ), PHP_INT_MAX );
		add_action( 'wp_print_footer_scripts', array( __CLASS__, 'remove_standard_fragments' ), 1 );
	}

	/**
	 * Use standard fragments in the purchase flow and lazy-load them elsewhere.
	 *
	 * This keeps the global header cart working on cached pages without running
	 * WooCommerce's fragment refresh request during every ordinary page load.
	 *
	 * @return void
	 */
	public static function configure_cart_fragments() {
		if ( is_admin() || ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		if ( self::is_purchase_flow() ) {
			wp_enqueue_script( 'wc-cart-fragments' );
			return;
		}

		self::remove_standard_fragments();

		$script_path = get_stylesheet_directory() . '/assets/js/rdav-lazy-mini-cart.js';

		wp_enqueue_script(
			'rdav-lazy-mini-cart',
			get_stylesheet_directory_uri() . '/assets/js/rdav-lazy-mini-cart.js',
			array(),
			filemtime( $script_path ),
			true
		);

		wp_localize_script(
			'rdav-lazy-mini-cart',
			'rdavMiniCart',
			array(
				'endpoint' => WC_AJAX::get_endpoint( 'get_refreshed_fragments' ),
			)
		);
	}

	/**
	 * Stop Elementor from re-enqueueing standard fragments in the footer.
	 *
	 * @return void
	 */
	public static function remove_standard_fragments() {
		if ( is_admin() || self::is_purchase_flow() ) {
			return;
		}

		wp_dequeue_script( 'wc-cart-fragments' );
		wp_deregister_script( 'wc-cart-fragments' );
	}

	/**
	 * Determine whether WooCommerce's normal fragment handling is needed.
	 *
	 * @return bool
	 */
	private static function is_purchase_flow() {
		return ( function_exists( 'is_woocommerce' ) && is_woocommerce() )
			|| ( function_exists( 'is_cart' ) && is_cart() )
			|| ( function_exists( 'is_checkout' ) && is_checkout() );
	}
}

RDAV_WooCommerce_Assets::init();
