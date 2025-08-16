<?php
/*
Plugin Name: WooCommerce Product Slider Plugin
Plugin URI: https://wordpress.org/plugins/wc-digikala-special-ooffer-slider
Description: WooCommerce Product Slider Plugin
Author: Mohsen Hooshangi
Version: 1.0.0
Licence: GPLv2 or Later
Author URI: http://mh-develop.local
*/
defined('ABSPATH') || exit;
if(in_array('woocommerce/woocommerce.php',apply_filters('active_plugin',get_option('active_plugins'))));

define('WC_PS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WC_PS_PLUGIN_URL', plugin_dir_url(__FILE__));

function wc_ps_register_assets()
{
    //CSS

    wp_register_style('wc-ps-swiper', WC_PS_PLUGIN_URL . 'assets/css/front/swiper-bundle.min.css', '', '1.0.0');
    wp_register_style('wc-ps-style', WC_PS_PLUGIN_URL . 'assets/css/front/style.css', '', '1.0.0');
    wp_enqueue_style('wc-ps-swiper');
    wp_enqueue_style('wc-ps-style');
    //JS
    wp_register_script('wc-ps-swiper-js', WC_PS_PLUGIN_URL. 'assets/js/front/swiper-bundle.min.js', ['jquery'], '1.0.0', 'true');
    wp_register_script('wc-ps-main-js', WC_PS_PLUGIN_URL . 'assets/js/front/main.js', ['jquery'], '1.0.0', 'true');
    wp_enqueue_script('wc-ps-swiper-js');
    wp_enqueue_script('wc-ps-main-js');
    
}

function wc_ps_register_assets_admin()
{
    //CSS
    wp_register_style('wc-ps-admin-style', WC_PS_PLUGIN_URL . 'assets/css/admin/style.css', '', '1.0.0');
    wp_enqueue_style('wc-ps-admin-style');
    //JS
    wp_register_script('wc-ps-admin-main-js', WC_PS_PLUGIN_URL . 'assets/js/admin/main.js', ['jquery'], '1.0.0', 'true');
    wp_enqueue_script('wc-ps-admin-main-js');
}

add_action('wp_enqueue_scripts', 'wc_ps_register_assets');
add_action('admin_enqueue_scripts', 'wc_ps_register_assets_admin');


include WC_PS_PLUGIN_DIR.'view/wc-ps-product-slider.php';
include WC_PS_PLUGIN_DIR.'_inc/product-slider.php';
include WC_PS_PLUGIN_DIR.'_inc/menu.php';

