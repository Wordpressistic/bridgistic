# WordPress v1.5.16 review scope

- The purchase-promotion change was reviewed and merged in PR #26. This patch changes version metadata, verification, documentation and release packaging. It does not change authentication, payment processing or license entitlement logic.
- The regression fixture intercepts license traffic and uses synthetic data only. Existing activation and validation controls remain available.
- Verify the exact clean-build checksum against the downloaded WordPress ZIP before updating the hosted download link. Do not overwrite an existing release.
- This is a patch-scope checklist, not a claim of a new independent security review or hosted production acceptance.
