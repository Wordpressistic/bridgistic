# Bridgistic WordPress 1.6.0 candidate test report

**Status: private, untagged candidate.** The owning plugin repository main was `866d9cc98a1527a5098e1bbcd1d6c612ed810c34` (merged PR #28). This review follows it on local branch `codex/release-followup-20261210`; no remote branch, tag, release, registry, billing provider, or hosted site was changed.

## Current local artifact and checks · 2026-12-10

- Rebuilt `dist/bridgistic-wordpress-plugin.zip` after the Premium copy correction. SHA-256: `acf9c509285f8a396819383fc47101efbff86a955eae4e6fedf9b00cd13fb1eb`; size 1,297,789 bytes. This is the final local follow-up artifact; earlier artifact hashes below do not identify these bytes.
- PHP regression suite: **749 checks across 14 suites passed** on local PHP 8.2.31. PHP lint passed for the modified Premium view and regression suite. Node distribution alignment: **4/4 passed**.
- WordPress 7.2 / PHP 8.3.37 disposable Docker site: fresh install and activation of this final ZIP passed; an active v1.5.15 site was upgraded in the same test database by normal deactivate/file-swap/reactivate, preserving a synthetic test option. This is a local filesystem upgrade rehearsal, not WordPress's native package updater. Baseline ZIP SHA-256: `2ab518828781fea1eb14f7cdf30f35414876c4b039e9834ff68f98aba060787c`. The final plugin version was 1.6.0 and the `bridgistic/v1` REST namespace registered after setting a non-Plain permalink structure.
- Normal local connection through the WP Admin Keys & Scopes screen created a synthetic key limited to `site:read` and `posts:read`. The self-contained local MCP bundle (`bridgistic-mcp-server v1.5.4`) completed stdio initialization and **3/3 read calls** succeeded against the disposable WordPress 7.2 site: site info, posts, and media (zero media items). This validates the free local MCP bridge. It is not hosted dashboard/license-owner pairing or hosted App/JOLLEY acceptance.
- The Premium view now advertises monthly-only new Pro subscriptions and explicitly says existing yearly and lifetime licenses keep their terms and entitlements. The existing lifetime activation/revalidation/gate regression remains covered. No checkout was opened and no payment or billing-provider setting was changed.

## Independent evidence supplied for this release · separate artifact

- Dot independently tested the earlier 1.6.0 ZIP SHA-256 `0bf73d623b1805a2fbd30a857fc5ed7835cba97d6096150c11fc1eb222299961` against the v1.5.15 baseline above. The supplied result reports WordPress 7.2 / PHP 8.3.37 fresh activation and active 1.5.15 → 1.6.0 upgrade with a synthetic setting preserved. This ZIP predates the follow-up Premium-copy change and is not the final local artifact hash above.
- The official Claude marketplace 1.6.0 offline package hash supplied and locally rechecked is `d54452b5e65342316240cda5ca6bfcce648046fa036356f22834606832fc1b1d`; Dot reported 3/3 offline checks. This does not establish a live marketplace release.

## Version and channel map

| Surface | Source / version evidence | Release state |
|---|---|---|
| Public WordPress plugin | Repository main `866d9cc`; candidate 1.6.0 | Latest GitHub release remains v1.5.15; 1.6.0 is untagged and unpublished |
| Claude marketplace | Repository main `c334b017fb494e9e8e26d32ecb229b2d826edbbe`; listing/package candidate 1.6.0 | Latest GitHub release remains v1.5.15; no live 1.6.0 listing verified |
| Bridgistic App | App main `6feb313e5e19d1ec2012d8f855b8fddd84701e96`; CI run `48524802699` passed; internal workspace packages remain 0.1.0 | RC10 source, no public App 2.0.0 release/tag |
| Hosted Cloud MCP | `apps/cloud/package.json` version 1.5.20; separate runtime | Independently versioned; no coordinated App/MCP 2.0 version map |
| Bundled local stdio MCP | `plugins/bridgistic/server/index.js` reports v1.5.4 | Independently versioned and used only for the local read-only smoke above |

Read-only hosted markers observed on 2026-12-10: `dev.bridgistic.app` is `v2-production-readiness-rc8`; `staging.bridgistic.app` is `v2-core-rc5`. Production Dashboard and Admin `/release-info.json` return the SPA HTML fallback, not release JSON. Production Dashboard still serves its old asset bundle. The production pay page still exposes yearly selection; the monthly-only checkout restriction is only in the local App follow-up branch and has not been deployed.

## Historical inherited evidence — not current 1.6.0 acceptance

- The older **1.5.16** and **WordPress Playground 7.1.5 / PHP 8.3.37 / WooCommerce 11.3.1** checks are historical evidence from the earlier candidate; they are not evidence for the WordPress 7.2 artifact above.
- App RC10's embedded plugin `2.0.0-beta.1` (SHA-256 `fb40460a72cfe79ed276f99ed9a1b85289a92cfcb76ed49a3476e9cc44194b54`) is a separate beta package with its own CI smoke. It is not the public WordPress 1.6.0 artifact.
- The earlier 747-check / WordPress 7.1.5 report text described prior candidate bytes. Current final local source rerun is the 749-check and WordPress 7.2 evidence above.

## Release blockers and rollback

- Hosted owner/license pairing, dashboard reconnect persistence, hosted JOLLEY, saved-chat/profile/Skills/allowances, OAuth/recovery, and authenticated hosted read-only MCP remain unverified. The staging markers do not provide a named test-owner account or a test endpoint that attributes the exact follow-up candidate. The independent JOLLEY release gate remains blocked; do not promote to production.
- The legacy `apps/console/scripts/pairing-e2e.mjs` helper was not run: it targets the production admin host by default and includes a direct remote D1 cleanup step. Its tracked source contains a credential that must be rotated through the provider and removed from the repository history. Never copy the value into logs or chat.
- App checkout source now advertises and accepts monthly new subscriptions only at its Pages function, but the live pay page still advertises yearly. A production rollout requires the ordinary JOLLEY/staging release gate and exact candidate deploy/rollback evidence. Stripe configuration and existing yearly/lifetime entitlements were left untouched.
- The final local plugin ZIP can be replaced with the verified prior v1.5.15 build (baseline checksum above). No live rollback was needed because no hosted state changed. Disposable WordPress containers, network, and database volume were removed after testing.

## Independent final-candidate verification · 2026-12-11

The runtime package was built from commit `b2b5692887998ca1690c1d199c7390f9e891e8ef`, directly based on current merged repository main `866d9cc98a1527a5098e1bbcd1d6c612ed810c34`. This follow-up branch remains private and untagged; the new verification record is a report-only change. Rebuilt `dist/bridgistic-wordpress-plugin.zip` SHA-256: `acf9c509285f8a396819383fc47101efbff86a955eae4e6fedf9b00cd13fb1eb`.

- PHP regression: 749 checks / 14 suites passed. Node distribution alignment: 4/4 passed.
- Independently downloaded GitHub v1.5.15 release ZIP and verified SHA-256 `2ab518828781fea1eb14f7cdf30f35414876c4b039e9834ff68f98aba060787c` against the release asset digest. WordPress 7.2 / PHP 8.3.37 in isolated Docker/MariaDB installed and activated v1.5.15. The exact candidate ZIP was installed with the WordPress ZIP installer (`wp plugin install --force --activate`), replacing 1.5.15. The active version read back as 1.6.0; a synthetic test option survived; the REST site-info route registered. Afterward the candidate was uninstalled and freshly installed/activated from the same ZIP successfully. This used WP-CLI's WordPress plugin installer, not the Dashboard GUI's automatic update button.
- A synthetic local key with only `site:read` and approval-required policy drove the bundled stdio server. MCP client `BridgisticSyntheticReleaseCheck/1.0.0` negotiated protocol `2024-11-05` with `bridgistic-mcp-server` v1.5.4. `bridgistic_get_site_info` was advertised read-only and succeeded. After revoking the synthetic key in the disposable site, the same tool call was denied. No write tool or live site was used.
- The previous main ZIP `0bf73d623b1805a2fbd30a857fc5ed7835cba97d6096150c11fc1eb222299961` and final follow-up ZIP each contain 87 entries. Their only packaged runtime file difference is `bridgistic/admin/views/premium.php`; no entitlement, license, key, REST or MCP implementation code differs. The candidate changes only acquisition wording to monthly Pro and states existing yearly/lifetime terms and entitlements remain. The alignment regression verifies subscription promotion and legacy entitlement preservation.
- Disposable WordPress and MariaDB containers plus their Docker network were removed. A temporary local artifact comparison/probe folder remains outside the repository under the Codex worktree root; it contains synthetic-only test files and downloaded public artifacts.

This verifies the plugin ZIP installer and local direct-site MCP contract only. It does not verify the hosted App/Console pairing, production download link, GitHub release asset, hosted OAuth/MCP relay, or production app compatibility.

## Live checkout consistency check · 2026-12-11

The public `https://pay.bridgistic.app/` page returned HTTP 200 and its served title and billing controls showed both `$12/month` and `$99/year` (monthly and yearly selectors). The owner-added Pay environment values do not deploy the new function code until another deployment. Therefore this monthly-only Premium copy must not be published separately while the live checkout continues to offer yearly acquisition. The app Pay source/candidate needs the approved deployment path first; no checkout was clicked and no transaction occurred.
