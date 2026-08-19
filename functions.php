<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION
require_once get_stylesheet_directory() . '/inc/class-rdav-woocommerce-assets.php';
require_once get_stylesheet_directory() . '/inc/class-rdav-gutenberg-assets.php';

add_action('wp_enqueue_scripts', function () {
    if (
        ! is_woocommerce() &&
        ! is_cart() &&
        ! is_checkout() &&
        ! is_account_page()
    ) {
        wp_dequeue_style('woocommerce-general');
        wp_dequeue_style('woocommerce-layout');
        wp_dequeue_style('woocommerce-smallscreen');

        wp_dequeue_script('woocommerce');
        wp_dequeue_script('wc-add-to-cart');
    }
}, 99);
add_action('wp_enqueue_scripts', function () {
    if (! is_singular() || ! has_shortcode(get_post()->post_content ?? '', 'give_form')) {
        wp_dequeue_style('give-styles');
        wp_dequeue_style('give');
        wp_dequeue_script('give');
        wp_dequeue_script('givewp-entities-public');
    }
}, 99);
add_action('wp_enqueue_scripts', function () {
    if (
        is_user_logged_in() ||
        is_woocommerce() ||
        is_cart() ||
        is_checkout() ||
        is_account_page()
    ) {
        return;
    }

    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
}, 100);

add_action('wp_enqueue_scripts', function () {
    if (!is_admin()) {
        wp_dequeue_style('popup-maker-block-library-style');
        wp_deregister_style('popup-maker-block-library-style');
    }
}, 999);
