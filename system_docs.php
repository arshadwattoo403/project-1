<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Academic Architecture & ER Diagram Documentation
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Project Documentation & ER Diagram';
include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-project-diagram text-primary me-2"></i>Academic Architecture & System Specification
        </h4>
        <div class="text-muted small">
            PTUT Department of Software Engineering Technology &bull; Project #101 &bull; Professor: <strong>Dr. Zaigham Mushtaq</strong>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="database/library_db.sql" download class="btn btn-primary-custom">
            <i class="fas fa-database me-1"></i> Download library_db.sql
        </a>
    </div>
</div>

<!-- Project Overview Card matching image instructions -->
<div class="surface-card mb-4">
    <div class="surface-card-header bg-light">
        <h5><i class="fas fa-file-alt text-primary"></i> Project 101 Executive Dossier</h5>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Semester 5 Lab</span>
    </div>
    <div class="surface-card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <h6 class="fw-bold text-dark mb-2">01 | The Core Problem Statement</h6>
                <p class="text-muted small" style="line-height: 1.6;">
                    Traditional library systems rely on manual registers for maintaining book records, student/member information, book issuing, returning, and fine calculations, which can cause errors, data duplication, and difficulty in tracking available books.
                </p>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold text-dark mb-2">02 | Proposed Solution Architecture & Capabilities</h6>
                <p class="text-muted small" style="line-height: 1.6;">
                    A web-based <strong>Library Management System</strong> that allows librarians to manage books, students/members, book issuing and returning, availability status, and fines through a centralized database. The system provides search functionality, automated record updates, and basic reports for library management.
                </p>
            </div>
            <div class="col-12 border-top pt-3">
                <h6 class="fw-bold text-dark mb-2">03 | 5th-Semester Technical Stack Architecture</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fab fa-html5 text-danger me-1"></i> HTML5</span>
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fab fa-css3-alt text-primary me-1"></i> CSS3</span>
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fab fa-js text-warning me-1"></i> Modern JavaScript</span>
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fab fa-php text-primary me-1"></i> PHP 8.x (PDO)</span>
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fas fa-database text-info me-1"></i> MySQL (InnoDB)</span>
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fas fa-server text-warning me-1"></i> XAMPP Environment</span>
                    <span class="badge bg-light text-dark border p-2 px-3"><i class="fab fa-bootstrap text-purple me-1"></i> Bootstrap 5.3</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4-Month Implementation Milestone Roadmap -->
<div class="surface-card mb-4">
    <div class="surface-card-header">
        <h5><i class="fas fa-calendar-alt text-primary"></i> 04 | 4-Month Implementation Milestone Roadmap</h5>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th style="width: 150px;">Timeline</th>
                        <th>Key Deliverables & Technical Milestones</th>
                        <th style="width: 140px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold text-primary">Month 1</td>
                        <td>
                            <strong>Requirements analysis, database design, ER diagram, system flowchart, and user interface design.</strong>
                            <div class="text-muted small mt-1">Light and unique UX wireframes, relational database modeling, and stakeholder user personas (Librarian & Student).</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fas fa-check me-1"></i> Completed</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Month 2</td>
                        <td>
                            <strong>Book management, student/member management, login system, and MySQL database integration.</strong>
                            <div class="text-muted small mt-1">Full CRUD operations for books and students, password hashing, session guards, and PDO prepared statements.</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fas fa-check me-1"></i> Completed</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Month 3</td>
                        <td>
                            <strong>Book issue/return module, book availability tracking, fine calculation, and search functionality.</strong>
                            <div class="text-muted small mt-1">Circulation transaction automation, dynamic fine calculation algorithm (Rs. 10/day), real-time stock availability tracking, and public OPAC live search.</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fas fa-check me-1"></i> Completed</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Month 4</td>
                        <td>
                            <strong>Testing, bug fixing, reports/dashboard, documentation, and final project deployment.</strong>
                            <div class="text-muted small mt-1">Executive analytics dashboard, Chart.js visualizations, CSV and Print exports, error handling, XAMPP compatibility, and full documentation package.</div>
                        </td>
                        <td><span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fas fa-check me-1"></i> Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Database ER Diagram Visualization -->
<div class="surface-card mb-4">
    <div class="surface-card-header">
        <h5><i class="fas fa-sitemap text-primary"></i> Relational Database Schema & Entity-Relationship (ER) Architecture</h5>
        <span class="badge bg-light text-dark border">MySQL / InnoDB</span>
    </div>
    <div class="surface-card-body">
        <p class="text-muted small mb-4">
            The database <code>library_db</code> is normalized with foreign keys to prevent orphan records and maintain complete referential integrity.
        </p>

        <div class="row g-3">
            <!-- Table: categories -->
            <div class="col-md-6 col-lg-4">
                <div class="arch-card">
                    <div class="arch-header"><i class="fas fa-table"></i> categories</div>
                    <ul class="list-unstyled small mb-0">
                        <li><code>id</code> <span class="badge bg-primary-subtle text-primary">PK</span> INT AI</li>
                        <li><code>name</code> VARCHAR(100) UNIQUE</li>
                        <li><code>code</code> VARCHAR(20) UNIQUE</li>
                        <li><code>description</code> TEXT</li>
                        <li><code>created_at</code> TIMESTAMP</li>
                    </ul>
                </div>
            </div>

            <!-- Table: books -->
            <div class="col-md-6 col-lg-4">
                <div class="arch-card border-primary">
                    <div class="arch-header"><i class="fas fa-table"></i> books</div>
                    <ul class="list-unstyled small mb-0">
                        <li><code>id</code> <span class="badge bg-primary-subtle text-primary">PK</span> INT AI</li>
                        <li><code>isbn</code> VARCHAR(20) UNIQUE</li>
                        <li><code>title</code> VARCHAR(255)</li>
                        <li><code>author</code> VARCHAR(255)</li>
                        <li><code>category_id</code> <span class="badge bg-warning-subtle text-warning-emphasis">FK</span> INT</li>
                        <li><code>total_copies</code> INT</li>
                        <li><code>available_copies</code> INT</li>
                        <li><code>shelf_no</code> VARCHAR(50)</li>
                        <li><code>rack_no</code> VARCHAR(50)</li>
                        <li><code>status</code> ENUM</li>
                    </ul>
                </div>
            </div>

            <!-- Table: students -->
            <div class="col-md-6 col-lg-4">
                <div class="arch-card border-primary">
                    <div class="arch-header"><i class="fas fa-table"></i> students</div>
                    <ul class="list-unstyled small mb-0">
                        <li><code>id</code> <span class="badge bg-primary-subtle text-primary">PK</span> INT AI</li>
                        <li><code>roll_no</code> VARCHAR(50) UNIQUE</li>
                        <li><code>full_name</code> VARCHAR(100)</li>
                        <li><code>email</code> VARCHAR(100) UNIQUE</li>
                        <li><code>phone</code> VARCHAR(30)</li>
                        <li><code>department</code> VARCHAR(100)</li>
                        <li><code>semester</code> VARCHAR(20)</li>
                        <li><code>status</code> ENUM</li>
                        <li><code>max_books_allowed</code> INT</li>
                    </ul>
                </div>
            </div>

            <!-- Table: book_issues -->
            <div class="col-md-6 col-lg-6">
                <div class="arch-card border-success">
                    <div class="arch-header"><i class="fas fa-table"></i> book_issues (Circulation Bridge)</div>
                    <ul class="list-unstyled small mb-0">
                        <li><code>id</code> <span class="badge bg-primary-subtle text-primary">PK</span> INT AI</li>
                        <li><code>issue_code</code> VARCHAR(30) UNIQUE</li>
                        <li><code>book_id</code> <span class="badge bg-warning-subtle text-warning-emphasis">FK -> books.id</span></li>
                        <li><code>student_id</code> <span class="badge bg-warning-subtle text-warning-emphasis">FK -> students.id</span></li>
                        <li><code>issue_date</code> DATE</li>
                        <li><code>due_date</code> DATE</li>
                        <li><code>return_date</code> DATE NULL</li>
                        <li><code>status</code> ENUM('Issued', 'Returned', 'Overdue')</li>
                        <li><code>fine_amount</code> DECIMAL(10,2)</li>
                        <li><code>fine_status</code> ENUM('None', 'Unpaid', 'Paid', 'Waived')</li>
                        <li><code>issued_by</code> VARCHAR(100)</li>
                    </ul>
                </div>
            </div>

            <!-- Table: admins & settings -->
            <div class="col-md-6 col-lg-6">
                <div class="arch-card">
                    <div class="arch-header"><i class="fas fa-table"></i> admins & system_settings</div>
                    <ul class="list-unstyled small mb-0">
                        <li><code>admins</code>: id (PK), username, email, password (bcrypt), role, avatar, last_login</li>
                        <li><code>activity_logs</code>: id (PK), user_name, action_type, description, timestamp</li>
                        <li><code>system_settings</code>: id (PK), setting_key, setting_value (Fine rate, loan duration, university title)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Workflows & Flowchart -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5><i class="fas fa-random text-primary"></i> System Operational Flowcharts</h5>
    </div>
    <div class="surface-card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="fas fa-arrow-circle-up text-primary me-1"></i> Book Issue Workflow</h6>
                    <ol class="small text-muted ps-3 mb-0" style="line-height: 1.8;">
                        <li>Librarian enters/selects Student Roll Number.</li>
                        <li>System verifies: Is student <code>Active</code>? Are active loans &lt; <code>max_books_allowed</code>? Unpaid fines check.</li>
                        <li>Librarian selects book. System verifies <code>available_copies &gt; 0</code>.</li>
                        <li>System generates unique <code>issue_code</code>, sets <code>issue_date = today</code>, and computes <code>due_date = today + 14 days</code>.</li>
                        <li>Database transaction decrements <code>available_copies</code> by 1 and records circulation row.</li>
                    </ol>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <h6 class="fw-bold text-dark mb-2"><i class="fas fa-arrow-circle-down text-success me-1"></i> Book Return & Fine Workflow</h6>
                    <ol class="small text-muted ps-3 mb-0" style="line-height: 1.8;">
                        <li>Librarian selects active loan code or scans book.</li>
                        <li>System compares <code>return_date</code> against scheduled <code>due_date</code>.</li>
                        <li>If <code>return_date &gt; due_date</code>, computes <code>OverdueDays = return_date - due_date</code> and <code>Fine = OverdueDays &times; Rs. 10.00</code>.</li>
                        <li>Librarian records fine settlement (Paid, Unpaid, or Waived).</li>
                        <li>Database increments <code>available_copies</code> by 1 and marks loan as <code>Returned</code>.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
