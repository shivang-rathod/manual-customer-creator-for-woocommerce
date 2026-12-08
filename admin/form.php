<?php
/** Customer form. @package ManualCustomerCreator */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="wrap">
<h1><?php esc_html_e( 'Add Customer', 'shivang-customer-desk-for-woocommerce' ); ?></h1>
<p><?php esc_html_e( 'Create a standard WooCommerce customer. Username and email are generated automatically from the customer name. You may edit either field.', 'shivang-customer-desk-for-woocommerce' ); ?></p>
<?php if ( $error ) : ?><div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div><?php endif; ?>
<?php if ( isset( $created ) ) : ?><div class="notice notice-success"><p><?php esc_html_e( 'Customer created.', 'shivang-customer-desk-for-woocommerce' ); ?> <a href="<?php echo esc_url( get_edit_user_link( $created ) ); ?>"><?php esc_html_e( 'Edit customer', 'shivang-customer-desk-for-woocommerce' ); ?></a> | <a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-orders&action=new' ) ); ?>"><?php esc_html_e( 'Start an order (select customer manually)', 'shivang-customer-desk-for-woocommerce' ); ?></a></p></div><?php endif; ?>
<form method="post" action="<?php echo esc_url( admin_url( 'users.php?page=manual-customer-creator' ) ); ?>">
<?php wp_nonce_field( 'srmcc_create', 'srmcc_nonce' ); ?>
<table class="form-table" role="presentation">
<?php
$labels = array( 'first_name' => __( 'First name (required)', 'shivang-customer-desk-for-woocommerce' ), 'last_name' => __( 'Last name', 'shivang-customer-desk-for-woocommerce' ), 'phone' => __( 'Phone', 'shivang-customer-desk-for-woocommerce' ), 'username' => __( 'Username (optional)', 'shivang-customer-desk-for-woocommerce' ), 'email' => __( 'Email (optional)', 'shivang-customer-desk-for-woocommerce' ), 'company' => __( 'Company', 'shivang-customer-desk-for-woocommerce' ), 'address_1' => __( 'Address line 1', 'shivang-customer-desk-for-woocommerce' ), 'address_2' => __( 'Address line 2', 'shivang-customer-desk-for-woocommerce' ), 'city' => __( 'City', 'shivang-customer-desk-for-woocommerce' ), 'postcode' => __( 'Postal code', 'shivang-customer-desk-for-woocommerce' ), 'country' => __( 'Country', 'shivang-customer-desk-for-woocommerce' ), 'state' => __( 'State / region code', 'shivang-customer-desk-for-woocommerce' ) );
foreach ( $labels as $key => $label ) : ?>
<tr><th scope="row"><label for="srmcc-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td>
<?php if ( 'country' === $key ) : ?>
<select name="country" id="srmcc-country"><?php foreach ( WC()->countries->get_countries() as $code => $name ) : ?><option value="<?php echo esc_attr( $code ); ?>" <?php selected( $values['country'], $code ); ?>><?php echo esc_html( $name ); ?></option><?php endforeach; ?></select>
<?php else : ?>
<input class="regular-text" id="srmcc-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( 'email' === $key ? 'email' : ( 'phone' === $key ? 'tel' : 'text' ) ); ?>" value="<?php echo esc_attr( $values[ $key ] ); ?>" <?php if ( 'first_name' === $key ) { echo 'required'; } ?> />
<?php if ( 'state' === $key ) : ?><p class="description"><?php esc_html_e( 'Use the WooCommerce state code, for example GJ for Gujarat. Leave blank if unknown.', 'shivang-customer-desk-for-woocommerce' ); ?></p><?php endif; ?>
<?php endif; ?></td></tr>
<?php endforeach; ?>
<tr><th scope="row"><?php esc_html_e( 'Options', 'shivang-customer-desk-for-woocommerce' ); ?></th><td>
<label><input type="checkbox" name="srmcc_copy" <?php checked( $copy ); ?> /> <?php esc_html_e( 'Copy billing address to shipping', 'shivang-customer-desk-for-woocommerce' ); ?></label><br />
<label><input type="checkbox" name="srmcc_notify" <?php checked( $notify ); ?> /> <?php esc_html_e( 'Send account notification (real email only)', 'shivang-customer-desk-for-woocommerce' ); ?></label><br />
<p class="description"><?php esc_html_e( 'Generated email addresses use your website domain. Ensure these addresses cannot receive mail through catch-all or external mail services.', 'shivang-customer-desk-for-woocommerce' ); ?></p>
<input type="hidden" name="srmcc_auto_username" id="srmcc-auto-username" value="0" />
<input type="hidden" name="srmcc_auto_email" id="srmcc-auto-email" value="0" />
</td></tr></table>
<?php submit_button( __( 'Create Customer', 'shivang-customer-desk-for-woocommerce' ), 'primary', 'srmcc_submit' ); ?>
</form></div>
