<?php
if (!defined('WP_CLI') || !WP_CLI) exit;
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/image.php';
$catalog=json_decode(file_get_contents(dirname(__DIR__).'/assets/products.json'),true);
$report=array();
foreach($catalog as $item) {
    $id=wc_get_product_id_by_sku('NA-'.$item['id']);
    $product=wc_get_product($id);
    if(!$product) WP_CLI::error('Draft product missing: '.$item['id']);
    if(!$product->get_image_id()) {
        $path=__DIR__.'/product-images/'.$item['id'].'.webp';
        if(!is_file($path))WP_CLI::error('Illustration missing for '.$item['id']);
        $temp=wp_tempnam(basename($path));
        if(!copy($path,$temp))WP_CLI::error('Image copy failed.');
        $attachment=media_handle_sideload(array('name'=>basename($path),'tmp_name'=>$temp),$id,$item['name'].' — AI-created design illustration');
        if(is_wp_error($attachment))WP_CLI::error($attachment->get_error_message());
        update_post_meta($attachment,'_wp_attachment_image_alt',$item['name'].' — AI-created illustration of almond press-on nails');
        wp_update_post(array('ID'=>$attachment,'post_excerpt'=>'AI-created design illustration. Final handcrafted colours and details may vary.'));
        $product->set_image_id($attachment);
    }
    $product->set_short_description($item['description']);
    $product->update_meta_data('_nailaura_illustrated',true);
    $product->set_status('publish');$product->save();
    WC_Product_Variable::sync($id);
    $children=$product->get_children();
    $first=wc_get_product(reset($children));
    $report[]=array('id'=>$id,'slug'=>$item['id'],'url'=>get_permalink($id),'variation'=>$first?$first->get_id():null,'attributes'=>$first?$first->get_variation_attributes():array(),'price'=>$product->get_price(),'image'=>$product->get_image_id());
}
file_put_contents(__DIR__.'/backups/published-catalog.json',wp_json_encode($report,JSON_PRETTY_PRINT));
echo wp_json_encode(array('published'=>count($report),'currency'=>get_woocommerce_currency()));
