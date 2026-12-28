PETOPIA - XAMPP SETUP
=====================

1. Install and open XAMPP. Start Apache and MySQL.
2. Extract the petopia folder into: C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin
4. Import database.sql (or open SQL tab and paste its contents).
5. Check config.php. Default XAMPP MySQL username is root and password is blank.
6. Open http://localhost/petopia/
7. Register a normal user account.
8. To make that account admin, run this in phpMyAdmin SQL tab:
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
9. Log out and log in again. Admin dashboard appears in navigation.

IMPORTANT
- Create a writable uploads folder if it does not exist. The app attempts to create it.
- Uploaded images are limited to JPG, PNG and WEBP, max 4 MB each, up to 5.
- Change database credentials before hosting online. Use HTTPS and configure secure
  session cookies, rate limits, backups and email verification before production.
- This is a learning/MVP project. Contact seller opens WhatsApp using the phone saved
  in the user's profile. Replace example contact details on contact.php.
- Use safe, responsible rehoming practices. Meet in a safe public place with a trusted
  adult and verify the animal's health and ownership documents.

PROJECT FILES
config.php       Database connection and session
includes.php     Authentication helpers, CSRF and upload validation
index.php        Home page
buy.php          Search and filter approved listings
sell.php         Submit a listing for admin approval
details.php      Pet detail, favourite and inquiry form
register.php     Account registration
login.php        Login with password_verify
dashboard.php    User listings, favourites and inquiries
admin.php        Admin statistics and listing moderation
contact.php      Contact form
database.sql     MySQL schema and sample listing instructions
assets/          CSS and JavaScript
uploads/         Created automatically for listing images

NOTES
- All database reads/writes use PDO prepared statements.
- Output is escaped with htmlspecialchars to reduce XSS risk.
- Forms use session CSRF tokens.
- Passwords use password_hash / password_verify.
- This starter includes create/read/delete listings; editing, chat-style messaging,
  reported listings, category administration and email delivery are not yet included.
  They are sensible next development steps after the core site is running.
