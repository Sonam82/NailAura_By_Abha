<?php
defined('ABSPATH') || exit;

function nailaura_icon($name) {
    $paths = array(
        'heart'=>'<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>',
        'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'bag'=>'<path d="M5 7h14l1 14H4L5 7Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>'
    );
    return '<svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">'.($paths[$name] ?? '').'</svg>';
}
function nailaura_save_button($product, $class='save-button') {
    if (!$product) return;
    echo '<button type="button" class="'.esc_attr($class).'" data-save="'.absint($product->get_id()).'" data-product-name="'.esc_attr($product->get_name()).'" aria-label="Save '.esc_attr($product->get_name()).'" aria-pressed="false">'.nailaura_icon('heart').'</button>';
}
function nailaura_product_category($product) {
    $terms=get_the_terms($product->get_id(), 'product_cat');
    return $terms && !is_wp_error($terms) ? $terms[0]->name : 'The NailAura collection';
}

// Keep WooCommerce's loop and native add-to-cart hooks, arranging their output
// in the original frontend's product-picture / product-meta / product-bottom.
add_action('init', function () {
    if (!class_exists('WooCommerce')) return;
    remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5);
    remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
    remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
    remove_action('woocommerce_after_shop_loop_item_title', 'nailaura_design_illustration_notice', 15);
    remove_action('woocommerce_single_product_summary', 'nailaura_design_illustration_notice', 11);
    add_action('woocommerce_before_shop_loop_item', function () { echo '<div class="product-picture">'; }, 5);
    add_action('woocommerce_before_shop_loop_item_title', function () {
        global $product;
        woocommerce_template_loop_product_link_close();
        nailaura_save_button($product);
        echo '</div><div class="product-meta"><span>'.esc_html(nailaura_product_category($product)).'</span><span>Handcrafted</span></div>';
    }, 20);
    add_action('woocommerce_shop_loop_item_title', function () {
        global $product;
        echo '<a class="product-name" href="'.esc_url($product->get_permalink()).'">'.esc_html($product->get_name()).'</a>';
    });
    add_action('woocommerce_after_shop_loop_item_title', function () { echo '<div class="product-bottom">'; }, 9);
    add_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_add_to_cart', 20);
    add_action('woocommerce_after_shop_loop_item_title', function () { echo '</div>'; }, 25);
    add_action('woocommerce_single_product_summary', function () {
        global $product;
        echo '<p class="eyebrow">'.esc_html(nailaura_product_category($product)).' / THE NAILAURA COLLECTION</p>';
    }, 4);
    remove_action('woocommerce_before_single_product_summary','woocommerce_show_product_images',20);
    add_action('woocommerce_before_single_product_summary', function () {
        echo '<div class="nailaura-gallery">';
        woocommerce_show_product_images();
        nailaura_design_illustration_notice();
        echo '<div class="notice">Every detail counts. Measure both hands before choosing your size.</div></div>';
    }, 20);
    add_action('woocommerce_after_add_to_cart_button', function () { global $product; nailaura_save_button($product, 'icon-button product-save'); });
    add_action('woocommerce_after_variations_table', function () {
        $url=nailaura_design_page_url('size-guide');
        if ($url) echo '<a class="fit-link text-link" href="'.esc_url($url).'">Find your fit ↗</a>';
    });
});
add_filter('woocommerce_post_class', function ($classes) { $classes[]='product-card'; return $classes; });
add_filter('woocommerce_product_loop_start', function ($html) { return str_replace('class="products ', 'class="products product-grid ', $html); });
add_filter('woocommerce_product_add_to_cart_text', function ($text, $product) {
    return $product->is_type('variable') ? 'Choose your set ↗' : $text;
}, 10, 2);
add_filter('woocommerce_product_single_add_to_cart_text', function () { return 'Add to bag ↗'; });
add_filter('woocommerce_related_products_heading', function () { return 'A few more little loves.'; });
// Keep the previously removed display label out of the lightbox caption too.
add_filter('woocommerce_gallery_image_html_attachment_image_params', function ($attributes) {
    if (isset($attributes['data-caption'])) {
        $attributes['data-caption']=str_replace('AI-created design illustration. ', '', $attributes['data-caption']);
    }
    return $attributes;
});
add_filter('woocommerce_available_variation', function ($variation) {
    if (isset($variation['image']['caption'])) {
        $variation['image']['caption']=str_replace('AI-created design illustration. ', '', $variation['image']['caption']);
    }
    return $variation;
});
add_filter('render_block_woocommerce/empty-cart-block', function () {
    return '<div class="wp-block-woocommerce-empty-cart-block"><div class="empty-state"><span aria-hidden="true">✧</span><h2>A little room for something lovely.</h2><p>Your bag is empty. Find a design that feels like you.</p><a class="button secondary" href="'.esc_url(nailaura_design_shop_url()).'">Explore the collection ↗</a></div></div>';
});
add_filter('woocommerce_catalog_orderby', function ($options) {
    $options['menu_order']='Featured'; $options['title']='Name: A–Z'; return $options;
});
add_filter('woocommerce_get_catalog_ordering_args', function ($args, $orderby) {
    if ($orderby==='title') { $args['orderby']='title'; $args['order']='ASC'; }
    return $args;
}, 10, 2);

function nailaura_page_heading($kind) {
    $headings=array(
        'shop'=>array('FIND YOUR EVERYDAY EXTRAORDINARY','A little something <em>for you.</em>','From barely-there blush to a statement worth making. Find your next favourite set.'),
        'cart'=>array('ONE STEP CLOSER TO YOUR AURA','A bag full of <em>little joys.</em>','Review your designs and sizing before you continue.'),
        'checkout'=>array('THE FINISHING TOUCH','Your chosen <em>little luxuries.</em>','Your details, your designs, and the finishing touches.'),
        'account'=>array('YOUR OWN LITTLE CORNER','A little space <em>for you.</em>','Your orders, addresses and account details, all in one place.'),
        'wishlist'=>array('KEEP A LITTLE INSPIRATION','Your little <em>love list.</em>','All the designs you’ve had your eye on, together in one lovely place.')
    );
    if ($kind==='account') $headings['account']=nailaura_account_heading();
    if (!isset($headings[$kind])) return;
    list($eyebrow,$title,$intro)=$headings[$kind];
    echo '<header class="page-heading"><p class="eyebrow">'.esc_html($eyebrow).'</p><h1>'.wp_kses($title,array('em'=>array())).'</h1><p class="intro">'.esc_html($intro).'</p></header>';
}

add_shortcode('nailaura_wishlist', function () {
    ob_start(); nailaura_page_heading('wishlist'); ?>
    <section class="wrap section-top-space wishlist-section">
        <p class="wishlist-storage-note muted">Saved on this browser, ready when you are.</p>
        <div id="wishlist-content" class="woocommerce" aria-live="polite" aria-busy="false"><div class="empty-state"><span aria-hidden="true">✧</span><h2>Your love list is waiting.</h2><p>Tap the heart on any design to keep it here for another day.</p><a class="button secondary" href="<?php echo esc_url(nailaura_design_shop_url()); ?>">Explore the collection ↗</a></div></div>
        <noscript><p class="notice">Enable JavaScript to view and save designs in this browser.</p></noscript>
    </section>
    <?php return ob_get_clean();
});

// Read-only public endpoint. Only published, catalog-visible, unprotected products
// can be returned; no prices or product data are taken from browser storage.
add_action('rest_api_init', function () {
    register_rest_route('nailaura/v1', '/wishlist', array(
        'methods'=>'GET', 'permission_callback'=>'__return_true',
        'args'=>array('ids'=>array('type'=>'string','default'=>'')),
        'callback'=>function ($request) {
            if (!function_exists('wc_get_product')) return new WP_Error('store_unavailable','The collection is unavailable.',array('status'=>503));
            $ids=array_slice(wp_parse_id_list($request->get_param('ids')),0,100);
            $shown=array(); $original=$GLOBALS['product'] ?? null; $original_post=$GLOBALS['post'] ?? null;
            ob_start(); woocommerce_product_loop_start();
            foreach ($ids as $id) {
                $item=wc_get_product($id);
                if (!$item || $item->get_status()!=='publish' || !$item->is_visible() || $item->is_type('variation') || get_post_field('post_password',$id)) continue;
                $GLOBALS['post']=get_post($id); setup_postdata($GLOBALS['post']);
                $GLOBALS['product']=$item; $shown[]=$id;
                wc_get_template_part('content','product');
            }
            woocommerce_product_loop_end(); $html=ob_get_clean();
            wp_reset_postdata(); $GLOBALS['post']=$original_post; $GLOBALS['product']=$original;
            return rest_ensure_response(array('ids'=>$shown,'html'=>$html));
        }
    ));
});

add_action('wp_enqueue_scripts', function () {
    // WooCommerce skips classic product scripts under a block theme, but our
    // product template is classic. These also initialize review tabs and ratings.
    if (function_exists('is_product') && is_product() && class_exists('WC_Frontend_Scripts')) {
        foreach (array('wc-zoom','wc-flexslider','wc-photoswipe-ui-default','wc-single-product') as $handle) {
            wp_enqueue_script($handle);
        }
        wp_enqueue_style('photoswipe-default-skin');
        if (!has_action('wp_footer','woocommerce_photoswipe')) add_action('wp_footer','woocommerce_photoswipe');
    }
    wp_enqueue_script('nailaura-wishlist-store',nailaura_design_asset('js/wishlist-store.js'),array(),filemtime(NAILAURA_DESIGN_DIR.'assets/js/wishlist-store.js'),true);
    wp_enqueue_script('nailaura-commerce',nailaura_design_asset('js/commerce.js'),array('jquery','nailaura-wishlist-store'),filemtime(NAILAURA_DESIGN_DIR.'assets/js/commerce.js'),true);
    wp_add_inline_script('nailaura-commerce','window.nailauraWishlistEndpoint='.wp_json_encode(rest_url('nailaura/v1/wishlist')).';','before');
}, 102);

