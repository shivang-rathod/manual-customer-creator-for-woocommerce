from pathlib import Path
import re

root = Path(__file__).resolve().parents[1]
name = 'Shivang Manual Customer Creator for WooCommerce'
slug = 'shivang-manual-customer-creator'
entry = (root / 'manual-customer-creator.php').read_text()
readme = (root / 'readme.txt').read_text()
assert f'Plugin Name: {name}\n' in entry, 'Plugin header has the wrong directory name'
assert f'=== {name} ===\n' in readme, 'WordPress readme has the wrong directory name'
assert f'Text Domain: {slug}\n' in entry, 'Plugin header has the wrong text domain'
assert f'# {name}\n' in (root / 'README.md').read_text(), 'GitHub README title differs'
assert 'not affiliated with WooCommerce' in readme, 'WordPress readme needs independence disclosure'
version = re.search(r'^ \* Version: (\S+)$', entry, re.M).group(1)
assert f'Stable tag: {version}\n' in readme, 'Stable tag does not match the plugin version'
for path in [root / 'admin/form.php', root / 'includes/class-admin.php']:
    content = path.read_text()
    assert f"'{slug}'" in content, f'Missing translation domain: {path.name}'
    assert "'manual-customer-creator-for-woocommerce'" not in content, f'Stale translation domain: {path.name}'
    for domain in re.findall(r"(?:__|esc_html__|esc_html_e)\(\s*'[^']*'\s*,\s*'([^']+)'", content):
        assert domain == slug, f'Translation domain mismatch: {path.name}: {domain}'
print('Directory metadata checks passed.')
