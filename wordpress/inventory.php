<?php
// Run through wp eval-file; no customer data or credentials are included.
$data=array('theme'=>get_stylesheet(),'parent'=>get_template(),'wordpress'=>get_bloginfo('version'),'woocommerce'=>defined('WC_VERSION')?WC_VERSION:null,'active_plugins'=>get_option('active_plugins'),'front_page'=>get_option('page_on_front'),'show_on_front'=>get_option('show_on_front'),'currency'=>get_option('woocommerce_currency'),'pages'=>array(),'products'=>wp_count_posts('product'),'shop'=>get_option('woocommerce_shop_page_id'),'cart'=>get_option('woocommerce_cart_page_id'),'checkout'=>get_option('woocommerce_checkout_page_id'),'account'=>get_option('woocommerce_myaccount_page_id'));
foreach(get_posts(array('post_type'=>'page','post_status'=>array('publish','draft'),'numberposts'=>-1)) as $page) $data['pages'][]=array('id'=>$page->ID,'slug'=>$page->post_name,'title'=>$page->post_title,'status'=>$page->post_status);
echo wp_json_encode($data,JSON_PRETTY_PRINT);
