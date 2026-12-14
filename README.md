# PTUT Library Management System (Project #101)

### Punjab Tianjin University of Technology (PTUT)
**Department of Software Engineering Technology**  
**Course:** Project 1 (Lab)  
**Supervising Professor:** Dr. Zaigham Mushtaq  
**Lead Student Developer:** Muhammad Arshad (Roll No: 24-ST-072)  
**Specialization:** Software Development / Database Management  

---

## 📖 Executive Summary & Problem Discovery

Traditional university libraries rely on manual registers and spreadsheets to track book circulation, member records, shelf assignments, and overdue fines. Manual processes often suffer from:
1. Record duplication and transcription errors.
2. Unclear book availability status leading to unnecessary counter queries.
3. Inefficient loan tracking and delays in identifying overdue books.
4. Calculation mistakes in assessing overdue penalties.
5. Labor-intensive manual report generation.

This **Library Management System** delivers a centralized, web-based digital solution designed for librarians and university students, featuring automated availability tracking, transaction auditing, and algorithmic fine computation.

---

## 🏛️ Technical Stack Architecture

As specified in the **5th-Semester Technical Stack Architecture**:
- **Frontend Layers:** HTML5, CSS3, Modern JavaScript (ES6+), Bootstrap 5.3, Font Awesome 6 Icons, Chart.js 4.
- **Backend Layers:** PHP 8.x with PDO (PHP Data Objects) and prepared statements.
- **Database Layer:** MySQL / MariaDB (InnoDB engine with foreign key constraints, indexes, and UTF-8 encoding).
- **Environment:** XAMPP (Apache + MySQL/phpMyAdmin) on Windows.
- **Theme:** Clean, modern Light Theme with custom design tokens, soft gradients, and university branding.

---

## 🚀 4-Month Implementation Milestone Roadmap

| Milestone | Deliverables | Status |
|---|---|---|
| **Month 1** | Requirements analysis, database design, ER diagram, system flowchart, and user interface design | ✅ Completed |
| **Month 2** | Book management, student/member management, login system, and MySQL database integration | ✅ Completed |
| **Month 3** | Book issue/return module, book availability tracking, fine calculation, and search functionality | ✅ Completed |
| **Month 4** | Testing, bug fixing, reports/dashboard, documentation, and final project deployment | ✅ Completed |

---

## ✨ Core System Capabilities

### 1. Online Public Access Catalog (OPAC) & Student Self-Service (`index.php`)
- Real-time book discovery by Title, Author, Category, or ISBN.
- Dynamic stock availability indicators: `Available`, `Low Stock`, `Out of Stock`.
- Precise physical location metadata: Shelf ID and Rack assignment.
- Student self-service status lookup: Enter Roll Number (e.g. `24-ST-072`) to view active loans, due dates, and pending fines.

### 2. Administrative & Staff Dashboard (`dashboard.php`)
- Real-time KPI summary: Total Unique Titles, Physical Stock, Books on Loan, Overdue Count, Active Students, and Unpaid Fines.
- Overdue urgency alert banner with direct settlement link.
- Interactive Chart.js visualizations: Monthly circulation trends (Issues vs. Returns) and category breakdown.
- Live system audit activity stream.

### 3. Book Inventory CRUD (`books.php`, `book_add.php`, `book_edit.php`, `book_view.php`)
- Comprehensive metadata: ISBN, Title, Author, Category, Publisher, Year, Edition, Copies, Shelf, and Abstract.
- Auto-ISBN generator utility.
- Safe deletion protection preventing deletion of books currently on loan.
- Individual book ledger displaying lifetime circulation records.

### 4. Student & Member Directory (`students.php`, `student_add.php`, `student_edit.php`, `student_view.php`)
- Full academic profile tracking: Roll Number, Full Name, Email, Contact, Department, Semester, Session.
- Enforced borrowing quota (`max_books_allowed = 3`).
- Account status management (`Active`, `Suspended`, `Graduated`).
- Member profile ledger with active loans and overdue balance.

### 5. Automated Circulation Module (`issue_book.php`, `return_book.php`, `issued_books.php`)
- **Issuance Verification:** Validates student standing, checks borrowing ceiling, confirms physical shelf stock, calculates due date (+14 days), and decrements `available_copies`.
- **Return & Fine Calculation:** Dynamic date-differencing algorithm computes days late and calculates penalty (`Days Late × Rs. 10.00/day`).
- **Settlement Recording:** Records payment as `Paid`, `Unpaid`, or `Waived`, restocks physical book (`available_copies + 1`), and updates status to `Returned`.

### 6. Institutional Analytics & Reporting (`reports.php`)
- Circulation activity, Overdue penalty collections, and Complete Inventory stock audit.
- Date range filtering.
- One-click **CSV export** and **print-ready layout** with formal academic signatures block (Dr. Zaigham Mushtaq & Muhammad Arshad).

### 7. Interactive ER Diagram & Roadmap (`system_docs.php`)
- Visual relational schema mapping all tables, primary keys, and foreign key relationships.
- Complete system flowcharts for student OPAC, issue workflows, and return transactions.

---

## 🔑 Default Sign In Credentials

- **Admin Account:** `admin` / `admin123` (Dr. Zaigham Mushtaq)
- **Librarian Account:** `librarian` / `admin123` (Muhammad Arshad)

---

## 📁 Repository Structure

```
library management/
├── config/
│   └── db.php                  # PDO connection & central helper functions
├── database/
│   ├── library_db.sql          # Complete MySQL schema & seed data
│   └── live_state.json         # Reactive store for instant preview
├── assets/
│   ├── css/
│   │   └── style.css           # Custom light theme design system
│   ├── js/
│   │   ├── main.js             # Client interactivity, dynamic fine calculator
│   │   └── chart-init.js       # Chart.js initialization
│   └── images/
│       ├── ptut-logo.svg       # Official PTUT University vector emblem
│       └── default-avatar.svg  # User avatar placeholder
├── includes/
│   ├── header.php              # Shared responsive navigation header
│   ├── sidebar.php             # Unified sidebar with active indicator
│   ├── footer.php              # Academic footer credits
│   └── auth_check.php          # Session security & role guards
├── api/
│   ├── search_books.php        # JSON book lookup endpoint
│   └── search_students.php     # JSON student lookup endpoint
├── index.php                   # Public Student OPAC & Catalog Portal
├── login.php                   # Staff & Librarian Sign In
├── logout.php                  # Session termination
├── dashboard.php               # Administrative Analytics Dashboard
├── books.php                   # Books inventory table & filters
├── book_add.php                # Add new book with auto ISBN generator
├── book_edit.php               # Edit book & adjust stock copies
├── book_delete.php             # Safe book deletion handler
├── book_view.php               # Book metadata & loan history
├── categories.php              # Academic categories management
├── students.php                # Student directory & borrowing quotas
├── student_add.php             # Enroll new student member
├── student_edit.php            # Edit student details & status
├── student_delete.php          # Safe student deletion handler
├── student_view.php            # Student profile & loan history
├── issue_book.php              # Book issuance interface
├── return_book.php             # Book return & fine calculation
├── issued_books.php            # Master circulation ledger
├── fines.php                   # Overdue & fine collection
├── reports.php                 # Reporting & CSV/Print exports
├── settings.php                # Institutional & fine configuration
├── system_docs.php             # ER Diagram & Project #101 Roadmap
├── server.js                   # Standalone Node.js preview server
├── package.json                # Project manifest
├── run_demo.bat                # 1-click Windows batch launcher
├── INSTALLATION_GUIDE.md       # XAMPP step-by-step setup guide
└── README.md                   # Complete documentation
```
