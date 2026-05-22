# SIS Portal — Student Information System (Activity 4)

A PHP + MySQL Student Information System with full User Authentication, Password Recovery, and User Management.

---

## Requirements
- PHP 8.0+ with PDO and PDO_MySQL extensions
- MySQL / MariaDB 10.x+
- Web server (Apache/Nginx) or PHP built-in server

---

## Setup Instructions

### 1. Import the Database
Open phpMyAdmin (or your MySQL client) and import:
```
student_information_system.sql
```
This creates:
- All original tables (`students`, `courses`, `departments`, `enrollments`, `instructors`, views, triggers)
- A new `users` table for system accounts
- A default **Administrator** account

### 2. Configure Database Connection
Edit **`sis/includes/Database.php`** and set your MySQL credentials:
```php
public string $host     = 'localhost';
public string $dbname   = 'student_information_system';
public string $username = 'root';
public string $password = '';         // ← your MySQL password
```

### 3. Run the Application
```bash
cd sis/
php -S localhost:8000
```
Then open: **http://localhost:8000**

---

## Default Login Credentials
| Username | Password  | Role          |
|----------|-----------|---------------|
| admin    | admin123  | Administrator |

> **Note:** The `admin` password is stored as a bcrypt hash in the database. If import gives a hash mismatch, manually run:
> ```sql
> UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';
> ```
> (This hash = `admin123` using Laravel's default bcrypt. Or use PHP's `password_hash('admin123', PASSWORD_DEFAULT)` to generate a fresh one.)

---

## Modules

| URL | Module | Auth Required |
|-----|--------|---------------|
| `?page=login` | User Authentication | No |
| `?page=forgot_password` | Password Recovery | No |
| `?page=dashboard` | Dashboard | Yes |
| `?page=reports` | Report Generator | Yes |
| `?page=user_management` | User Management | Yes (Admin only) |
| `?page=about` | About the Program | No |

---

## User Management Features
- **Add Account** — Create new system users with role, email, security question
- **Update Profile** — Edit name, email, role, security question, and optionally reset password
- **Activate / Deactivate** — Toggle account status (cannot deactivate your own account)
- **Delete Account** — Permanently remove a user (cannot delete your own account)
- **Account List / Search** — Search by name/username/email, filter by role or status

---

## Password Recovery Flow
1. Go to **Forgot Password** from the login page
2. Enter your **email address**
3. Answer your **security question**
4. Set and confirm a **new password**
5. Password is updated in the database immediately — no email needed

---

## File Structure
```
sis/
├── index.php                        # Main router + all POST handlers
└── includes/
    ├── Database.php                 # Public MySQL connection class (PDO)
    ├── header.php                   # Global header, nav, CSS
    ├── footer.php                   # Global footer
    ├── page_login.php               # Login form
    ├── page_forgot_password.php     # Password recovery form
    ├── page_dashboard.php           # Dashboard (MySQL data)
    ├── page_reports.php             # Report generator with filters
    ├── page_user_management.php     # Full user CRUD + search
    └── page_about.php               # About the program
```

---

## Security Notes
- Passwords are stored as **bcrypt hashes** (`password_hash` / `password_verify`)
- All SQL queries use **PDO prepared statements** — no SQL injection
- All HTML output uses `htmlspecialchars()` — no XSS
- Session-based authentication with role checks on every protected page
