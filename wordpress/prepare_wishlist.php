<?php
if (!defined('WP_CLI') || !WP_CLI) exit;
if (!shortcode_exists('nailaura_wishlist')) WP_CLI::error('Activate the updated NailAura design plugin first.');
$page=get_page_by_path('wishlist');
if (!$page) {
    $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>'wishlist','post_title'=>'Your saved designs','post_content'=>'[nailaura_wishlist]'),true);
    if (is_wp_error($id)) WP_CLI::error($id->get_error_message());
} else { $id=$page->ID; }
echo wp_json_encode(array('wishlist_id'=>$id,'url'=>get_permalink($id)));
