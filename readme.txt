=== Shivang Manual Customer Creator for WooCommerce ===
Contributors: shivangrathod
Tags: woocommerce, customers, offline sales
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create standard WooCommerce customers manually, including customers without a real email address.

== Description ==
Add customers from Users > Add Customer or the New > Customer toolbar shortcut. Enter customer details, optionally generate a username and email, and copy billing to shipping. No separate customer database or external service is used.

Username and email previews update as names are entered. Generated emails use the website hostname (without www), with example.invalid as a fallback for invalid hosts. Configure mail routing to prevent delivery to placeholder addresses. Generated accounts have random passwords. Account notifications are optional and not sent by this plugin for generated addresses. The plugin blocks WordPress mail containing reserved .invalid addresses and recognized offline placeholders while active; external mail services may bypass this protection. Billing email is left blank for generated accounts. Duplicate phone checks match exact stored billing phone values only. Verify identity before linking accounts or changing email addresses.

This is an independent plugin and is not affiliated with WooCommerce.

== Installation ==
1. Install and activate WooCommerce.
2. If you installed the previous Manual Customer Creator build, deactivate it before installing this renamed build. Existing customer accounts are retained.
3. Upload the plugin ZIP via Plugins > Add New > Upload Plugin.
4. Activate and open Users > Add Customer as an administrator with customer creation permissions.

== Frequently Asked Questions ==
= Does this require a theme or WPCode? =
No.
= Are customers deleted when the plugin is removed? =
No. Standard user accounts and their metadata remain.
= Does it send data externally? =
No external service is called by this plugin. Optional account notifications use WordPress mail. Other installed plugins may react to user creation.

== Changelog ==
= 1.0.1 =
* Renamed to Shivang Manual Customer Creator for WooCommerce and aligned the translation text domain with the proposed directory slug.

= 1.0.0 =
* Initial manual customer creation workflow.
