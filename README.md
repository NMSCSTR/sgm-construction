# SGM Construction Website
## Complete PHP + MySQL Website with Admin Panel

---

## 📁 Project Structure

```
sgm_construction/
├── index.php                  ← Home Page
├── announcements.php          ← Public Announcements Page
├── promotions.php             ← Public Promotions Page
├── database.sql               ← Database setup file (RUN THIS FIRST)
├── includes/
│   ├── db.php                 ← Database connection config
│   └── auth.php               ← Session/auth helper
├── assets/
│   ├── css/
│   │   ├── style.css          ← Main website styles
│   │   └── admin.css          ← Admin panel styles
│   └── js/
│       └── main.js            ← JavaScript
└── admin/
    ├── login.php              ← Admin Login Page
    ├── logout.php             ← Logout handler
    ├── dashboard.php          ← Admin Dashboard
    ├── announcements.php      ← Manage Announcements (CRUD)
    ├── promotions.php         ← Manage Promotions (CRUD)
    └── home-content.php       ← Edit Home Page Content
```

---

## ⚙️ Setup Instructions

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server: Apache (XAMPP / WAMP) or Nginx

---

### Step 1: Set Up the Database

1. Open **phpMyAdmin** (usually at http://localhost/phpmyadmin)
2. Click **"Import"** tab
3. Choose the file: `database.sql`
4. Click **"Go"** to import

This will create:
- Database: `sgm_construction`
- Tables: `admins`, `announcements`, `promotions`, `home_content`
- Sample data for all tables

---

### Step 2: Configure Database Connection

Open `includes/db.php` and update if needed:

```php
define('DB_HOST', 'localhost');   // Your MySQL host
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
define('DB_NAME', 'sgm_construction');
```

---

### Step 3: Place Files in Web Root

Copy the `sgm_construction` folder to:
- **XAMPP**: `C:/xampp/htdocs/sgm_construction/`
- **WAMP**: `C:/wamp64/www/sgm_construction/`

---

### Step 4: Access the Website

- **Home Page**: http://localhost/sgm_construction/
- **Announcements**: http://localhost/sgm_construction/announcements.php
- **Promotions**: http://localhost/sgm_construction/promotions.php
- **Admin Login**: http://localhost/sgm_construction/admin/login.php
- **Setup Page**: http://localhost/sgm_construction/setup.php *(run once, then delete)*

---

## 🔐 Admin Login Credentials

| Username | Password  |
|----------|-----------|
| admin    | admin123  |

> ✅ Login works immediately after importing `database.sql` — no extra setup needed!
> To change username/password: log in → **Account Settings** in the sidebar.

---

## 🔑 Admin Panel Features

Once logged in to the Admin Dashboard, you can:

| Feature | Description |
|---------|-------------|
| 📢 Announcements | Add, Edit, Delete company announcements |
| 🏷️ Promotions | Add, Edit, Delete promos with ₱ Peso pricing |
| 🏠 Home Content | Edit hero text, about section, contact info |
| 📊 Dashboard | View statistics and recent entries |

---

## 💡 Key Features

- ✅ Responsive design (mobile + desktop)
- ✅ Secure admin login with PHP password_hash()
- ✅ Full CRUD operations (Create, Read, Update, Delete)
- ✅ Philippine Peso (₱) pricing format
- ✅ Promotion expiry date tracking
- ✅ SQL injection protection (prepared statements)
- ✅ Construction-themed professional design
- ✅ Sample data included

---

## 🎨 Design Info

- **Fonts**: Barlow Condensed (headings) + Barlow (body) from Google Fonts
- **Colors**: Dark navy (#1A1A2E) + Gold/Amber (#E8A020) + White
- **Theme**: Industrial / Construction aesthetic

---

## 📝 Notes

- All prices are stored as DECIMAL(12,2) in the database
- Enter `0` as price to display "FREE" on the website
- Promotions with past `valid_until` dates show as "Expired"
- The home content table stores a single row (editable by admin)

---

*SGM Construction Website — Built with PHP & MySQL*
