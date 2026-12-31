# SAP Released APIs – REST API (WordPress plugin)

Read-only REST API for the SAP released objects shown on https://kalpabehera.in/released-apis/.
Data comes from `released-apis-dashboard/data-public.json` and `data-private.json` (branch `released-apis`),
so refreshing the dashboard data refreshes the API.

Deployed to `wp-content/plugins/sap-released-apis` from this `released-apis-api` branch.

| Endpoint | Purpose |
|---|---|
| `GET /wp-json/sap/v1/released-apis` | List, search, filter, sort, paginate |
| `GET /wp-json/sap/v1/released-apis/{name}` | One object by exact name (any case; slashes allowed) |
| `GET /wp-json/sap/v1/released-apis/facets` | Counts and valid filter values |
| `GET /wp-json/sap/v1/released-apis/export` | Every object of an edition in one response |

Common parameter: `edition=public|private` (default `public`).
List parameters: `search`, `type`, `module`, `area`, `component`, `state`, `source`, `orderby`, `order`, `page`, `per_page` (max 1000).
