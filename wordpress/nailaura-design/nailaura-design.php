<?php
/**
 * Plugin Name: NailAura Storefront Design
 * Description: Reversible NailAura presentation layer using native WordPress content and WooCommerce commerce flows.
 * Version: 1.1.0
 * Requires PHP: 7.4
 * Text Domain: nailaura-design
 */
defined('ABSPATH') || exit;
define('NAILAURA_DESIGN_DIR', plugin_dir_path(__FILE__));
define('NAILAURA_DESIGN_URL', plugin_dir_url(__FILE__));
require_once NAILAURA_DESIGN_DIR . 'commerce.php';
require_once NAILAURA_DESIGN_DIR . 'account.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menu('nailaura_primary', __('NailAura navigation', 'nailaura-design'));
}, 30);

function nailaura_design_page_url($slug) {
    $page = get_page_by_path($slug);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : '';
}
function nailaura_design_shop_url() {
    return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
}
function nailaura_design_asset($name) { return NAILAURA_DESIGN_URL . 'assets/' . $name; }

add_filter('template_include', function ($template) {
    if (is_feed() || is_embed() || is_trackback() || is_robots()) return $template;
    return NAILAURA_DESIGN_DIR . 'templates/site.php';
}, 99);

add_filter('body_class', function ($classes) { $classes[] = 'nailaura-wp'; return $classes; });
// This wrapper renders classic WooCommerce templates even with a block theme.
// Prevent the block-template adapter from removing their native product hooks.
// Cart and checkout blocks keep their normal compatibility behavior.
add_filter('woocommerce_disable_compatibility_layer', function ($disabled) {
    return $disabled || (function_exists('is_woocommerce') &&
        (is_woocommerce() || (is_search() && get_query_var('post_type') === 'product')));
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('nailaura-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap', array(), null);
    wp_enqueue_style('nailaura-brand', nailaura_design_asset('css/brand.css'), array(), filemtime(NAILAURA_DESIGN_DIR . 'assets/css/brand.css'));
    wp_enqueue_style('nailaura-woocommerce', nailaura_design_asset('css/wordpress.css'), array('nailaura-brand'), filemtime(NAILAURA_DESIGN_DIR . 'assets/css/wordpress.css'));
    wp_enqueue_script('nailaura-navigation', nailaura_design_asset('js/navigation.js'), array(), '1.0.0', true);
    wp_enqueue_script('nailaura-motion', nailaura_design_asset('js/motion.js'), array(), '1.0.0', true);
    if (class_exists('WooCommerce')) wp_enqueue_script('wc-cart-fragments');
}, 100);

function nailaura_design_cart_link() {
    if (!function_exists('WC')) return '';
    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    return '<a class="icon-button nailaura-cart-link" href="' . esc_url(wc_get_cart_url()) . '" aria-label="' . esc_attr(sprintf(__('Shopping bag, %d items', 'nailaura-design'), $count)) . '">' . nailaura_icon('bag') . '<span class="count" data-cart-count' . (!$count ? ' hidden' : '') . '>' . absint($count) . '</span></a>';
}
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $fragments['a.nailaura-cart-link'] = nailaura_design_cart_link();
    return $fragments;
});

function nailaura_design_illustration_notice() {
    global $product;
    if ($product && $product->get_meta('_nailaura_illustrated')) {
        echo '<p class="illustration-label">Shown in almond shape; handcrafted details may vary.</p>';
    }
}
add_action('woocommerce_after_shop_loop_item_title','nailaura_design_illustration_notice',15);
add_action('woocommerce_single_product_summary','nailaura_design_illustration_notice',11);

// The block cart uses the Store API rather than classic AJAX fragments.
// Refresh only the header badge when a block cart update completes.
add_action('wp_enqueue_scripts', function () {
    if (function_exists('WC')) {
        wp_add_inline_script('nailaura-navigation', 'window.nailauraCartEndpoint=' . wp_json_encode(WC_AJAX::get_endpoint('get_refreshed_fragments')) . ';', 'before');
    }
}, 101);

function nailaura_design_nav() {
    if (has_nav_menu('nailaura_primary')) {
        wp_nav_menu(array('theme_location'=>'nailaura_primary','container'=>false,'menu_class'=>'nailaura-menu','depth'=>2));
        return;
    }
    echo '<a href="' . esc_url(nailaura_design_shop_url()) . '">' . esc_html__('The collection', 'nailaura-design') . '</a>';
    foreach (array('about'=>'Our story','size-guide'=>'Find your fit','nail-care'=>'Nail care') as $slug=>$label) {
        $url = nailaura_design_page_url($slug);
        if ($url) echo '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    }
}

// Informational pages remain editable in WordPress. The shortcode only resolves
// packaged editorial content; it never changes products, prices or store settings.
add_shortcode('nailaura_information', function ($atts) {
    $atts = shortcode_atts(array('page'=>''), $atts);
    if (!in_array($atts['page'], array('about','nail-care','size-guide','faqs'), true)) return '';
    $file = NAILAURA_DESIGN_DIR . 'templates/content/' . $atts['page'] . '.html';
    if (!is_file($file)) return '';
    $content = file_get_contents($file);
    $content = str_replace('assets/images/brand-hero.webp', esc_url(nailaura_design_asset('images/brand-hero.webp')), $content);
    $content = preg_replace_callback('/href="([a-z-]+)\.html(?:#[^"]*)?"/', function ($m) {
        $url = $m[1] === 'shop' ? nailaura_design_shop_url() : nailaura_design_page_url($m[1]);
        return 'href="' . esc_url($url ?: nailaura_design_shop_url()) . '"';
    }, $content);
    return $content;
});
