<?php
/**
 * Theme functions & definitations
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package dyat
 */

/**
 * Define Theme Folder Path & URL Constant
 * @package dyat
 * @since 1.0.0
 */

define('DYAT_THEME_ROOT', get_template_directory());
define('DYAT_THEME_ROOT_URL', get_template_directory_uri());
define('DYAT_INC', DYAT_THEME_ROOT . '/inc');
define('DYAT_THEME_SETTINGS', DYAT_INC . '/theme-settings');
define('DYAT_THEME_SETTINGS_IMAGES', DYAT_THEME_ROOT_URL . '/inc/theme-settings/images');
define('DYAT_TGMA', DYAT_INC . '/plugins/tgma');
define('DYAT_DYNAMIC_STYLESHEETS', DYAT_INC . '/theme-stylesheets');
define('DYAT_CSS', DYAT_THEME_ROOT_URL . '/assets/css');
define('DYAT_JS', DYAT_THEME_ROOT_URL . '/assets/js');
define('DYAT_ASSETS', DYAT_THEME_ROOT_URL . '/assets');
define('DYAT_DEV', true);


/**
 * Theme Initial File
 * @package dyat
 * @since 1.0.0
 */
if (file_exists(DYAT_INC . '/theme-init.php')) {
    require_once DYAT_INC . '/theme-init.php';
}


/**
 * Codester Framework Functions
 * @package dyat
 * @since 1.0.0
 */
if (file_exists(DYAT_INC . '/theme-cs-function.php')) {
    require_once DYAT_INC . '/theme-cs-function.php';
}


/**
 * Theme Helpers Functions
 * @package dyat
 * @since 1.0.0
 */
if (file_exists(DYAT_INC . '/theme-helper-functions.php')) {

    require_once DYAT_INC . '/theme-helper-functions.php';
    if (!function_exists('dyat')) {
        function dyat()
        {
            return class_exists('Dyat_Helper_Functions') ? new Dyat_Helper_Functions() : false;
        }
    }
}
/**
 * Nav menu fallback function
 * @since 1.0.0
 */
if (is_user_logged_in()) {
    function dyat_theme_fallback_menu()
    {
        get_template_part('template-parts/default', 'menu');
    }
}

//custom-cart-count
add_action('wp_enqueue_scripts', 'enqueue_custom_cart_script');
function enqueue_custom_cart_script() {
    wp_enqueue_script('custom-cart-count', get_template_directory_uri() . '/assets/js/custom-cart-count.js', array('jquery'), null, true);
    wp_localize_script('custom-cart-count', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
}

//custom-cart-count
add_action('wp_ajax_get_cart_count', 'get_cart_count');
add_action('wp_ajax_nopriv_get_cart_count', 'get_cart_count');
function get_cart_count() {
    echo WC()->cart->get_cart_contents_count();
    wp_die(); 
}

