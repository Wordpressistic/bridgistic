# Bridgistic — Claude Code Plugin

Connect Claude Code to a WordPress site through the Bridgistic MCP server: HMAC-signed requests, scoped least-privilege keys, approvals on destructive operations, audit logs, and snapshots.

This directory is the legacy Claude Code package in the WordPress distribution repository. For current installations use the dedicated marketplace below.

## Install

```
/plugin marketplace add Wordpressistic/bridgistic-claude-marketplace
/plugin install bridgistic@bridgistic-marketplace
```

## Requirements

- **Node.js 20+** on your machine (`node --version`)
- The **Bridgistic WordPress plugin** installed and activated on your site
- A **connection key** generated in **WP Admin → Bridgistic → AI / MCP Connections**

## Configure

The plugin's MCP server reads your connection from environment variables. Set them in the shell where you run Claude Code (or in your shell profile):

```bash
export BRIDGISTIC_SITE_URL="https://example.com"
export BRIDGISTIC_KEY_ID="your_key_id"
export BRIDGISTIC_KEY_SECRET="your_key_secret"
```

For multiple sites, point `BRIDGISTIC_CONNECTIONS` at a JSON registry file instead — see [`package/connections.example.json`](package/connections.example.json).

Restart Claude Code after setting the variables, then ask Claude to run `bridgistic_get_site_info` to verify the connection.

## How the server is shipped

The server is shipped as a self-contained, pre-built bundle. It has no runtime dependencies beyond Node.js. The canonical package is maintained in the [dedicated Claude marketplace](https://github.com/Wordpressistic/bridgistic-claude-marketplace). Do not edit the bundled server by hand.

## Safety notes

- Start with a **Read-only** key. Widen scopes only when you need them.
- Keys are scoped: the server can only do what the key's scopes allow, enforced server-side by the WordPress plugin.
- Destructive operations support dry-run, approval queues, and automatic snapshots.
- Your key secret stays in your environment — it is never sent over the wire (requests are HMAC-signed).

Troubleshooting: see [`package/TROUBLESHOOTING.md`](package/TROUBLESHOOTING.md).
