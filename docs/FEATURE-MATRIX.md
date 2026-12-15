# Bridgistic Free and Pro feature matrix

This matrix distinguishes the WordPress plugin's license gates from features in the hosted product. For current offers, use the [live feature guide](https://bridgistic.app/features) and [pricing](https://bridgistic.app/#pricing). New Pro purchases use Stripe.

| Feature | Free WordPress plugin | With a live Pro license |
|---|---|---|
| Local MCP bridge, scopes, signed requests and approvals | Included | Included |
| WooCommerce tools and manual playbooks | Included, according to key scopes | Same |
| Signed AI-request allowance | 1,000 per site per UTC calendar month | No monthly cap on subscription Pro. AppSumo uses the purchased license allowance. |
| Active WordPress playbook schedules | Up to 3 | Unlimited |
| Snapshots and restore | Up to 20 manual snapshots | Unlimited on subscription Pro. AppSumo includes 50, 100 or 200 per connected WordPress site. |
| Audit history | 90-day on-screen log | Same history, plus export |
| Skills | Public catalog | Public catalog plus Pro collection |
| Remote MCP connector | [Free public beta](CLOUD_CONNECTOR.md) | Same beta relay; no independent review claimed |

The plugin supports WPistic license activation. The license check unlocks scheduling, advanced snapshots and audit export; the request allowance also recognizes an eligible live license. Base tools and safety controls are not restricted to Pro. See [license gates](../wordpress-plugin/bridgistic/includes/class-license.php) and [scheduler](../wordpress-plugin/bridgistic/includes/class-scheduler.php).

The [account dashboard](https://dashboard.bridgistic.app/) and the operator console are separate hosted surfaces, not features of the plugin ZIP. Their design and rollout are described in [CONTROL-PLANE.md](CONTROL-PLANE.md). Agency dashboard, team permissions, white-label and Cloud Agent credits are **not included** in the current public offer. An increased snapshot cap is not a retention-policy or analytics feature, and audit export does not extend the history window.

For an overview, see [Free vs Paid](FREE_VS_PAID.md).
