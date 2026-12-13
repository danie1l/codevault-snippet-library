# InfinityFree deployment

The GitHub Actions workflow creates a ready-to-upload ZIP and a MySQL database export.

1. Open the repository's **Actions** tab.
2. Open the latest successful **Build CodeVault deployment package** run.
3. Download the **CodeVault-Deployment** artifact and extract it.
4. In InfinityFree phpMyAdmin, select the CodeVault database and import `database.sql`.
5. Upload the extracted package contents into a folder such as `htdocs/codevault/`.
6. Open `app_core/.env` and replace only the five database placeholders: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.
7. Visit the folder URL.

Keep `app_core` private. Its included `.htaccess` denies direct web access. Never publish your real database password or use demo accounts for private information.
