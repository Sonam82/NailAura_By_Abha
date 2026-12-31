<?php
// wp eval-file this script only after the pre-change inventory and DB backup.
// Existing pages, store options, products and orders are never overwritten.
if (!defined('WP_CLI') || !WP_CLI) exit;
if (!shortcode_exists('nailaura_information')) WP_CLI::error('Activate the NailAura design plugin first.');
$created=array();
foreach(array('about'=>'Our story','size-guide'=>'Find your fit','nail-care'=>'Application & care','faqs'=>'Common questions') as $slug=>$title) {
    if(get_page_by_path($slug)) continue;
    $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>'[nailaura_information page="'.$slug.'"]'),true);
    if(is_wp_error($id)) WP_CLI::error($id->get_error_message());
    $created[$slug]=$id;
}
echo wp_json_encode(array('created_pages'=>$created),JSON_PRETTY_PRINT);
