# Shivang Manual Customer Creator for WooCommerce

Create WooCommerce customer accounts manually from WordPress admin, even when a customer does not have an email address. Use it to record customers from in-store purchases, phone orders, or WhatsApp sales without sending them through online checkout.

## Features

- Add a standard WooCommerce customer from **Users → Add Customer** or **New → Customer** in the admin toolbar.
- Enter a name, phone number, and billing details. Copy the billing address to shipping if needed.
- Generate a username and placeholder email automatically, or enter your own.
- Check for an existing customer with the same exact billing phone number.
- Optionally send an account notification when you enter a real email address.

The plugin creates standard WordPress user accounts with the WooCommerce customer role. It does not maintain a separate database or import customers in bulk. Creating a customer does not create an order.

## Requirements

- WordPress 6.5 or newer
- PHP 7.4 or newer
- WooCommerce installed and active
- Permission to create users and manage WooCommerce

Test on a staging copy of your store before deploying to production.

## Install from ZIP

1. Use the installable plugin ZIP supplied with your version. For published builds, see [Releases](../../releases) and choose the plugin asset, not GitHub's automatically generated **Source code** archive.
2. In WordPress admin, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Select the ZIP, install it, and activate the plugin.
4. Go to **Users → Add Customer**, enter the customer's details, and select **Create Customer**.

**Upgrading from the old name?** Deactivate the previous Manual Customer Creator build before activating this one. The new ZIP uses a different plugin folder, so WordPress treats it as a separate installation. Customer accounts and their saved details remain.

## How placeholder email works

If you leave the email field blank or keep the generated preview, the plugin uses an address like `customer-offline@example.com`, based on your store's hostname. It leaves the customer's WooCommerce billing email blank and does not send a new-account notification for that address.

**Before using placeholder addresses, configure your email service so those addresses cannot receive messages, including via catch-all routing.** The plugin's WordPress mail safeguard applies only while the plugin is active and does not cover external email services. Verify the customer's identity before replacing a placeholder with a real email.

## FAQ

**Do I need WPCode or a particular theme?** No. This is a standalone WordPress plugin that requires WooCommerce.

**Does the phone check normalize formatting?** No. It matches the stored billing phone number exactly, so two differently formatted numbers may not match.

**What happens if I deactivate or remove it?** The customer accounts and their saved metadata remain. The plugin does not send telemetry or call an external service.

## Project links

- [Changelog](CHANGELOG.md)
- [Contribution and testing guide](CONTRIBUTING.md)
- [Security reporting](SECURITY.md)
- [WordPress plugin readme](readme.txt)

Created by Shivang Rathod. Licensed under [GPL-2.0-or-later](LICENSE). This is an independent plugin and is not affiliated with WooCommerce.
