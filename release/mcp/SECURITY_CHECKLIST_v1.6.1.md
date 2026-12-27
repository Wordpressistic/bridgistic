# Bridgistic MCP server 1.6.1 security checklist

- Updated Zod to 4.6.7 and `@modelcontextprotocol/sdk` to 1.32.3.
- Refreshed `mcp-server/package-lock.json` from the declared dependencies.
- `npm audit --audit-level=low` reports 0 vulnerabilities.
- Contract and signed-request integration tests passed after the dependency update.
- The package continues to keep WordPress credentials in process environment variables; the runtime logs to stderr and does not log secrets.
