# FoundIt Campus

FoundIt Campus is a web-based lost and found system for a university campus. Students register, report items they lost or found, browse what other students have reported, and claim an item that belongs to them. An admin area lets staff see totals, the latest reports and the list of accounts.

## Features

- Registration and login with sessions and hashed passwords
- Report a lost or found item, with an optional photo (JPG, PNG or WEBP)
- Browse reported items and filter by lost or found
- Claim an item; the student who reported it approves or rejects the claim
- Notifications for new claims, claim decisions and AI matches
- AI matching of lost and found items through the Groq API
- Admin dashboard: totals, latest reports, a list of registered users, and the full item list

## Technologies

- PHP, no framework
- MySQL / MariaDB
- HTML and CSS
- Groq API for AI matching

## Requirements

- XAMPP with Apache, PHP and MySQL
- A Groq API key, only if you want AI matching

## Running it on XAMPP

1. Clone the repository into the XAMPP web root. The folder can be named anything; `foundit` is just the example used below:

   ```
   C:\xampp\htdocs\foundit
   ```

   Every link in the project is relative, so it runs from any folder name under `htdocs`.

2. Start Apache and MySQL from the XAMPP control panel.

3. Import the database. In phpMyAdmin choose Import and select `foundit_campus_schema.sql`. It creates the database `foundit_campus_db` and the five tables: `users`, `items`, `claims`, `notifications`, `ai_matches`.

4. The database settings live in `config/database.php`. The copy in the repository already holds the XAMPP defaults: host `localhost`, user `root`, empty password, database `foundit_campus_db`. If your MySQL setup is different, copy the template and edit it:

   ```
   copy config\database.example.php config\database.php
   ```

   Then set `$username`, `$password` and the other values in `config/database.php`.

5. Optional, for AI matching: create `config/groq_secret.php` inside the project with this content:

   ```php
   <?php return "YOUR_GROQ_API_KEY";
   ```

   `ai/run_matching.php` looks for that file first and falls back to `D:\xampp\private\groq_secret.php`, so either location works. Without a key the report still saves; only the AI matching step is skipped.

6. Open <http://localhost/foundit/> and register an account.

7. To use the admin area, make your account an admin. Registration always creates a `user`, so promote it in phpMyAdmin (SQL tab) or the MySQL console:

   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
   ```

   Replace the email with the one you registered with.

To check the database connection on its own, open <http://localhost/foundit/config/test_db.php>. It prints whether the connection works.

Uploaded photos are saved in `uploads/items/`. The folder is part of the repository and has to stay writable by Apache.

## Project Structure

```
foundit/
├── index.php                  Home page: login and register
├── dashboard.php              Dashboard after login
├── foundit_campus_schema.sql  Database schema
├── assets/
│   └── css/
│       └── style.css          The single stylesheet for every page
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── admin/
│   ├── index.php              Admin dashboard: totals and latest reports
│   ├── items.php              All items, filterable by type and status
│   └── users.php              List of registered accounts
├── user/
│   ├── items.php              Browse and filter reported items
│   ├── add_item.php           Report a lost or found item
│   ├── claim.php              Claim an item
│   ├── manage_claims.php      Approve or reject claims on your items
│   ├── my_claims.php          Claims you have made
│   └── notifications.php      Your notifications
├── ai/
│   ├── matches.php            List of AI matches
│   ├── match_items.php        Run the matching for one pair
│   ├── run_matching.php       Groq API call and match storage
│   └── test_groq.php          Small check that the Groq key works
├── config/
│   ├── database.example.php   Template for the local database settings
│   ├── database.php           MySQL connection
│   └── test_db.php            Connection check page
├── docs/                      Diagrams (PDF)
└── uploads/
    └── items/                 Uploaded item photos
```

## Styling

All styling lives in `assets/css/style.css`. Every page links that one file and carries no style block of its own.

Each page scopes its layout with one class on the `<body>` tag, for example `<body class="page-items">` or `<body class="page-login">`, and the stylesheet has a matching section for each. That keeps one page's rules from reaching another page that uses the same class names.

The palette is the same everywhere: page background `#f1f5f9`, primary blue `#2563eb`, muted text `#64748b`, body text `#1e293b`.

## Security

Never commit API keys, passwords or private configuration files. `groq_secret.php`, `.env` files and the local test files are listed in `.gitignore`.
