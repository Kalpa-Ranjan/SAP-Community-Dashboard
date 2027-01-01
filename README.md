# SAP OData Errors – Data and API (WordPress plugin)

Stores the data of https://kalpabehera.in/odata-errors/ in the WordPress database and serves it read-only at
`GET /wp-json/sap/v1/odata-errors` (same shape the page expects: `errors`, `devtoolsSim`, `tcodes`, `snippets`).

- Tables: `{prefix}odata_errors`, `{prefix}odata_scenarios`, `{prefix}odata_tcodes`, `{prefix}odata_snippets`.
- `seed-data.json` is loaded once, only when the errors table is empty. Edits are never overwritten.
- Edit the data in wp-admin > OData Errors (administrators only). Saving clears the API cache.

Deployed to `wp-content/plugins/sap-odata-errors` from this `odata-errors-api` branch.
