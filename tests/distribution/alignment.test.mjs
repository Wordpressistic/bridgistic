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
  assert.match(premium, /monthly or yearly Bridgistic Pro subscription/);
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
