<?php
// Idempotent draft import of the user-supplied frontend catalog. No fake reviews.
if (!defined('WP_CLI') || !WP_CLI) exit;
if (!class_exists('WC_Product_Variable')) WP_CLI::error('WooCommerce must be active.');
$catalog=json_decode(file_get_contents(dirname(__DIR__).'/assets/products.json'),true);
$report=array();
foreach($catalog as $item) {
    $sku='NA-'.$item['id'];
    if(wc_get_product_id_by_sku($sku)) continue;
    $product=new WC_Product_Variable();
    $product->set_name($item['name']);
    $product->set_slug($item['id']);
    $product->set_sku($sku);
    $product->set_status('draft');
    $product->set_description($item['description']);
    $product->set_short_description('Handcrafted press-on design. Review final product photographs, availability and sizing before publication.');
    $product->update_meta_data('_nailaura_source','frontend-catalog');
    $attributes=array();
    foreach(array('Shape'=>$item['shapes'],'Finish'=>$item['finishes'],'Size'=>array('XS','S','M','L')) as $name=>$options) {
        $attribute=new WC_Product_Attribute();
        $attribute->set_name($name);$attribute->set_options($options);
        $attribute->set_visible(true);$attribute->set_variation(true);
        $attributes[]=$attribute;
    }
    $product->set_attributes($attributes);
    $product->set_default_attributes(array('shape'=>$item['defaultShape'],'finish'=>$item['defaultFinish']));
    $term=term_exists($item['category'],'product_cat');
    if(!$term)$term=wp_insert_term($item['categoryLabel'],'product_cat',array('slug'=>$item['category']));
    if(!is_wp_error($term))$product->set_category_ids(array((int)(is_array($term)?$term['term_id']:$term)));
    $id=$product->save();
    foreach($item['shapes'] as $shape) foreach($item['finishes'] as $finish) foreach(array('XS','S','M','L') as $size) {
        $variation=new WC_Product_Variation();
        $variation->set_parent_id($id);
        $variation->set_attributes(array('shape'=>$shape,'finish'=>$finish,'size'=>$size));
        $variation->set_regular_price((string)$item['price']);
        $variation->set_status('publish'); // The parent remains a non-public draft.
        $variation->save();
    }
    WC_Product_Variable::sync($id);
    $report[]=array('id'=>$id,'name'=>$item['name'],'status'=>'draft');
}
echo wp_json_encode($report,JSON_PRETTY_PRINT);
