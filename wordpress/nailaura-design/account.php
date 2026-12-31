<?php
defined('ABSPATH') || exit;

function nailaura_contact_links() {
    echo '<a href="mailto:sharmaabha0913@gmail.com">sharmaabha0913@gmail.com</a><a href="tel:+918423040913">+91 84230 40913</a>';
}

function nailaura_account_heading() {
    $headings=array(
        'orders'=>array('YOUR NAILAURA JOURNEY','Your lovely <em>little orders.</em>','Follow your orders and revisit your favourite sets.'),
        'view-order'=>array('EVERY LITTLE DETAIL','Your order, <em>all together.</em>','Order status, chosen designs and delivery details.'),
        'downloads'=>array('YOURS TO KEEP','Your little <em>collection.</em>','Find the downloads available with your orders.'),
        'edit-address'=>array('A PLACE FOR YOUR AURA','The details that <em>bring us closer.</em>','Manage your billing and delivery addresses.'),
        'edit-account'=>array('PERSONAL TO YOU','Your details. <em>Your space.</em>','Keep your name, email and password up to date.'),
        'payment-methods'=>array('THE FINISHING DETAILS','A little more <em>convenience.</em>','Manage payment methods saved to your account.'),
        'add-payment-method'=>array('THE FINISHING DETAILS','Your next <em>little detail.</em>','Add a payment method using the available secure payment provider.'),
        'lost-password'=>array('LET’S GET YOU BACK','A fresh start, <em>just for you.</em>','Follow the steps below to reset your password.')
    );
    foreach($headings as $endpoint=>$heading) if(function_exists('is_wc_endpoint_url') && is_wc_endpoint_url($endpoint)) return $heading;
    if(!is_user_logged_in()) return array('YOUR OWN LITTLE CORNER','Welcome <em>back.</em>','Sign in to see your orders and care for the details.');
    return array('YOUR OWN LITTLE CORNER','A little space <em>for you.</em>','Your orders, addresses and account details, all in one place.');
}

add_filter('body_class',function($classes){
    if(function_exists('is_account_page') && is_account_page() && is_user_logged_in()) $classes[]='nailaura-account-authenticated';
    return $classes;
});
add_action('woocommerce_account_dashboard',function(){
    $items=array(
        array(wc_get_account_endpoint_url('orders'),'Your orders','Track an order or revisit a favourite set.'),
        array(wc_get_account_endpoint_url('edit-address'),'Your addresses','Keep billing and delivery details in one place.'),
        array(wc_get_account_endpoint_url('edit-account'),'Your details','Update your profile and password.'),
        array(nailaura_design_page_url('wishlist'),'Your love list','Return to designs saved in this browser.')
    );
    echo '<div class="account-quick-links">';
    foreach($items as $item) if($item[0]) echo '<a class="account-quick-link" href="'.esc_url($item[0]).'"><h2>'.esc_html($item[1]).'</h2><p>'.esc_html($item[2]).'</p><span aria-hidden="true">↗</span></a>';
    echo '</div>';
});
function nailaura_account_support(){
    echo '<aside class="account-support"><div><p class="eyebrow">A LITTLE HELP, FROM ABHA</p><h2>Let’s talk <em>little details.</em></h2></div><div class="contact-details">';
    nailaura_contact_links(); echo '</div></aside>';
}
add_action('woocommerce_account_content','nailaura_account_support',99);
add_action('woocommerce_after_customer_login_form','nailaura_account_support');
add_action('woocommerce_after_lost_password_form','nailaura_account_support');
add_action('woocommerce_after_reset_password_form','nailaura_account_support');

add_shortcode('nailaura_contact',function(){
    ob_start(); ?>
    <header class="page-heading"><p class="eyebrow">LET’S TALK NAILS</p><h1>A little hello.<br><em>A beautiful beginning.</em></h1><p class="intro">Questions about a design, sizing or a special occasion? We’re here for the little details.</p></header>
    <section class="wrap contact-layout">
        <div><p class="eyebrow">FROM ABHA, WITH LOVE</p><h2>Let’s find<br><em>your little favourite.</em></h2><p>For sizing help or a question about your order, email or call the studio. If you’re asking about an order, include your order number.</p>
            <a class="contact-link" href="<?php echo esc_url(nailaura_design_page_url('size-guide')); ?>">Help finding your size <span>↗</span></a>
            <a class="contact-link" href="<?php echo esc_url(nailaura_design_page_url('nail-care')); ?>">Application &amp; care <span>↗</span></a>
            <a class="contact-link" href="<?php echo esc_url(nailaura_design_page_url('faqs')); ?>">Common questions <span>↗</span></a>
        </div>
        <div class="panel studio-contact"><p class="eyebrow">CONTACT THE STUDIO</p><h2>Your note <em>to Abha.</em></h2>
            <div class="studio-contact-item"><span>Email us</span><a href="mailto:sharmaabha0913@gmail.com">sharmaabha0913@gmail.com <span aria-hidden="true">↗</span></a></div>
            <div class="studio-contact-item"><span>Give us a call</span><a href="tel:+918423040913">+91 84230 40913 <span aria-hidden="true">↗</span></a></div>
            <a class="button" href="mailto:sharmaabha0913@gmail.com">Write to Abha ↗</a>
        </div>
    </section>
    <?php return ob_get_clean();
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('nailaura-account',nailaura_design_asset('css/account.css'),array('nailaura-woocommerce'),filemtime(NAILAURA_DESIGN_DIR.'assets/css/account.css'));
},103);
