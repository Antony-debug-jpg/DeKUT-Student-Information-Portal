# DeKUT Student Information Portal

A PHP/MySQL semester-project implementation with a public university-style website, student registration and login, student dashboard, profile updates, and administrator student-record CRUD/search.

## Requirements
- XAMPP (Apache, PHP 8+, MySQL/MariaDB)
- Modern web browser

## Installation
1. Copy the `dekut-student-portal` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Check `config/database.php` (default XAMPP root account has an empty password).
6. Open `http://localhost/dekut-student-portal/`.
7. Create an administrator once at `http://localhost/dekut-student-portal/setup_admin.php`.
8. **Immediately delete `setup_admin.php` after creating the administrator.**
9. Sign in using the administrator account, then create student accounts through registration.

## Roles and permissions
- Student: view dashboard, view/update own profile.
- Administrator: view/search all student records, edit records, delete student accounts (not the current admin account).

## Important before public deployment
- Replace localhost URLs in `includes/header.php`, `includes/footer.php`, `robots.txt`, and `sitemap.xml` with the real HTTPS domain.
- Replace demonstration programme/contact information with verified institutional information.
- Use the host's database credentials, HTTPS, secure cookie settings, backups and least-privilege database account.
- Keep setup scripts out of production; `setup_admin.php` must be deleted after first use.
- Review the institution's branding and permission requirements before publishing the university name or crest.
- Private pages must remain protected; do not add student data to public search indexes.

## Security included
PDO prepared statements, password hashing, session ID regeneration at login, role checks, output escaping, and CSRF protection on state-changing forms. This is a teaching project baseline, not a substitute for a production security review.
