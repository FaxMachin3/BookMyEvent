# Security upgrade and existing accounts

Run PHP 8.1+ with mysqli/mysqlnd and MySQL/MariaDB. Configure BME_DB_USER and BME_DB_PASSWORD in the web server environment (do not use the database root account). BME_DB_HOST defaults to 127.0.0.1 and BME_DB_NAME to bms. The .env.example is documentation only; it is not automatically loaded. Serve over HTTPS. Behind a TLS proxy, configure HTTPS securely at the trusted web server; do not trust arbitrary forwarded headers.

Back up the database privately. For an existing installation run `php database/migrate-passwords.php` with the same database environment before accepting registrations. This enlarges the password column, adds individual username/email uniqueness, and invalidates legacy plain-text passwords. Resolve any existing duplicate usernames/emails after reviewing the private backup; migration stops rather than deleting conflicting records. They are intentionally never accepted or transparently upgraded: the repository distributed known passwords. Verify account ownership and reset affected users with `php database/reset-password.php USERNAME`, supplying a new 12–72 byte password on standard input. Keep any temporary input file outside Git and delete it afterwards. Existing hashed passwords remain valid.

Fresh installations import database/bms.sql, which now contains no personal records or seeded accounts. Register through the signup form.

Verify: register a new account; inspect a password hash rather than a plain-text value; log out using the POST form; sign in; try quotes and HTML in fields; confirm missing/wrong CSRF tokens return 403 before database writes; confirm protected pages redirect before HTML output. Old plain-text credentials must fail. Password fields must never be repopulated.

The payment pages are historical mockups, not a payment integration. No real payment processing is introduced by this patch. Historical SQL dumps and repository history retain exposed sample data; handle history cleanup separately.
