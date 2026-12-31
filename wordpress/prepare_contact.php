<?php
if (!defined('WP_CLI') || !WP_CLI) exit;
if (!shortcode_exists('nailaura_contact')) WP_CLI::error('Updated NailAura plugin is required.');
$page=get_page_by_path('contact');
if (!$page) {
    $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>'contact','post_title'=>'Contact the studio','post_content'=>'[nailaura_contact]'),true);
    if(is_wp_error($id)) WP_CLI::error($id->get_error_message());
} else { $id=$page->ID; }
echo wp_json_encode(array('contact_id'=>$id,'url'=>get_permalink($id)));
