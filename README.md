# Gera Gear CRM — Laravel / MySQL

This is a Laravel 12 / PHP 8.2+ conversion of the supplied Django CRM. It includes login/logout, admin-created employee accounts, shared contacts, notes, company-wide opportunities, contact search/filtering/sorting, pipeline search/stage filters, pagination, and a dashboard.

## Important behavior change

After login, users land on **Dashboard** (`/dashboard`). The top navigation keeps **Contacts** and **Sales Pipeline** available at all times. The root URL redirects to the dashboard for authenticated users (and Laravel's auth middleware redirects guests to login).

## Install

1. Install PHP 8.2+, Composer, and MySQL 8 (or compatible MariaDB); enable `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, and `bcmath`.
2. Upload this project to your PHP host and run `composer install --no-dev --optimize-autoloader`.
3. Copy `.env.example` to `.env`, set `APP_URL` and the MySQL database credentials, and set a long unique `APP_KEY` using `php artisan key:generate`.
4. Create the empty MySQL database and database user, then run `php artisan migrate --force`.
5. To create the first administrator, temporarily set `CRM_ADMIN_USERNAME`, `CRM_ADMIN_PASSWORD`, and optionally `CRM_ADMIN_NAME` / `CRM_ADMIN_EMAIL` in `.env`, run `php artisan db:seed --force`, then remove `CRM_ADMIN_PASSWORD` from `.env`. The seeded account has administrator privileges.
6. Configure the web server document root to this project's `public/` directory. Ensure `storage/` and `bootstrap/cache/` are writable by the PHP process. Use HTTPS in production.

Employees cannot self-register. An administrator signs in and uses **Create Employee Login**. Employee accounts are not administrators.

## Moving existing Django data

The supplied ZIP contains the Django source but **does not contain the live MySQL database**. The Laravel migrations create a new schema (`users`, `contacts`, `notes`, `opportunities`). The Django schema uses `auth_user`, `crm_contact`, `crm_note`, and `crm_opportunity`; therefore, deploying this code alone does not move existing records.

Before cutover:

1. Back up the Django MySQL database.
2. Export `auth_user`, `crm_contact`, `crm_note`, and `crm_opportunity` from Django's database.
3. Run the Laravel migrations in a separate target database.
4. Import users first, preserving user IDs and mapping Django `first_name` + `last_name` into Laravel `name`, and `is_staff` into `is_admin`. Import contacts next (`user_id` is preserved), then notes and opportunities. Preserve primary keys and foreign keys. Django's `created_by_id` maps to Laravel `created_by_id`.
5. Django password hashes are not directly compatible with Laravel's default password hasher. For a safe migration, set a temporary random password hash for imported accounts and have every employee reset/set a new Laravel password before using the system. Do not copy Django password hashes and assume they will authenticate.

A database export was not included in the upload, so this package cannot migrate actual customer records or verify legacy row counts. If you provide a sanitized SQL dump (or confirm the exact live table structure), a data migration/import script can be added before cutover.

## Notes

- Contacts, notes, and opportunities are shared across authenticated employees, matching the Django implementation.
- Deleting a contact cascades to its notes and opportunities, matching the Django model relationships.
- Opportunity stages are unchanged: New Lead, Initial Contact Made, Quotation Requested, Quote Sent, Follow-up Required, Order Won, Order Lost.
- The dashboard summarizes total contacts, opportunity count, open pipeline value, stage counts, upcoming follow-ups, and recently added contacts.
- This is a source conversion package; it has not been deployed against your production host or live MySQL database. Run it in a staging environment and test before switching users over.
