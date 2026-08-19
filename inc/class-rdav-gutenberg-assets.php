<?php
/**
 * Gutenberg editor asset controls for public requests.
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prevents editor-only Gutenberg scripts from loading for logged-out visitors.
 */
final class RDAV_Gutenberg_Assets {
	/**
	 * Editor-only script handles that should never be needed by public visitors.
	 *
	 * @var string[]
	 */
	private const EDITOR_SCRIPT_HANDLES = array(
		'wp-block-editor',
		'wp-editor',
		'wp-edit-post',
	);

	/**
	 * Register hooks.
	 *
	 * The print hooks catch assets enqueued after wp_enqueue_scripts has run.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_remove_editor_scripts' ), PHP_INT_MAX );
		add_action( 'wp_print_scripts', array( __CLASS__, 'maybe_remove_editor_scripts' ), PHP_INT_MAX );
		add_action( 'wp_print_footer_scripts', array( __CLASS__, 'maybe_remove_editor_scripts' ), 19 );
	}

	/**
	 * Dequeue Gutenberg editor entry points on ordinary logged-out requests.
	 *
	 * Shared dependencies are intentionally left registered and are only printed
	 * when another legitimate frontend script requires them.
	 *
	 * @return void
	 */
	public static function maybe_remove_editor_scripts() {
		if ( ! self::should_remove_editor_scripts() ) {
			return;
		}

		foreach ( self::EDITOR_SCRIPT_HANDLES as $handle ) {
			wp_dequeue_script( $handle );
		}
	}

	/**
	 * Determine whether the current request is an ordinary public page view.
	 *
	 * @return bool
	 */
	private static function should_remove_editor_scripts() {
		if ( is_admin() || is_user_logged_in() || is_customize_preview() ) {
			return false;
		}

		if ( wp_doing_ajax() ) {
			return false;
		}

		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return false;
		}

		return true;
	}
}

RDAV_Gutenberg_Assets::init();
