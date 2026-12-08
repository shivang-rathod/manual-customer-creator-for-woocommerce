<?php
/**
 * Plugin Name: Shivang Customer Desk for WooCommerce
 * Description: Create WooCommerce customers manually, with optional email and billing and shipping details.
 * Version: 1.0.1
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: Shivang Rathod
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shivang-customer-desk-for-woocommerce
 * @package ManualCustomerCreator
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/includes/class-admin.php';
add_action( 'plugins_loaded', array( 'SRMCC_Admin', 'init' ) );
