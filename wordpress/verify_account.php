<?php
// Read-only template checks. No accounts, addresses, orders or tokens are changed.
if (!defined('WP_CLI') || !WP_CLI) exit;
$users=get_users(array('number'=>1,'fields'=>'ID'));
if (!$users) WP_CLI::error('A local user is needed for read-only account rendering.');
$original_user=get_current_user_id(); wp_set_current_user($users[0]);
global $wp;
$original_query=$wp->query_vars;
$cases=array(
    'dashboard'=>array('','account-quick-links'),
    'orders'=>array('','woocommerce-MyAccount-content'),
    'downloads'=>array('','woocommerce-MyAccount-content'),
    'edit-address'=>array('','woocommerce-Address'),
    'billing-address'=>array('billing','name="billing_first_name"'),
    'shipping-address'=>array('shipping','name="shipping_first_name"'),
    'edit-account'=>array('','name="account_email"'),
    'payment-methods'=>array('','woocommerce-MyAccount-content'),
    'add-payment-method'=>array('','woocommerce-MyAccount-content'),
    'view-order'=>array('999999999','woocommerce-MyAccount-content')
);
$checks=array();
foreach($cases as $endpoint=>$case){
    $key=in_array($endpoint,array('billing-address','shipping-address'),true)?'edit-address':$endpoint;
    $wp->query_vars=$key==='dashboard'?array():array($key=>$case[0]);
    ob_start(); wc_get_template('myaccount/my-account.php'); $html=ob_get_clean();
    if (strpos($html,$case[1])===false || strpos($html,'account-support')===false || strpos($html,'Fatal error')!==false) WP_CLI::error('Account template failed: '.$endpoint);
    if (strpos($html,'mailto:sharmaabha0913@gmail.com')===false || strpos($html,'tel:+918423040913')===false) WP_CLI::error('Missing support contacts: '.$endpoint);
    if (in_array($endpoint,array('billing-address','shipping-address','edit-account'),true) && strpos($html,'nonce')===false) WP_CLI::error('Native form nonce missing: '.$endpoint);
    $heading=nailaura_account_heading();
    if(count($heading)!==3) WP_CLI::error('Account heading missing: '.$endpoint);
    $checks[]=$endpoint;
}
$wp->query_vars=$original_query;wp_set_current_user($original_user);
echo wp_json_encode(array('passed'=>count($checks),'templates'=>$checks,'mutations'=>0));
