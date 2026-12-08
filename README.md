# ABAP Keyword Atlas

Searchable directory of ABAP keywords with links to the SAP ABAP Keyword Documentation.

Live at https://kalpabehera.in/abap-keywords/ (embedded) and https://kalpabehera.in/abap-keyword/ (this `abap-keyword` branch).

Entries are served from the `{prefix}abap_atlas` table in the WordPress database by `api.php`; `index.html` is only the page shell.

Answers are cached in `wp-content/cache/abap-atlas/`. After re-importing the table, bump `ATLAS_DATA_VERSION` in `api.php` (and `API_V` in `index.html`).
