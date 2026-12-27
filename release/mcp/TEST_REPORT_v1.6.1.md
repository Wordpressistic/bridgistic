# Bridgistic MCP server 1.6.1 test report

Validated from `mcp-server/` after `npm ci`:

- `npm run build` — passed.
- `npm run validate` — passed.
- `npm test` — passed: contract suite, 54 tools and 567 assertions; integration suite, 18 signed calls and 74 assertions.
- `npm audit --audit-level=low` — passed with 0 vulnerabilities.
- `npm pack --dry-run` — 34 package entries checked; packed size 21,754 bytes.
- Installed the packed tarball in a clean temporary project; `npm audit` reported 0 vulnerabilities and an MCP initialize handshake returned `bridgistic-mcp-server` v1.6.1.
- MCP Registry `mcp-publisher validate` — passed against the current 2025-12-11 schema.
- Expected tarball integrity: `sha512-UvhayzFC48FNBYndKKrROHgBlUuwBjtAlnLLJXcHnQBTkjL/fb1w6MJmjrCBKm1xu94U3/qZDr8tjJSkSkzfiw==`.
- The bundled Claude Code server is generated from the same source and reports 1.6.1 in its MCP implementation handshake.
