<?php defined('ABSPATH') || exit;
if (is_shop()) { nailaura_page_heading('shop'); }
else { ?>
<header class="page-heading"><p class="eyebrow">THE NAILAURA COLLECTION</p><h1><?php woocommerce_page_title(); ?></h1><p class="intro">Find a little something that feels like you.</p></header>
<?php } ?>
<section class="wrap shop-layout woocommerce">
<div class="shop-toolbar">
<form class="search-field" method="get" action="<?php echo esc_url(home_url('/')); ?>">
<?php echo nailaura_icon('search'); ?><input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Find a design, colour or mood…" aria-label="Search designs"><input type="hidden" name="post_type" value="product"><button type="submit" class="search-submit">Search</button>
</form>
<div class="sort-field"><span>Sort by</span><?php woocommerce_catalog_ordering(); ?></div>
</div>
<nav class="filter-list" aria-label="Filter by collection">
<a href="<?php echo esc_url(nailaura_design_shop_url()); ?>" <?php if(is_shop()&&!is_search()) echo 'aria-current="page"'; ?>>All designs</a>
<?php foreach(array('french-tips'=>'French tips','minimal-nude'=>'Everyday neutrals','floral-artistic'=>'Artisan details','glitter-glam'=>'Glitter & glam','bridal-occasion'=>'Bridal') as $slug=>$label) {
    $term=get_term_by('slug',$slug,'product_cat'); if(!$term) continue;
    $url=get_term_link($term); if(is_wp_error($url)) continue;
    echo '<a href="'.esc_url($url).'"'.(is_product_category($slug)?' aria-current="page"':'').'>'.esc_html($label).'</a>';
} ?>
</nav>
<?php woocommerce_output_all_notices(); woocommerce_taxonomy_archive_description();
if (woocommerce_product_loop()) {
    echo '<div class="results-toolbar">'; woocommerce_result_count();
    if (!is_shop() || is_search()) echo '<a class="reset-filters" href="'.esc_url(nailaura_design_shop_url()).'">Clear filters ×</a>';
    echo '</div>';
    // Keep extension hooks, without rendering the toolbar twice.
    remove_action('woocommerce_before_shop_loop','woocommerce_result_count',20);
    remove_action('woocommerce_before_shop_loop','woocommerce_catalog_ordering',30);
    remove_action('woocommerce_before_shop_loop','woocommerce_output_all_notices',10);
    do_action('woocommerce_before_shop_loop');
    woocommerce_product_loop_start();
    while(have_posts()) { the_post(); do_action('woocommerce_shop_loop'); wc_get_template_part('content','product'); }
    woocommerce_product_loop_end(); do_action('woocommerce_after_shop_loop');
} else { ?>
<div class="empty-state"><span aria-hidden="true">✧</span><h2>A little more exploring?</h2><p>No designs match that search. Try another colour or clear your filters.</p><a class="button secondary" href="<?php echo esc_url(nailaura_design_shop_url()); ?>">Explore the collection ↗</a></div>
<?php } ?>
<p class="image-note">Colours and details of the final handcrafted set may vary.</p>
</section>
