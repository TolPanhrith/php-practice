# Library Pro — Library Management System (PHP + MySQL/XAMPP)

## Setup (XAMPP)

1. Copy the `Library-Management-System` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, create/select the database, then import
   `Database/library.sql` (Import tab → choose file → Go). This creates the
   `library_management` database with tables: users, categories, authors,
   books, members, borrowings — plus sample data.
4. Check `Database/database.php` — defaults are `host=localhost`, `user=root`,
   `password=''` (standard XAMPP). Edit if your setup differs.
5. Visit `http://localhost/Library-Management-System/` in your browser.
   You'll be redirected to the login page.
6. Click **Register** to create your first admin account, then log in.

## Structure
Matches the folder layout you specified: Authentication, Dashboard, Books,
Categories, Authors, Members, Borrow, Return, Search, Filter, Database,
Assets, Includes, plus a root `index.php` router.

## Notes
- All pages use PDO prepared statements.
- `Authentication/auth_check.php` protects every internal page — unauthenticated
  users are redirected to login.
- Issuing a book automatically decrements `available_copies`; returning a book
  increments it back (see `Borrow/borrow_controller.php` and
  `Return/return_controller.php`).
- Dashboard design (purple sidebar, stat cards, tables) mirrors the reference
  screenshot.
