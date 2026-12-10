# WordPress v1.6.0 candidate test report

Base: the reviewed and merged WordPress distribution update in PR #26. Claude and hosted app artifacts are unchanged.

- PHP 8.4.28: all 98 PHP files passed lint; 747 checks across 14 offline suites passed.
- The dedicated Premium regression suite exercises the rendered free and licensed views. A locally generated signed fixture activates and revalidates an issued lifetime plan through the real plugin handlers, preserving the three paid feature gates. It does not use a live license server, real license, checkout, or charge.
- Node distribution: all 4 tests passed, including synchronized WordPress release metadata and an independently versioned Claude listing.
- The previous v1.5.15 ZIP matched its published checksum and its Premium file still contains the paused lifetime promotion. That tag is not modified.

- WordPress Playground: WordPress 7.1.5, PHP 8.3.37 and WooCommerce 11.3.1 activated the candidate ZIP. All 12 smoke assertions passed, including site/Woo REST registration, a disposable Woo product readback, subscription-only Premium rendering, and a locally stubbed lifetime license activation/revalidation with all three paid gates preserved. No live issuer was contacted.

No production deployment, billing lifecycle, or real customer license was tested as part of this patch.


## Local candidate verification

Results for this 1.6.0 candidate are appended after the local PHP, packaging, and disposable WordPress 7.2 checks complete. Earlier PR #27 evidence covers the related 1.5.16 baseline on WordPress Playground 7.1.5. No WordPress 7.2 validation is claimed for this candidate.
