<?php
/**
 * Plugin Name: CAC Account Creation
 * Description: Restrict new accounts to authorized administrators.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'pre_option_users_can_register', '__return_zero', PHP_INT_MAX );
add_filter( 'pre_option_woocommerce_enable_myaccount_registration', 'cac_registration_disabled', PHP_INT_MAX );
add_filter( 'pre_option_woocommerce_enable_signup_and_login_from_checkout', 'cac_registration_disabled', PHP_INT_MAX );

function cac_registration_disabled() {
    return 'no';
}

// Also cover plugins that call wp_insert_user() without checking registration settings.
add_filter( 'wp_pre_insert_user_data', function ( $data, $update ) {
    if ( $update ) {
        return $data;
    }

    $actor = wp_get_current_user();
    if ( $actor->exists() && in_array( 'administrator', $actor->roles, true ) && current_user_can( 'create_users' ) ) {
        return $data;
    }

    wp_die( 'Only authorized administrators can create accounts.', 'Account creation disabled', array( 'response' => 403 ) );
}, PHP_INT_MAX, 2 );
