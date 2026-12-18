# Dolphin CRM

INFO2180 Project 2 - a simple CRM where users can log in, add contacts, view contact details and add notes. Admins can also add users and see the list of users. Everything loads with AJAX (fetch) so the page never refreshes.

Default login: **admin@project2.com** / **password123**

## Setup

1. Start Apache and MySQL in XAMPP.
2. Put the `info2180-finalproject` folder in `htdocs`.
3. In phpMyAdmin go to Import and run `schema.sql` (or `mysql -u root -p < schema.sql`).
4. Go to http://localhost/info2180-finalproject

If your MySQL user/password isn't root with no password, make a `config.local.php` file next to `config.php`:

```php
<?php
return ['user' => 'your_user', 'pass' => 'your_password'];
```

It's in .gitignore so it won't get pushed.

## Folders

- `includes/` - database connection, helper functions and login checks
- `views/` - the pages (loaded into the main area with fetch)
- `api/` - handles form submits and buttons, returns JSON
- `js/app.js` - page loading, form submits, filters and buttons
- `css/styles.css` - styling

## Security

- Passwords hashed with `password_hash()` and checked with `password_verify()`
- Password regex: 8+ characters with a number and a capital letter
- Prepared statements for every query
- Inputs trimmed, tags stripped and validated; output escaped with `htmlspecialchars()`
- Users page and Add User are checked on the server so only Admins can use them
