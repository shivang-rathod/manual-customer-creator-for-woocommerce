<?php
/** Administrative customer creation. @package ManualCustomerCreator */
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class SRMCC_Admin {
	public static function init() {
		if ( ! class_exists( 'WooCommerce' ) ) { return; }
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_bar_menu', array( __CLASS__, 'toolbar' ), 90 );
		add_filter( 'pre_wp_mail', array( __CLASS__, 'protect_mail' ), 10, 2 );
	}
	public static function domain() {
		$host = preg_replace( '/^www\./i', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		return is_email( 'test@' . $host ) ? strtolower( $host ) : 'example.invalid';
	}
	public static function assets( $hook ) {
		if ( 'users_page_manual-customer-creator' !== $hook ) { return; }
		wp_enqueue_script( 'srmcc-form', plugins_url( 'admin/form.js', dirname( __DIR__ ) . '/manual-customer-creator.php' ), array(), '1.0.0', true );
		wp_localize_script( 'srmcc-form', 'srmccForm', array( 'domain' => self::domain() ) );
	}
	private static function allowed() {
		return current_user_can( 'create_users' ) && current_user_can( 'manage_woocommerce' ) && in_array( 'customer', array_keys( get_editable_roles() ), true );
	}
	public static function menu() {
		add_users_page( __( 'Add Customer', 'manual-customer-creator-for-woocommerce' ), __( 'Add Customer', 'manual-customer-creator-for-woocommerce' ), 'create_users', 'manual-customer-creator', array( __CLASS__, 'page' ) );
	}
	public static function toolbar( $bar ) {
		if ( ! current_user_can( 'create_users' ) || ! current_user_can( 'manage_woocommerce' ) ) { return; }
		$bar->add_node( array( 'id' => 'srmcc-new', 'parent' => 'new-content', 'title' => __( 'Customer', 'manual-customer-creator-for-woocommerce' ), 'href' => admin_url( 'users.php?page=manual-customer-creator' ) ) );
	}
	public static function protect_mail( $result, $atts ) {
		// Fail closed for messages containing a reserved placeholder recipient.
		foreach ( array_merge( (array) ( $atts['to'] ?? array() ), (array) ( $atts['headers'] ?? array() ) ) as $recipient ) {
			if ( ! is_string( $recipient ) ) { continue; }
			if ( preg_match( '/@[^\s,;>]+\.invalid\b/i', $recipient ) ) { return false; }
			if ( preg_match_all( '/[a-z0-9._+\-]+-offline@[a-z0-9.\-]+/i', $recipient, $matches ) ) {
				foreach ( $matches[0] as $address ) {
					$user = get_user_by( 'email', $address );
					if ( $user && 0 === strcasecmp( (string) get_user_meta( $user->ID, '_srmcc_placeholder_email', true ), $address ) ) { return false; }
					if ( 0 === strcasecmp( substr( strrchr( $address, '@' ), 1 ), self::domain() ) ) { return false; }
				}
			}
		}
		return $result;
	}
	public static function page() {
		if ( ! self::allowed() ) { wp_die( esc_html__( 'You do not have permission to create customers.', 'manual-customer-creator-for-woocommerce' ) ); }
		$fields = array( 'first_name', 'last_name', 'phone', 'email', 'username', 'company', 'address_1', 'address_2', 'city', 'postcode', 'country', 'state' );
		$values = array_fill_keys( $fields, '' );
		$base = wc_get_base_location();
		$values['country'] = $base['country'];
		$values['state'] = $base['state'];
		$copy = true;
		$notify = false;
		$error = '';
		if ( isset( $_POST['srmcc_submit'] ) ) {
			check_admin_referer( 'srmcc_create', 'srmcc_nonce' );
			foreach ( $fields as $field ) {
				$values[ $field ] = isset( $_POST[ $field ] ) && is_string( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
			}
			$copy = isset( $_POST['srmcc_copy'] );
			$notify = isset( $_POST['srmcc_notify'] );
			$submitted = $values;
			foreach ( array( 'username', 'email' ) as $key ) {
				if ( isset( $_POST[ 'srmcc_auto_' . $key ] ) && '1' === $_POST[ 'srmcc_auto_' . $key ] ) { $submitted[ $key ] = ''; }
			}
			$result = self::create( $submitted, $copy, $notify );
			if ( is_wp_error( $result ) ) { $error = $result->get_error_message(); }
			else {
				$values = array_fill_keys( $fields, '' );
				$values['country'] = $base['country'];
				$values['state'] = $base['state'];
				$created = $result;
			}
		}
		require dirname( __DIR__ ) . '/admin/form.php';
	}
	private static function create( $v, $copy, $notify ) {
		if ( '' === $v['first_name'] ) { return new WP_Error( 'name', __( 'Enter a first name.', 'manual-customer-creator-for-woocommerce' ) ); }
		$digits = preg_replace( '/\D/', '', $v['phone'] );
		if ( $v['phone'] && ( strlen( $digits ) < 7 || strlen( $digits ) > 15 ) ) { return new WP_Error( 'phone', __( 'Enter a valid phone number.', 'manual-customer-creator-for-woocommerce' ) ); }
		if ( $digits ) {
			// Exact phone lookup only on customer creation. Core user metadata is the canonical storage.
			// Limit to one ID, without counting or sorting the matching users.
			$matches = get_users( array(
				'fields'      => 'ID',
				'number'      => 1,
				'count_total' => false,
				'orderby'     => 'none',
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required to check the native WooCommerce billing phone field.
				'meta_key'    => 'billing_phone',
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Exact match, limited to one ID on manual submission only.
				'meta_value'  => $v['phone'],
			) );
			if ( $matches ) { return new WP_Error( 'duplicate', __( 'A user already has this exact billing phone number. Check existing customers.', 'manual-customer-creator-for-woocommerce' ) ); }
		}
		$stem = strtolower( preg_replace( '/[^a-zA-Z0-9]/', '', remove_accents( $v['first_name'] . $v['last_name'] ) ) );
		$stem = substr( $stem ?: 'customer', 0, 40 );
		$user = $v['username'];
		if ( '' === $user ) {
			$user = $stem;
			for ( $i = 2; username_exists( $user ); ++$i ) { $user = $stem . $i; }
		} elseif ( ! validate_username( $user ) || strlen( $user ) > 60 || username_exists( $user ) ) { return new WP_Error( 'username', __( 'Choose a valid, unused username.', 'manual-customer-creator-for-woocommerce' ) ); }
		$email = $v['email'];
		 $placeholder = '' === $email || (bool) preg_match( '/-offline@' . preg_quote( self::domain(), '/' ) . '$/i', $email );
		if ( '' === $email ) {
			$domain = self::domain();
			$local = substr( preg_replace( '/[^a-z0-9]/i', '', $user ), 0, 40 ) ?: $stem;
			$email = $local . '-offline@' . $domain;
			for ( $i = 2; email_exists( $email ); ++$i ) { $email = $local . $i . '-offline@' . $domain; }
		}
		if ( ! is_email( $email ) || email_exists( $email ) ) { return new WP_Error( 'email', __( 'Enter a valid, unused email address.', 'manual-customer-creator-for-woocommerce' ) ); }
		$countries = WC()->countries->get_countries();
		if ( ! isset( $countries[ $v['country'] ] ) ) { return new WP_Error( 'country', __( 'Select a valid country.', 'manual-customer-creator-for-woocommerce' ) ); }
		$states = WC()->countries->get_states( $v['country'] );
		if ( $v['state'] && is_array( $states ) && $states && ! isset( $states[ $v['state'] ] ) ) { return new WP_Error( 'state', __( 'Enter the correct state code for the selected country.', 'manual-customer-creator-for-woocommerce' ) ); }
		$id = wp_insert_user( array( 'user_login' => $user, 'user_email' => $email, 'user_pass' => wp_generate_password( 32, true, true ), 'first_name' => $v['first_name'], 'last_name' => $v['last_name'], 'display_name' => trim( $v['first_name'] . ' ' . $v['last_name'] ), 'role' => 'customer' ) );
		if ( is_wp_error( $id ) ) { return $id; }
		update_user_meta( $id, '_srmcc_manual_customer', 'yes' );
		if ( $placeholder ) { update_user_meta( $id, '_srmcc_placeholder_email', $email ); }
		try {
			$customer = new WC_Customer( $id );
			foreach ( array( 'first_name', 'last_name', 'company', 'address_1', 'address_2', 'city', 'postcode', 'country', 'state', 'phone' ) as $key ) {
				$customer->{'set_billing_' . $key}( $v[ $key ] );
				if ( $copy && 'phone' !== $key ) { $customer->{'set_shipping_' . $key}( $v[ $key ] ); }
			}
			$customer->set_billing_email( $placeholder ? '' : $email );
			$customer->save();
		} catch ( Exception $e ) { return new WP_Error( 'save', __( 'The account was created, but address saving failed. Edit the customer in Users before retrying.', 'manual-customer-creator-for-woocommerce' ) ); }
		if ( $notify && ! $placeholder ) { wp_new_user_notification( $id, null, 'user' ); }
		return $id;
	}
}
