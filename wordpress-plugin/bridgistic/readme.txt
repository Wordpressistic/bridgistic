=== Bridgistic ===
Contributors: shuvoskr
Tags: mcp, ai, claude, chatgpt, automation
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.6.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connect Claude, ChatGPT, Codex, Gemini or any MCP client to WordPress with signed requests, scoped keys, approvals, audit logs and snapshots.

== Description ==

Bridgistic is the WordPress side of an MCP (Model Context Protocol) bridge. It lets an AI agent work on a real WordPress site safely, without being handed a full-admin Application Password. The agent can be Claude, ChatGPT, OpenAI Codex, Gemini CLI, Cursor or any other MCP client.

Every request is HMAC-signed and tied to a least-privilege key. Destructive actions can be previewed (dry-run), held for human approval, and are snapshotted first so any change is one call away from a rollback. Usage is metered per key, and playbooks can run unattended on a schedule.

**Free, with every security feature included.** The plugin is the complete secure bridge, and no bridge or security feature is ever gated on a license. Bridgistic Pro (https://bridgistic.app) adds a WPistic license and the hosted Bridgistic dashboard at dashboard.bridgistic.app. Direct Pro subscriptions remove the monthly request and manual-snapshot caps, allow unlimited schedules, and include 90-day audit history and export. AppSumo WordPress entitlements are tiered: Solo includes 5,000 requests per month and 50 manual snapshots per site; Studio includes 10,000 requests shared across three sites and 100 manual snapshots per site; Agency includes unlimited monthly requests across ten sites and 200 manual snapshots per site. The skills marketplace, agency dashboard, team permissions and white-label remain planned and are not part of this release.

= What you get =

* HMAC-signed REST API with scoped, least-privilege keys (no Application Password).
* 54 MCP tools: posts, media, users, options (allowlisted), plugins, files, database, WooCommerce, memory, playbooks, schedules, snapshots and approvals.
* Dry-run + human approval queue for destructive operations.
* Automatic snapshot before every destructive write, with one-call rollback.
* Audit history of every request, with plan-based retention.
* Per-key rate limiting and usage metering, with a Plan & usage panel under Bridgistic â†’ Settings.
* Per-site memory and reusable, parameterised playbooks.
* Scheduled playbooks that run unattended via cron (up to 3 active schedules without a live license; unlimited with one).
* A server-side PHP sandbox: executable PHP can only be written to one quarantined directory.

= Free and Pro =

The free plugin is the full local bridge with these limits:

* 1,000 AI requests per month for the whole site (every signed request from an AI client, plus scheduled runs). The allowance resets on the 1st of each month (UTC). The Bridgistic dashboard and the usage lookup do not count.
* Up to 3 active scheduled playbooks.
* Up to 20 stored manual snapshots per site through WordPress admin or MCP. Automatic safety snapshots are separate.
* On-screen audit log (30 days); no audit log export.

New Bridgistic Pro subscriptions are $12/month through Stripe (https://pay.bridgistic.app). Existing yearly and lifetime licenses keep their current terms and entitlements. An active Pro license removes the monthly request cap and the schedule and snapshot caps, and adds audit log export. When the free allowance is used up, AI clients receive a clear message with the upgrade link and the reset date, and administrators see a notice in WP Admin.

= Part of the WordPressistic Galaxy =

Bridgistic is one of the WordPressistic ecosystem products. It works standalone on any WordPress 6.4+ / PHP 8.0+ site.

== Installation ==

1. Upload the `bridgistic` folder to `/wp-content/plugins/`, or install the zip via Plugins â†’ Add New â†’ Upload.
2. Activate the plugin.
3. Go to **Bridgistic â†’ AI / MCP Connections** and follow the 5-step wizard to create a scoped key. Copy the secret, because it is shown only once.
4. Connect an MCP client to the key. Two paths, pick one:
   * **Claude Desktop, no install needed:** download the `bridgistic.mcpb` extension from the wizard, double-click it, and paste in the site URL, key id, and secret when prompted. No terminal, no Node.js.
   * **Claude Code, or a manual setup:** requires Node.js 20+ to build/run the MCP server, plus editing your client's MCP config with the site URL, key id, and secret. The wizard generates the exact config and commands for you.

For reliable scheduled playbooks, disable WP-Cron and run a real system cron against `wp-cron.php` (the Schedules screen shows the exact line).

== Frequently Asked Questions ==

= Is this safe to run on a live site? =

That is the entire design goal. Keys are least-privilege, destructive ops can require approval and are snapshotted first, and you have a full audit log plus one-call rollback. Start with a read-only key and widen scopes as you build trust.

= Does it need an Application Password? =

No. Bridgistic uses its own HMAC-signed, scoped keys instead of a full-admin Application Password.

= Where can the agent write PHP? =

Only inside a single quarantined sandbox directory under uploads, with direct web execution blocked. PHP cannot be written anywhere WordPress autoloads from.

== External services ==

The plugin makes no outbound requests on its own. It contacts the external services below only when a site administrator or a connected key uses the related feature.

* **Bridgistic license server** (`https://dashboard.bridgistic.app/api/v1/licenses`). This is used when a license is activated or deactivated (from WP Admin, or by a key with the `license:manage` scope), once a day while a license is active (a background validate that also sends this site's dashboard pairing key so the account dashboard can reach the site), and once when the plugin is deleted (to release the license seat). Nothing is sent while no license is activated. The request contains the license key (on activation only; it is never stored), the site domain, site and home URLs, the WordPress environment type, an installation ID, and the plugin, WordPress and PHP versions; validate requests also carry the activation token and the dashboard pairing key. A deployment can be aliased to the WPistic ecosystem server (`https://api.wpistic.com/api/v1/licenses`) with the `BRIDGISTIC_LICENSE_API` constant or the `bridgistic_license_api` filter. Terms: https://bridgistic.app/terms. Privacy: https://bridgistic.app/privacy.
* **Bridgistic Cloud** (`https://mcp.bridgistic.app`). This is used only when an administrator connects a remote MCP client through **Bridgistic â†’ Bridgistic Cloud** and approves the consent screen. The relay then calls this site's Bridgistic REST API with a scoped key, and every call goes through the same scopes, approvals and audit log as a local connection. Terms: https://bridgistic.app/terms. Privacy: https://bridgistic.app/privacy.
* **Bridgistic dashboard** (`https://dashboard.bridgistic.app`). The plugin sends no data to the dashboard. It only allows that origin to call the `bridgistic/v1` REST namespace from a browser with a signed key (CORS). The origin list can be changed with the `bridgistic_dashboard_origins` filter.

The local MCP server and the Claude Desktop extension run on your own computer and talk directly to your site.

== Changelog ==

= 1.6.1 =
* Free sites include 1,000 AI requests per UTC calendar month. AppSumo licenses use a shared workspace request allowance. The free plugin keeps 30 days of audit history and up to 20 manual snapshots. Paid plans keep 90 days. AppSumo Solo, Studio and Agency include 50, 100 and 200 manual snapshots per installation.

= 1.6.0 =
* Fixed: The Premium page shows only current monthly and yearly subscription options. Existing license keys remain supported.

= 1.5.15 =
* Fixed: the hosted dashboard memory scan and URL import actions now have matching authenticated REST routes on the WordPress site.
* Fixed: memory scans persist available `llms.txt`, `llms-full.txt`, sitemap and WordPress context without failing when an optional public source is absent.
* Security: imported URLs are restricted to public HTTP(S) resources and bounded by timeout, redirects and response size.

= 1.5.14 =
* Fixed: removed the UTF-8 BOM from the plugin bootstrap so `declare(strict_types=1)` is the first PHP statement and activation works on PHP 8.x.
* Fixed: the Premium Features membership link continues to send customers to `https://dashboard.bridgistic.app/sign-in`; the owner-only license API remains on `admin.bridgistic.app`.

= 1.5.13 =
* Fixed: the Premium Features membership link now sends customers to `https://dashboard.bridgistic.app/sign-in`. The owner-only `admin.bridgistic.app` license service remains the plugin's backend authority.
* Changed: plugin release metadata and the release package now report version 1.5.13 consistently.

= 1.5.11 =
* New: Free plan monthly allowance of 5,000 AI requests per site, enforced at the REST choke point and for scheduled runs. Pro (a live license) has no monthly cap. Blocked requests return HTTP 402 `bridgistic_free_limit_reached` with the reset date and the Pro upgrade link, so the AI client can tell the user what to do.
* New: Plan & usage panel on Bridgistic â†’ Settings. Free: total, used, remaining and reset date, plus the Free vs Pro limits table. Pro: plan, price paid (from the license: $12/month, $99/year, or AppSumo lifetime), renewal date and Pro limits.
* New: an upgrade notice for administrators at 80% and 100% of the free allowance. Closing it hides it for a day; it returns while the condition holds.
* New: the `/usage` endpoint reports the site plan and allowance.

= 1.5.10 =
* New: a daily background check re-validates the license and re-sends this site's dashboard pairing key, so the account dashboard shows the current status of every site without anyone clicking Check now. If the license server says this site's activation was removed or its token revoked, paid features close until the license is activated again.
* New: deleting the plugin releases its license seat on the license server and removes the stored license link. Deactivating the plugin only stops the daily check; the seat stays.
* Changed: Pro licenses cover 3 sites (Lifetime Deal: 1 site).

= 1.5.9 =
* Security: PHP execution in the sandbox no longer uses eval(). Submitted code runs from a uniquely named file with an ABSPATH guard and is deleted in the same request.
* Security: all classic and AJAX handlers read input through documented post_*() helpers that run after the guard checks.
* Fixed: internationalization errors (translator comments on every placeholder) and naming warnings in views and uninstall.php.
* Fixed: Plugin Check database-layer findings documented for the custom tables; every user value still goes through $wpdb->prepare().
* Changed: the config generator's shell, PowerShell and Markdown templates moved from heredoc to admin/templates/*.txt; hidden files are excluded from the distributed zip.
* Verified: PHPCS (WPCS plus the Plugin Check sniff set) reports 0 errors and 0 warnings; all 10 PHP suites pass.

= 1.5.8 =
* Fixed: a licensed site no longer shows "Free Local MCP Version" in the admin header. The badge and footer read the live license link and show "Pro - {plan} licensed" when active, the free label otherwise.

= 1.5.7 =
* Added: zero-step dashboard pairing. At license activation and on every validate the plugin mints an auto-paired "Bridgistic Dashboard" key and pushes it to the license server, so the license owner's dashboard connects the site without manual key entry. The pairing self-heals if the key is deleted in WP Admin.
* Added: the Premium Features AI Skills Marketplace card links to the live marketplace (100 free skills, Pro collection for members).
* Changed: Advanced Logs & Snapshots reads "Included with your license" once a license is active, and license status carries the masked owner email.
* Fixed: bridge responses are never cached. The bridgistic/v1 namespace sends no-store/no-cache/must-revalidate so a CDN cannot serve one key's response to another.

= 1.5.6 =
* Fixed: BRIDGISTIC_VERSION derives from the plugin header via get_file_data(), so the constant and header version can no longer drift.

= 1.5.5 =
* Added: the Premium Features screen carries the license panel: key input and activate, Check now (signed re-validation), Deactivate with confirm, and a status card with plan, masked key, bound domain and entitlements.
* Changed: LicenseLink::DEFAULT_API now points at the Bridgistic console (admin.bridgistic.app/api/v1/licenses), where Paddle purchases issue keys; BRIDGISTIC_LICENSE_API and the bridgistic_license_api filter retarget an aliased WPistic server.
* Changed: the dashboard license screen gains a connect-a-site card when no site is connected and shows the corrected $49.99 Lifetime Deal price.

= 1.5.4 =
* Added: a live WPistic license on the site opens unlimited schedules, snapshots past 50 and audit export.
* Added: scoped license activate, validate and deactivate routes for the hosted dashboard; responses are signature-verified and raw license keys are never stored.
* Changed: pricing and setup copy now explains the three license gates and the $49 Lifetime Deal, while the skills marketplace, agency/team lines, white-label and Cloud Agent credits stay closed.
* Fixed: feature-gate policy no longer treats coming-soon marketplace, agency or team lines as license-unlocked.

= 1.5.3 =
* Security: SQL dry run no longer executes the statement (MySQL DDL auto-commits); it classifies only and reports whether approval is required.
* Security: MySQL executable comments (/*! ... */) are rejected by the SQL classifier.
* Security: sandbox protective files (.htaccess, web.config, index.php) and all execution-control files can no longer be written or deleted through the bridge; sandbox PHP carries a direct-access guard so it is safe on nginx too.
* Security: PHP execute now goes through the Guard (dry run, per-key approval bound to the exact code).
* Security: control parameters (dry_run, force, approval_id) are rejected from the unsigned query string, and mutating requests accept no query parameters.
* Updated MCP SDK to 1.32.1 and patched vulnerable npm dependencies.
* Fixed: approval polling (GET approvals/status?approval_id=...) was rejected by the unsigned-parameter check; approval_id is now allowed in the query string for that read-only route only.
* Fixed: the plugin sends Access-Control-Allow-Origin itself for https://dashboard.bridgistic.app on the bridgistic/v1 namespace (filter: bridgistic_dashboard_origins), so the hosted dashboard works on hosts that strip the header.
* Fixed: license validate sends the domain and environment bound at activation; activation uses a fresh idempotency key per attempt.
* Added: read-only dashboard routes (audit log with the new audit:read scope, the key's own approvals) and an optional license link to the WPistic license server (license:manage scope). No feature is gated on a license.

= 1.5.2 =
* Hardened hosted OAuth authorization against the short dynamic-client KV propagation window.
* Replaced unhandled authorization exceptions with a safe, readable error response.
* Updated the public Free/Pro pricing presentation and removed internal pricing identifiers from visible copy.

= 1.5.1 =
* Corrective patch release: the MCP Registry namespace is now aligned with the WordPressistic organization ownership and the npm package metadata.
* No functional feature changes from 1.5.0; the free-only premium lock remains enforced.

= 1.5.0 =
* Free-only public build: removed remote license activation, entitlement refresh, billing hooks, and the License admin screen.
* Premium features remain display-only; scheduled playbooks and snapshots always enforce the free edition limits.
* The shipped ZIP excludes the unused WPistic licensing SDK and premium activation UI.
* Synchronized the plugin and package manifests to 1.5.0.

= 1.3.1 =
* Prevented shared WPistic SDK class redeclarations when multiple WPistic plugins are active together.
* Made the packaged MCP bundle smoke test portable across Windows, Linux, and macOS.

= 1.3.0 =
* WPistic licensing system: the plugin now ships with the official WPistic WordPress SDK â€” activate your license key (Bridgistic â†’ License) to unlock paid plans, with encrypted at-rest state, HMAC-signed validation, token rotation, a 7-day offline grace window, and secure in-dashboard updates from the WPistic platform.
* Free vs paid, clearly drawn: connecting any AI (Claude, ChatGPT, Codex, Gemini, Cursor, any MCP client), HMAC keys, scopes, approvals, audit, snapshots and manual playbooks stay free forever; unlimited scheduled playbooks, advanced snapshots, audit export, the AI skills marketplace, agency dashboard, team permissions and white-label unlock with Starter / Pro / Agency plans.
* Repositioned: "AI / MCP Connections" is the headline â€” one bridge, any AI model.
* Moved to the WordPressistic GitHub org.

= 1.2.0 =
* AI / MCP Connections: Claude Desktop, Claude Code, OpenAI Codex CLI, Gemini CLI, ChatGPT (remote MCP), other MCP clients, and Bridgistic Cloud each get a first-class setup path with generated, ready-to-paste configuration.
* First-class WooCommerce tools: products, orders, customers, inventory, and sales summaries, behind dedicated least-privilege `woo:*` scopes instead of raw SQL or arbitrary PHP.
* New WooCommerce Manager permission preset; presets are now ordered safest-first and an unknown preset id always resolves to Read-only.
* Multi-Site connections.json builder with import, validation, duplicate detection, and download.
* Live connection monitoring that distinguishes bridge health, credential validity, and real AI-client activity, with hidden-tab pausing and failure backoff.
* Actionable WAF / proxy / security-plugin diagnostics: blocked, timed-out, rate-limited, and non-JSON responses are each explained instead of surfacing a raw parse error.
* Expanded Health Check (23 diagnostics) plus a downloadable, secret-free diagnostic report.
* Security hardening: stricter SQL write classification (stacked statements and mutating CTEs rejected), tightened filesystem sandbox boundary, protected credential files, bounded PHP execution output, and stricter OAuth 2.1 / PKCE validation.

= 1.1.1 =
* Patch: corrected MCP Registry namespace casing. No functional changes.

= 1.1.0 =
* Claude Desktop Extension (`bridgistic.mcpb`) â€” one-click install, no Node.js required.
* npm publishing and an MCP Registry listing so Claude clients can discover the server.
* Claude Setup wizard: Desktop Extension is now a live connection option.

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.5.11 =
Adds the Free plan monthly allowance (5,000 AI requests per site), a Plan & usage panel in Settings and an upgrade notice. Pro sites are not capped.

= 1.5.10 =
Keeps the account dashboard in sync: the license is re-validated daily and the dashboard pairing is refreshed. Deleting the plugin now frees its license seat.

= 1.5.9 =
Security and compliance release. Sandbox PHP execution no longer uses eval(), all input handlers read through guarded post_*() helpers, and the plugin now passes WordPress Plugin Check with zero errors and zero warnings. Update to keep license-aware admin branding and dashboard pairing working.

= 1.5.4 =
Update the plugin before activating a new license. Without a live license, the free caps remain: 3 enabled schedules, 50 snapshots and an on-screen audit log. A live license opens only the three shipped paid lines; the skills marketplace, agency/team lines and white-label remain closed.

= 1.5.3 =
Security release that fixes five audit findings. Update the plugin and your MCP client together. Custom integrations must now send `dry_run`, `force` and `approval_id` in the signed request body, not in the query string.

= 1.2.0 =
Safe in-place upgrade. Existing keys, scopes, logs, snapshots, playbooks, and schedules are preserved; no credential reset is required. New WooCommerce scopes are opt-in â€” existing keys keep exactly the scopes they already had. Bridgistic Cloud remains a clearly-labelled public beta.

= 1.1.1 =
Namespace casing patch only â€” safe to update any time.

= 1.0.0 =
First public release.
