# Bridgistic release-channel recovery checklist

**Prepared:** 2026-12-11 (Asia/Dhaka)

**Status:** local, nonpublishing recovery notes. No workflow was dispatched, no ref was pushed or tagged, and no package or hosted surface was changed.

## Source and channel map

The project source map (`WORKFLOW.md`) designates `Wordpressistic/bridgistic` as canonical for the WordPress plugin, local MCP distribution and relay; `Wordpressistic/bridgistic-claude-marketplace` is a version-synced listing repository; `Shubochandrosarker/bridgistic` owns the hosted platform. The local `bridgistic/` authoring checkout is at `0dde44c` and the old `plugin/` checkout is dirty/behind. This candidate uses a separate clean worktree based on observed remote plugin `main` `866d9cc98a1527a5098e1bbcd1d6c612ed810c34`; local follow-up commit is `e50d808e9e92e009dd5375c01f69fc616c5edc9f`.

| Track | Identity and source | Current observed state (2026-12-11) |
|---|---|---|
| WordPress plugin ZIP | `Wordpressistic/bridgistic`; private v1.6.0 candidate ZIP SHA-256 `acf9c509285f8a396819383fc47101efbff86a955eae4e6fedf9b00cd13fb1eb` | Public GitHub/marketplace release remains 1.5.15. The candidate is untagged and unpublished. |
| Claude marketplace listing bundle | `Wordpressistic/bridgistic-claude-marketplace`; candidate listing ZIP SHA-256 `d54452b5e65342316240cda5a6bfcce648046fa036356f22834606832fc1b1d` | Public listing release remains 1.5.15. Candidate had 3/3 offline checks in the supplied independent report; it is not the MCP runtime's version. |
| Runtime bundled in that listing | `plugins/bridgistic/server/index.js` in plugin source | Runtime constant is 1.5.4. Marketplace listing version 1.5.15 (candidate listing 1.6.0) does not implicitly update this runtime. |
| npm local stdio MCP | npm package `bridgistic-mcp-server` | Live npm latest is 1.5.2, immutable. Current package metadata points to the historical marketplace repo. It is not the hosted app/MCP service. |
| Official MCP Registry entry | `io.github.Wordpressistic/bridgistic` → `bridgistic-mcp-server@1.5.2` | Official API reports active 1.5.2. This owner namespace is separate from the personal legacy `io.github.Shubochandrosarker/bridgistic` entry at 1.2.0. Do not overwrite or present the personal entry as the organization release. |
| Hosted App and MCP | `Shubochandrosarker/bridgistic`; hosted `apps/cloud` package 1.5.20; internal workspaces 0.1.0 | No public coordinated App/MCP 2.0 release or version map is recorded. Hosted Worker/runtime must be versioned and marked separately from npm stdio. |

The current exact hosted markers do not identify the App follow-up candidate: `dev.bridgistic.app/release-info.json` reports `v2-production-readiness-rc8`, SHA `c7a352acecc8ef4c527f4e9319b620286ca78bae`, CI run `47621787673`; `staging.bridgistic.app/release-info.json` reports website `v2-core-rc5`, SHA `eaa461e7eb3689dbf936d5c00a16b9aa277c9c7f`, run `47605559060`. Production Dashboard/Admin marker paths return SPA HTML, not release identity. No marker currently attests the exact app, console, hosted MCP, Pay and website artifact set as one staged candidate.

## Publisher workflow audit

- Expected npm/MCP Registry publisher in canonical `Wordpressistic/bridgistic` is manual GitHub Actions workflow `.github/workflows/publish-mcp.yml` (`Publish MCP server (manual)`). It accepts a source ref, checks version equality, builds/tests the package, then can publish npm and Registry. This is not the plugin ZIP `release.yml` workflow.
- At current `main` (`866d9cc...`), `mcp-server/` source is absent. The publisher defaults to requested version `1.5.9`, while its own comments identify historical commit `505df28` as the last included MCP source at 1.5.4. Neither value authorizes a new release candidate. `release/mcp/server.json` is only an old 1.5.9 template and does not supply matching source.
- Workflow preflight refuses any version already present on npm before the publish steps, even if `publish_npm=false` and Registry publishing is selected. Thus it cannot recover from a partial publish by retrying just the Registry. Never re-run it for npm 1.5.2 or any already-published version; never edit immutable package bytes or re-point the existing Registry version.
- `docs/RELEASING.md` describes npm publishing through `release.yml`, but current `.github/workflows/release.yml` packages only the WordPress plugin. Treat this as a documentation/workflow mismatch. The manual MCP workflow is the only located MCP publisher; it is currently unusable from `main` because the package source is missing.
- Do not use the old `plugin/` checkout as a release source. Its working tree is dirty and it is behind the canonical remote; use only an approved commit on the canonical repository after source provenance and owner review are established.

## Nonpublishing recovery sequence for a future approved release

1. **Choose and approve the exact source/version first.** Confirm one clean canonical source commit contains the complete local stdio MCP source, lockfile, tests, package `mcpName`, and Registry server record. Do not infer its version from the 1.6.0 WordPress ZIP, the Claude listing, App RC10, or hosted Cloud MCP 1.5.20. Version must be new on npm and the Registry identity must be the intended organization namespace.
2. **Build once from that commit in an isolated clean checkout.** Run the package's locked install, build, validation and tests. Produce one immutable npm tarball and `server.json`; record commit, package name/version, server name/version, dependency lock digest, tarball SHA-256 and npm integrity. Confirm `server.json` and its npm package stanza name the same exact package/version and official owner namespace.
3. **Inspect contents without publishing.** Review `npm pack --dry-run` file list, unpack the exact tarball, compare its generated bytes to the staged tarball, run `mcp-publisher validate` on the exact matching `server.json`, and archive command output and SHA-256 checksums. A dry run is not a publication or Registry acceptance.
4. **If npm succeeds but Registry publish fails, stop.** Preserve the successful npm package's exact tarball, npm integrity and provenance; fetch the published package metadata read-only and compare it with the archived tarball. Prepare a registry-only repair path that verifies those existing immutable bytes and matching metadata without running npm's already-exists rejection. Publish only a new Registry version if required and allowed by the official Registry's version rules. Do not invoke the current combined workflow for the existing npm version.
5. **After any separately authorized publication, verify each track independently.** Re-download npm tarball and hash it; query npm version/integrity; query both Registry IDs and their package/version mappings; verify the repository/owner/source links; test a fresh client install against the disposable WordPress site. Record distinct listing, runtime, plugin ZIP, hosted app and Worker versions. Keep existing known-good versions as rollback references; immutable versions are never replaced.

## Hosted acceptance prerequisites

Before an App/MCP V2 staging acceptance can start, provide an owner-approved disposable signed-in account and matching workspace, a named isolated staging Pages/Worker target with least-privilege access, and an exact candidate marker mapping website, dashboard, console, Pay, API and hosted MCP runtime to source SHAs, CI runs and immutable asset hashes. Also provide the staging data reset/rollback receipt and the independent JOLLEY release-gate disposition. Then exercise account pairing/reconnect, same workspace/site persistence, read-only site/posts/media, permission denial/revocation and normal JOLLEY/profile/Skills/allowance/OAuth/recovery journeys. The observed RC8 and RC5 markers above are not substitutes for this exact candidate slot.

Until those prerequisites and an explicit release authorization exist: no npm publication, MCP Registry submission, GitHub release/tag, workflow dispatch, marketplace submission, billing action, staging write or production deployment.
