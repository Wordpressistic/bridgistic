import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';

const read = (path) => readFileSync(new URL(`../../${path}`, import.meta.url), 'utf8');
const manifest = (path) => JSON.parse(read(path));

test('the legacy Claude listing describes the plugin it actually bundles', () => {
  const listing = manifest('.claude-plugin/marketplace.json');
  const entry = listing.plugins.find(({ name }) => name === 'bridgistic');
  assert.ok(entry);
  const plugin = manifest(`${entry.source}/.claude-plugin/plugin.json`);
  assert.equal(entry.version, plugin.version);
  const mcp = manifest(`${entry.source}/${plugin.mcpServers}`);
  assert.ok(mcp.mcpServers?.bridgistic || mcp.bridgistic, 'the bundled MCP entry is present');
});

test('install docs use the dedicated Claude Code marketplace', () => {
  for (const path of ['README.md', 'docs/CLAUDE_CODE.md', 'docs/INSTALL.md', 'plugins/bridgistic/README.md']) {
    const docs = read(path);
    assert.match(docs, /\/plugin marketplace add Wordpressistic\/bridgistic-claude-marketplace\s/);
    assert.match(docs, /\/plugin install bridgistic@bridgistic-marketplace\s/);
  }
});

test('current purchase promotion is subscription-only without disabling issued licenses', () => {
  const premium = read('wordpress-plugin/bridgistic/admin/views/premium.php');
  assert.match(premium, /New Bridgistic Pro subscriptions are monthly \(\$12\/month\)/);
  assert.doesNotMatch(premium, /yearly Bridgistic Pro subscription|\$99\/year/);
  assert.match(premium, /Existing yearly and lifetime licenses keep their current terms and entitlements/);
  assert.match(premium, /https:\/\/pay\.bridgistic\.app\//);
  assert.doesNotMatch(premium, /Lifetime Deal|BRG-LTD-XXXX|Paddle/i);
  assert.match(premium, /bridgistic_license_activate/);
  assert.match(premium, /bridgistic_license_validate/);
  assert.match(read('wordpress-plugin/bridgistic/includes/class-plan-limits.php'), /'lifetime'\s*=>/);
  for (const path of ['README.md', 'docs/FEATURE-MATRIX.md', 'docs/FREE_VS_PAID.md']) {
    const docs = read(path);
    assert.match(docs, /Stripe/);
    assert.doesNotMatch(docs, /Paddle|\$49\.99/);
  }
});

test('WordPress release versions agree without changing independent Claude package versions', () => {
  const base = 'wordpress-plugin/bridgistic';
  const version = /^\s*\* Version:\s*([0-9]+\.[0-9]+\.[0-9]+)\s*$/m.exec(read(`${base}/bridgistic.php`))?.[1];
  assert.ok(version, 'WordPress plugin header has an explicit version');
  assert.equal(/^Stable tag:\s*(\S+)/m.exec(read(`${base}/readme.txt`))?.[1], version);
  assert.equal(manifest(`${base}/composer.json`).version, version);
  assert.equal(/define\( 'BRIDGISTIC_VERSION', '(\d+\.\d+\.\d+)' \)/.exec(read(`${base}/tests/bootstrap.php`))?.[1], version);
  assert.ok(read(`release/RELEASE_NOTES_v${version}.md`).includes(version));
});

test('all shipped acquisition copy promotes monthly only without losing issued-license billing', () => {
  const base = 'wordpress-plugin/bridgistic';
  const readme = read(`${base}/readme.txt`).split('== Changelog ==')[0];
  assert.match(readme, /\$12\/month through Stripe/);
  assert.doesNotMatch(readme, /\$99\/year/);
  assert.match(read('README.md'), /Pro: monthly \(new subscriptions\)/);
  assert.doesNotMatch(read('README.md'), /\$99\s*\/\s*year/);
  for (const path of [
    'admin/class-bridgistic-upgrade-notice.php',
    'admin/views/partials-usage.php',
    'includes/rest/class-usage-controller.php',
  ]) {
    const copy = read(`${base}/${path}`);
    assert.match(copy, /PRO_MONTHLY_USD/);
    assert.doesNotMatch(copy, /PRO_YEARLY_USD|\/month or /, path);
  }
  const plan = read(`${base}/includes/class-plan-limits.php`);
  const offer = plan.split('public static function limit_error')[1].split('public static function pro_billing')[0];
  assert.doesNotMatch(offer, /PRO_YEARLY_USD|yearly_usd|\/month or /);
  assert.match(plan, /'yearly' === \$plan/);
  assert.match(plan, /self::PRO_YEARLY_USD/);
  assert.match(plan, /'lifetime' === \$plan/);
});
