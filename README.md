# Rayo - User Registration (local XAMPP)

This small project contains a registration form and simple user management pages intended for local development with XAMPP.

Files added/updated:
- `index.html` - public HTML form that submits to `index.php` (kept for compatibility)
- `index.php` - handler that creates users (updated to use Users table)
- `dbconnect.php` - now only creates `$conn` (no side effects)
- `create_user.php` - small CSRF-protected form + handler to create users
- `list_users.php` - simple admin page to list users (no passwords shown)
- `users_table.sql` - CREATE TABLE statement for the `Users` table

Security & admin features
- `login.php` / `logout.php` - simple session-based admin login (checks hashed password in DB)
- Login throttling: `login.php` limits failed attempts (per session) to reduce brute-force.
- CSRF protection: `create_user.php`, `login.php` and admin actions use CSRF tokens.
- `admin_actions.php` - admin-only endpoints to promote/demote/delete users (CSRF protected).

DB-backed login attempt tracking
- A `login_attempts` table is included in `users_table.sql` to track login attempts by username and IP address.
- `login.php` now uses the database to count failed attempts in the last 15 minutes and blocks further attempts when the threshold is reached. Successful logins are recorded and recent failed attempts for that user/IP are cleared.

Setup (local):
1. Start XAMPP (Apache + MySQL).
2. Create the database `library_db` if it does not exist.
3. Import `users_table.sql` into `library_db` (phpMyAdmin or mysql client).
4. Place these files under `htdocs/rayo`.
5. Visit `http://localhost/rayo/create_user.php` to create test users.
6. Visit `http://localhost/rayo/list_users.php` to view users.

Security notes:
- Passwords are hashed using `password_hash()`.
- CSRF token is implemented for `create_user.php` and `index.php` should be updated similarly if used.
- `dbconnect.php` exposes DB credentials in plain text (for local dev). Use environment variables and secure storage in production.

If you want, I can:
- Add CSRF protection to `index.php` and `index.html` as well.
- Convert DB access to PDO.
- Add server-side uniqueness checks (already implemented in `create_user.php`).
- Add client-side validation improvements.
