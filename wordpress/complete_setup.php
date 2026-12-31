<?php
if (!defined('WP_CLI') || !WP_CLI) exit;
if (!class_exists('WooCommerce')) WP_CLI::error('WooCommerce must be active.');
WC_Install::create_pages();
// This installation had no currency setting before WooCommerce activation.
// The supplied NailAura catalog prices are explicitly in INR.
$before=json_decode(file_get_contents(__DIR__.'/backups/before-inventory.json'),true);
if(!$before) $before=json_decode(preg_replace('/^\xEF\xBB\xBF/','',file_get_contents(__DIR__.'/backups/before-inventory.json')),true);
if($before && empty($before['currency'])) update_option('woocommerce_currency','INR');
flush_rewrite_rules(false);
echo wp_json_encode(array('currency'=>get_option('woocommerce_currency'),'shop'=>wc_get_page_id('shop'),'cart'=>wc_get_page_id('cart'),'checkout'=>wc_get_page_id('checkout'),'account'=>wc_get_page_id('myaccount')));
