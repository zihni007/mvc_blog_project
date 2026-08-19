# MVC Blog Platform

A full-stack blog web application built from scratch in PHP — no framework used. Implements the MVC (Model-View-Controller) design pattern manually, including a custom router, authentication system, and admin panel.

---

## Features

- **User Authentication** — Register, login, and logout with hashed passwords (`password_hash`)
- **Role-Based Access** — Admin and regular user roles; admins can manage all content
- **Post Management** — Create, edit, delete, and publish/draft blog posts with slug-based URLs
- **Category System** — Assign categories to posts; browse posts by category
- **Comment System** — Logged-in users can comment on posts
- **Search** — Full-text search across published posts
- **Pagination** — Posts listed with pagination (10 per page)
- **Admin Panel** — Dedicated dashboard to manage posts, categories, and users
- **CSRF Protection** — All forms protected with CSRF tokens
- **Flash Messages** — User-friendly success/error feedback on all actions

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (vanilla, no framework) |
| Database | MySQL via PDO |
| Frontend | HTML, CSS |
| Server | Apache with `.htaccess` URL rewriting |
| Architecture | Custom MVC (Router, BaseController, BaseModel) |

---

## Project Structure

```
mvc_blog/
├── app/
│   ├── Controllers/      # AuthController, PostController, AdminController, ...
│   ├── Models/           # UserModel, PostModel, CommentModel, CategoryModel
│   └── Views/            # PHP templates (posts, auth, admin, layouts)
├── core/
│   ├── Router.php        # Custom URL router (GET/POST, dynamic params)
│   ├── BaseController.php
│   ├── BaseModel.php
│   ├── Database.php      # PDO singleton
│   └── CSRF.php          # Token generation & validation
├── config/
│   └── database.php      # DB credentials
├── .htaccess             # URL rewriting
└── index.php             # Application entry point
```

---

## Setup

1. Clone or download the repository
2. Import the database schema (MySQL)
3. Edit `config/database.php` with your DB credentials
4. Place in your Apache `www` folder and enable `mod_rewrite`
5. Visit `http://localhost/mvc_blog/`

---

## What I Learned

- How MVC architecture works under the hood
- Building a custom router with regex pattern matching
- Secure password storage and session-based authentication
- CSRF attack prevention
- PDO for safe parameterized database queries
- Slug generation and URL routing
- Role-based access control
