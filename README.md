# BBMS (Signup-enabled)
This version removes the public "Users" management page and instead adds a **Sign up** option on the login page so new users can register themselves.

## Important files
- `config.php` - set DB credentials and Twilio if needed.
- `init.sql` - create DB + default admin (admin@example.com / admin123).
- `public/index.php` - login page + Sign up modal.
- `public/*` - dashboard, donors, donations, requests, screened, sms pages.
- `public/api/users.php` - handles signup (`action=create`) without requiring a session.

## Setup
1. Import `init.sql` into MySQL.
2. Edit `config.php` with your DB credentials.
3. Place the folder `bbms_signup` under your web server root.
4. Open `/bbms_signup/public/index.php` in the browser.

If the default admin login doesn't work (possible due to missing DB import or different password hash behavior), use the Sign up link to create a fresh account.
