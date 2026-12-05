<?php
/** Customer form. @package ManualCustomerCreator */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="wrap">
<h1><?php esc_html_e( 'Add Customer', 'manual-customer-creator-for-woocommerce' ); ?></h1>
<p><?php esc_html_e( 'Create a standard WooCommerce customer. Username and email are generated automatically from the customer name. You may edit either field.', 'manual-customer-creator-for-woocommerce' ); ?></p>
<?php if ( $error ) : ?><div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div><?php endif; ?>
<?php if ( isset( $created ) ) : ?><div class="notice notice-success"><p><?php esc_html_e( 'Customer created.', 'manual-customer-creator-for-woocommerce' ); ?> <a href="<?php echo esc_url( get_edit_user_link( $created ) ); ?>"><?php esc_html_e( 'Edit customer', 'manual-customer-creator-for-woocommerce' ); ?></a> | <a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-orders&action=new' ) ); ?>"><?php esc_html_e( 'Start an order (select customer manually)', 'manual-customer-creator-for-woocommerce' ); ?></a></p></div><?php endif; ?>
<form method="post" action="<?php echo esc_url( admin_url( 'users.php?page=manual-customer-creator' ) ); ?>">
<?php wp_nonce_field( 'srmcc_create', 'srmcc_nonce' ); ?>
<table class="form-table" role="presentation">
<?php
$labels = array( 'first_name' => __( 'First name (required)', 'manual-customer-creator-for-woocommerce' ), 'last_name' => __( 'Last name', 'manual-customer-creator-for-woocommerce' ), 'phone' => __( 'Phone', 'manual-customer-creator-for-woocommerce' ), 'username' => __( 'Username (optional)', 'manual-customer-creator-for-woocommerce' ), 'email' => __( 'Email (optional)', 'manual-customer-creator-for-woocommerce' ), 'company' => __( 'Company', 'manual-customer-creator-for-woocommerce' ), 'address_1' => __( 'Address line 1', 'manual-customer-creator-for-woocommerce' ), 'address_2' => __( 'Address line 2', 'manual-customer-creator-for-woocommerce' ), 'city' => __( 'City', 'manual-customer-creator-for-woocommerce' ), 'postcode' => __( 'Postal code', 'manual-customer-creator-for-woocommerce' ), 'country' => __( 'Country', 'manual-customer-creator-for-woocommerce' ), 'state' => __( 'State / region code', 'manual-customer-creator-for-woocommerce' ) );
foreach ( $labels as $key => $label ) : ?>
<tr><th scope="row"><label for="srmcc-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td>
<?php if ( 'country' === $key ) : ?>
<select name="country" id="srmcc-country"><?php foreach ( WC()->countries->get_countries() as $code => $name ) : ?><option value="<?php echo esc_attr( $code ); ?>" <?php selected( $values['country'], $code ); ?>><?php echo esc_html( $name ); ?></option><?php endforeach; ?></select>
<?php else : ?>
<input class="regular-text" id="srmcc-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( 'email' === $key ? 'email' : ( 'phone' === $key ? 'tel' : 'text' ) ); ?>" value="<?php echo esc_attr( $values[ $key ] ); ?>" <?php if ( 'first_name' === $key ) { echo 'required'; } ?> />
<?php if ( 'state' === $key ) : ?><p class="description"><?php esc_html_e( 'Use the WooCommerce state code, for example GJ for Gujarat. Leave blank if unknown.', 'manual-customer-creator-for-woocommerce' ); ?></p><?php endif; ?>
<?php endif; ?></td></tr>
<?php endforeach; ?>
<tr><th scope="row"><?php esc_html_e( 'Options', 'manual-customer-creator-for-woocommerce' ); ?></th><td>
<label><input type="checkbox" name="srmcc_copy" <?php checked( $copy ); ?> /> <?php esc_html_e( 'Copy billing address to shipping', 'manual-customer-creator-for-woocommerce' ); ?></label><br />
<label><input type="checkbox" name="srmcc_notify" <?php checked( $notify ); ?> /> <?php esc_html_e( 'Send account notification (real email only)', 'manual-customer-creator-for-woocommerce' ); ?></label><br />
<p class="description"><?php esc_html_e( 'Generated email addresses use your website domain. Ensure these addresses cannot receive mail through catch-all or external mail services.', 'manual-customer-creator-for-woocommerce' ); ?></p>
<input type="hidden" name="srmcc_auto_username" id="srmcc-auto-username" value="0" />
<input type="hidden" name="srmcc_auto_email" id="srmcc-auto-email" value="0" />
</td></tr></table>
<?php submit_button( __( 'Create Customer', 'manual-customer-creator-for-woocommerce' ), 'primary', 'srmcc_submit' ); ?>
</form></div>
