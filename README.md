# ⚡ TaskFlow – Advanced To-Do List Management System

A full-stack PHP 8 + MySQL web application with Bootstrap 5, AJAX task management, drag & drop, dark mode, analytics, and a calendar view.

---

## 🚀 Setup Instructions (XAMPP)

### Step 1 – Copy Project
Copy the `taskflow` folder to:
```
C:\xampp\htdocs\taskflow\
```

### Step 2 – Import Database
1. Start **XAMPP** → Start **Apache** and **MySQL**
2. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
3. Click **Import** → Choose `database/taskflow.sql` → Click **Go**

### Step 3 – Configure Database
Edit `config/database.php` if your MySQL credentials differ:
```php
private static string $username = 'root';   // your MySQL username
private static string $password = '';        // your MySQL password
```

### Step 4 – Access the App
Open your browser and go to:
```
http://localhost/taskflow
```

---

## 📁 Folder Structure
```
taskflow/
├── app/
│   ├── Controllers/    → AuthController, TaskController, DashboardController, ProfileController
│   ├── Models/         → User, Task, Category
│   └── Views/          → auth/, dashboard/, tasks/, profile/, partials/
├── api/                → tasks.php, profile.php  (AJAX endpoints)
├── config/             → config.php, database.php, session.php
├── database/           → taskflow.sql
├── public/
│   ├── css/            → style.css, auth.css
│   ├── js/             → app.js, tasks.js, dashboard.js, calendar.js
│   ├── images/         → favicon.svg
│   └── uploads/profiles/ → user avatars
├── index.php           → Front controller / router
└── .htaccess           → URL rewriting
```

---

## ✨ Features

| Feature | Details |
|---|---|
| **Authentication** | Register, Login, Remember Me (30 days), Forgot/Reset Password, Brute-force lockout |
| **Task Management** | Create, Edit, Delete, Complete, Priority (Low/Medium/High), Status, Due Date/Time, Notes |
| **Categories** | 5 default categories per user, color-coded in sidebar |
| **Drag & Drop** | SortableJS – reorder tasks, persisted to DB |
| **Live Search** | Debounced AJAX search across title & description |
| **Filters & Sort** | By status, priority, category, due date |
| **Dashboard** | Animated stat cards, Chart.js doughnut + bar chart, progress bar, recent activity |
| **Calendar** | FullCalendar.js – tasks shown as events by due date |
| **Dark Mode** | Full dark/light toggle, persisted per-user in DB |
| **Real-time Clock** | Live clock in top navbar |
| **Notifications** | Due today & overdue task alerts in bell dropdown |
| **Profile** | Avatar upload (5MB, JPG/PNG/WebP), bio, password change |
| **Toast Messages** | Animated Bootstrap toasts for all AJAX actions |
| **CSRF Protection** | All forms & AJAX requests verified |
| **XSS Protection** | `htmlspecialchars()` on all output |
| **SQL Injection** | PDO prepared statements throughout |
| **Mobile Responsive** | Collapsible sidebar, responsive grid at all breakpoints |

---

## 🔧 Configuration

### Email (Forgot Password)
By default the reset link is displayed on screen (dev mode).  
To enable real emails, edit `config/config.php`:
```php
define('MAIL_ENABLED',  true);
define('MAIL_HOST',     'smtp.gmail.com');
define('MAIL_USERNAME', 'you@gmail.com');
define('MAIL_PASSWORD', 'your_app_password');
```

### Production Checklist
- [ ] Set `APP_ENV` to `'production'` in `config/config.php`
- [ ] Set `APP_URL` to your domain
- [ ] Enable HTTPS and uncomment redirect in `.htaccess`
- [ ] Set `secure: true` on session cookie in `config/session.php`
- [ ] Configure SMTP email
- [ ] Set strong MySQL password

---

## 🛠 Tech Stack

- **Backend:** PHP 8.x, PDO/MySQL
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, Animate.css
- **Charts:** Chart.js 4
- **Calendar:** FullCalendar 6
- **Drag & Drop:** SortableJS
- **Typography:** Inter (Google Fonts)
- **Server:** Apache (XAMPP/WAMP)
