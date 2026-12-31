<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="announcement">A little art. A little you. <span>✦</span> NailAura by Abha</div>
<header class="site-header"><div class="header-inner">
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="NailAura by Abha home"><img src="<?php echo esc_url(nailaura_design_asset('images/brand-logo.webp')); ?>" alt="" width="60" height="60"><span>NailAura<small>BY ABHA</small></span></a>
<nav class="desktop-nav" aria-label="Main navigation"><?php nailaura_design_nav(); ?></nav>
<div class="header-actions">
<?php if (class_exists('WooCommerce')) : ?>
<a class="icon-button" href="<?php echo esc_url(add_query_arg('search','1',nailaura_design_shop_url())); ?>" aria-label="Search designs"><?php echo nailaura_icon('search'); ?></a>
<?php $wishlist_url=nailaura_design_page_url('wishlist'); if($wishlist_url): ?><a class="icon-button" href="<?php echo esc_url($wishlist_url); ?>" aria-label="Saved designs"><?php echo nailaura_icon('heart'); ?><span class="count" data-wishlist-count hidden></span></a><?php endif; ?>
<?php echo nailaura_design_cart_link(); // Escaped in the helper. ?>
<?php endif; ?>
<button class="icon-button menu-toggle" aria-label="Open navigation" aria-expanded="false" aria-controls="mobile-nav"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
</div></div><nav id="mobile-nav" class="mobile-nav" aria-label="Mobile navigation" hidden><?php nailaura_design_nav(); ?></nav></header>
<main id="main">
<?php
if (is_front_page() && !is_paged()) {
    require NAILAURA_DESIGN_DIR . 'templates/home.php';
} elseif (function_exists('is_woocommerce') && (is_woocommerce() || (is_search() && get_query_var('post_type') === 'product'))) {
    if (is_singular('product')) {
        echo '<section class="wrap commerce-section product-section woocommerce">';
        woocommerce_breadcrumb(array('delimiter'=>'<span>/</span>','wrap_before'=>'<nav class="breadcrumb" aria-label="Breadcrumb">','wrap_after'=>'</nav>'));
        woocommerce_content();
        echo '</section>';
    } else { require NAILAURA_DESIGN_DIR . 'templates/catalog.php'; }
} elseif (is_404()) {
    echo '<section class="closing wrap"><p class="eyebrow">404 / A LITTLE DETOUR</p><h1>This page has <em>slipped away.</em></h1><p>Let’s find you something beautiful instead.</p><a class="button" href="' . esc_url(nailaura_design_shop_url()) . '">Explore the collection</a></section>';
} elseif (have_posts()) {
    while (have_posts()) {
        the_post();
        $editorial = is_page() && (has_shortcode(get_the_content(), 'nailaura_information') || has_shortcode(get_the_content(), 'nailaura_wishlist') || has_shortcode(get_the_content(), 'nailaura_contact'));
        if (!$editorial) {
            $kind=function_exists('is_cart') && is_cart() ? 'cart' : (function_exists('is_checkout') && is_checkout() ? 'checkout' : (function_exists('is_account_page') && is_account_page() ? 'account' : ''));
            if ($kind) nailaura_page_heading($kind);
            else echo '<header class="page-heading"><p class="eyebrow">NAILAURA BY ABHA</p><h1>' . esc_html(get_the_title()) . '</h1></header>';
            echo '<section class="wrap wp-page-content '.esc_attr($kind ? 'nailaura-'.$kind : '').'">';
        }
        the_content();
        wp_link_pages();
        if (!$editorial) echo '</section>';
        if (is_singular('post') && (comments_open() || get_comments_number())) comments_template();
    }
    if (!is_singular()) the_posts_pagination();
} else {
    echo '<section class="wrap closing"><h1>No results yet.</h1>'; get_search_form(); echo '</section>';
}
?>
</main>
<footer><div class="footer-grid wrap"><div class="footer-brand"><a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>">NailAura<span>by Abha</span></a><p>Your nails. Your aura. Your art.</p><p class="muted">Little works of art, made for<br>the way you express yourself.</p></div>
<?php foreach (array('Find your aura'=>array('shop'=>'The collection','about'=>'Our story','wishlist'=>'Your saved designs','my-account'=>'Your account'), 'A little guidance'=>array('size-guide'=>'Find your fit','nail-care'=>'Application & care','faqs'=>'Common questions','contact'=>'Contact')) as $heading=>$links) : ?>
<div><h3><?php echo esc_html($heading); ?></h3><?php foreach ($links as $slug=>$label) { $url=$slug==='shop'?nailaura_design_shop_url():nailaura_design_page_url($slug); if($url) echo '<a href="'.esc_url($url).'">'.esc_html($label).'</a>'; } ?></div>
<?php endforeach; ?><div><h3>Get in touch</h3><div class="contact-details"><?php nailaura_contact_links(); ?></div></div></div><div class="footer-bottom wrap"><span>© <?php echo esc_html(wp_date('Y')); ?> NailAura by Abha</span><span>Thoughtfully designed. Individually you. <b>✦</b></span></div></footer>
<div id="toast" class="toast" role="status" aria-live="polite"></div>
<?php wp_footer(); ?></body></html>
