# Contributing

For bugs or feature requests, open a GitHub issue. Include the WordPress, WooCommerce, PHP, and plugin versions. Describe the expected and actual behavior with fictional customer details. Use the [security policy](SECURITY.md) for security issues.

## Pull requests

1. Fork the repository and create a branch from `main`.
2. Keep the change focused and explain how you tested it.
3. Check JavaScript with `node --check admin/form.js` and each PHP file with `find . -name '*.php' -exec php -l {} \;`.
4. Run WordPress Plugin Check when changing plugin behavior or packaging.
5. Open a pull request and link the related issue, if there is one.

On a staging WordPress/WooCommerce site, verify that an authorized administrator can create a standard customer, copy billing to shipping, and select the customer when creating an order. Check that the placeholder email path does not send an account notification. Use fake names, addresses, and test mailboxes only. Do not attach database exports, logs with personal data, or live credentials.
