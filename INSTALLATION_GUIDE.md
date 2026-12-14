# PTUT Library Management System - Deployment & Installation Guide

**University:** Punjab Tianjin University of Technology (PTUT), Lahore  
**Department:** Department of Software Engineering Technology  
**Subject:** Project 1 (Lab)  
**Supervising Professor:** Dr. Zaigham Mushtaq  
**Student Developer:** Muhammad Arshad (Roll No: 24-ST-072)  
**Project Category:** Software Development / Database Management  

---

## 1. System Requirements

- **Web Server:** Apache 2.4+ (Included in XAMPP)
- **Programming Language:** PHP 7.4 / 8.0 / 8.1 / 8.2 / 8.3
- **Database Engine:** MySQL 5.7+ or MariaDB 10.4+ (InnoDB Engine)
- **Database Management Tool:** phpMyAdmin
- **Browser:** Google Chrome, Microsoft Edge, Mozilla Firefox, or Safari
- **Alternative Quick Preview:** Node.js v16+ (Optional for zero-config live preview)

---

## 2. Installation via XAMPP (Primary Academic Deployment)

### Step 1: Copy Project Folder to XAMPP
Copy the entire `library management` folder into your XAMPP web root directory:
```
C:\xampp\htdocs\library-management
```

### Step 2: Start Apache and MySQL Services
1. Launch the **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`).
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.
4. Ensure both services show green status indicators.

### Step 3: Import the MySQL Database
1. Open your web browser and navigate to:
   ```
   http://localhost/phpmyadmin
   ```
2. In the top navigation menu, click **Import**.
3. Click **Choose File** (or Browse) and select:
   ```
   C:\xampp\htdocs\library-management\database\library_db.sql
   ```
4. Scroll to the bottom and click **Import** (or **Go**).
5. phpMyAdmin will execute the script, create the `library_db` database, and seed all initial tables, admin credentials, books, categories, and student members.

### Step 4: Verify Database Connection (`config/db.php`)
The default XAMPP credentials are automatically configured:
- **Host:** `127.0.0.1` / `localhost`
- **Username:** `root`
- **Password:** ` ` *(empty string)*
- **Database:** `library_db`
- **Port:** `3306`

If your MySQL root user has a custom password, open `config/db.php` and set:
```php
define('DB_PASS', 'your_custom_password');
```

### Step 5: Launch the Application
- **Public Student OPAC Catalog:**
  ```
  http://localhost/library-management/
  ```
- **Staff / Librarian Sign In:**
  ```
  http://localhost/library-management/login.php
  ```
- **Executive Dashboard:**
  ```
  http://localhost/library-management/dashboard.php
  ```

---

## 3. Default Login Credentials

| Role | Username | Email | Default Password | Name |
|---|---|---|---|---|
| **System Administrator** | `admin` | `zaigham@ptut.edu.pk` | `admin123` | Dr. Zaigham Mushtaq |
| **Librarian / Staff** | `librarian` | `arshad.24st072@ptut.edu.pk` | `admin123` | Muhammad Arshad (24-ST-072) |

---

## 4. Quick Standalone Node.js Preview (Alternative Zero-Config Mode)

If you wish to test or demonstrate the application without starting Apache/MySQL:
1. Open a terminal or Command Prompt in the project folder.
2. Run:
   ```bash
   node server.js
   ```
   *or simply double-click `run_demo.bat`.*
3. Open `http://localhost:8080` in your browser.

---

## 5. Verification Checklist

- [x] **Month 1:** Relational schema, ER diagram, system flowchart, and light UI.
- [x] **Month 2:** Book catalog CRUD, student registry, bcrypt login, and MySQL integration.
- [x] **Month 3:** Circulation issue/return, real-time stock tracking, overdue fine calculation, and live search.
- [x] **Month 4:** Analytical dashboard, Chart.js metrics, CSV & Print audit exports, and academic documentation.
