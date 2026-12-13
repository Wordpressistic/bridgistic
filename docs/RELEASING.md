# Releasing the Bridgistic WordPress plugin

This repository distributes the WordPress plugin. The hosted app, Cloud relay, Claude Desktop extension, npm server and official Claude Code marketplace are released independently. A WordPress-only patch does not bump those version numbers or redeploy their services.

## Prepare the exact candidate

1. Update the plugin header, readme Stable tag, Composer metadata and PHP fixture version. Keep the Claude listing and bundled runtime versions tied to the actual artifacts.
2. Update the root and WordPress changelogs and add `release/RELEASE_NOTES_vX.Y.Z.md`, `release/TEST_REPORT_vX.Y.Z.md` and `release/SECURITY_CHECKLIST_vX.Y.Z.md`. Do not claim checks that have not run.
3. From a clean checkout of the exact candidate, run:

   ```sh
   node --test tests/distribution/alignment.test.mjs
   find wordpress-plugin/bridgistic -name '*.php' -exec php -l {} \;
   php wordpress-plugin/bridgistic/tests/run-all.php
   node scripts/build-release.js
   (cd dist/release-vX.Y.Z && sha256sum -c SHA256SUMS.txt)
   ```

4. Install and activate the candidate ZIP on disposable WordPress and WooCommerce fixtures. Verify the plugin header, site routes, and relevant customer behavior end to end. In particular, the unlicensed Premium page must show only the monthly subscription for new buyers, while an issued lifetime fixture can still activate and validate offline. Don't use a live charge, customer license, or production site to validate a release.

## Publish only after approval

- Merging to `main` does not publish. The [WordPress Release workflow](../.github/workflows/release.yml) builds on manual dispatch; only a matching new `vX.Y.Z` tag attaches release files. A tag push is a publication action.
- Once the exact candidate is reviewed, tested and approved, create a new tag on the approved commit. GitHub attaches the WordPress ZIP, release notes, test and scope notes, and checksums for those published files. Verify the released ZIP and checksum before changing any download link.
- Never move or recreate a public tag or overwrite its artifacts. Roll back a hosted download link to the prior verified artifact if necessary; a newer plugin version needs a new patch if it must be superseded.
- Update the marketing site's version/download separately and verify the production download bytes. Do not point production at an unreviewed build or a nonexistent release URL.
