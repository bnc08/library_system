# 📚 LibraryMS — Library Management System

**CPSU San Carlos Campus**

---

## Project Structure

```
/hris-project
│
├── /client                          # Front-end (The "View")
│   ├── /assets
│   │   ├── /css
│   │   │   └── style.css            # Global design system
│   │   ├── /images                  # Static icons / photos
│   │   └── /js
│   │       ├── main.js              # Entry point
│   │       ├── api.js               # Fetch calls to the server
│   │       └── utils.js             # Helper functions
│   ├── /partials
│   │   ├── sidebar_admin.php        # Reusable admin sidebar
│   │   └── sidebar_user.php         # Reusable user sidebar
│   ├── /views
│   │   ├── admin_dashboard.php
│   │   ├── user_dashboard.php
│   │   ├── manage_books.php
│   │   ├── borrowed_books.php
│   │   ├── search_books.php
│   │   ├── records.php
│   │   └── logs.php
│   └── index.html                   # Login page (entry point)
│
├── /server                          # Back-end (The "Controller/Model")
│   ├── /config
│   │   └── db.php                   # Database connection settings
│   ├── /controllers
│   │   ├── AuthController.php       # Login / logout logic
│   │   └── BooksController.php      # Borrow / return / add logic
│   ├── /models
│   │   ├── Book.php                 # books table queries
│   │   ├── BorrowedBook.php         # borrowed_books table queries
│   │   └── User.php                 # users table queries
│   └── /routes
│       ├── auth.php                 # POST /login
│       ├── borrow.php               # GET  /borrow?id=
│       ├── return.php               # GET  /return?id=
│       └── logout.php               # GET  /logout
│
├── /database                        # SQL scripts and ERD diagrams
│   └── schema.sql
│
└── README.md
```

---

## Setup

1. **Database** — Run `/database/schema.sql` in your MySQL client.
2. **Config** — Edit `/server/config/db.php` with your credentials.
3. **Server** — Serve the project root with PHP (e.g. `php -S localhost:8000`).
4. **Login** — Open `http://localhost:8000/client/index.html`.

### Default credentials

| Role  | Username | Password |
|-------|----------|----------|
| Admin | admin    | admin123 |
| User  | student1 | pass123  |

---

## Design System

- **Colors** — Navy `#0f172a` · Slate `#1e293b` · Amber `#f59e0b`
- **Fonts** — Playfair Display (headings) · DM Sans (body)
- **CSS** — All shared styles live in `/client/assets/css/style.css`
