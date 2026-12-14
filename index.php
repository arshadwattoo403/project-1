<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Public Student OPAC & Catalog Portal
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/config/db.php';

$pdo = getDbConnection();

// Fetch Categories for Filter Dropdown
$categoriesStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $categoriesStmt->fetchAll();

// Handle Search & Filter Parameters
$searchQuery = cleanInput($_GET['q'] ?? '');
$selectedCategory = cleanInput($_GET['category'] ?? '');

$sql = "SELECT b.*, c.name AS category_name 
        FROM books b 
        JOIN categories c ON b.category_id = c.id 
        WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
    $term = "%{$searchQuery}%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if (!empty($selectedCategory)) {
    $sql .= " AND b.category_id = ?";
    $params[] = $selectedCategory;
}

$sql .= " ORDER BY b.title ASC";
$booksStmt = $pdo->prepare($sql);
$booksStmt->execute($params);
$books = $booksStmt->fetchAll();

// Handle Student Loan Status Query (if student enters roll number)
$studentRollNo = cleanInput($_GET['check_roll_no'] ?? '');
$studentLoans = null;
$studentInfo = null;

if (!empty($studentRollNo)) {
    $stuStmt = $pdo->prepare("SELECT * FROM students WHERE roll_no = ? LIMIT 1");
    $stuStmt->execute([$studentRollNo]);
    $studentInfo = $stuStmt->fetch();

    if ($studentInfo) {
        $loanStmt = $pdo->prepare("
            SELECT bi.*, b.title AS book_title, b.author AS book_author, b.isbn 
            FROM book_issues bi 
            JOIN books b ON bi.book_id = b.id 
            WHERE bi.student_id = ? AND bi.status IN ('Issued', 'Overdue')
            ORDER BY bi.due_date ASC
        ");
        $loanStmt->execute([$studentInfo['id']]);
        $studentLoans = $loanStmt->fetchAll();
    }
}

// Stats for header
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$availableBooks = $pdo->query("SELECT SUM(available_copies) FROM books")->fetchColumn() ?: 0;
$totalMembers = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTUT Library - Online Public Access Catalog (OPAC)</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .public-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 0.85rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .hero-section {
            background: linear-gradient(180deg, #f0f7ff 0%, #ffffff 100%);
            padding: 3.5rem 1rem 2.5rem 1rem;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }
        .book-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.25s ease;
            box-shadow: var(--shadow-sm);
        }
        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: #93c5fd;
        }
        .book-category-tag {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--color-primary);
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body class="bg-body">

<!-- Public Header Navbar -->
<nav class="public-navbar d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="d-flex align-items-center gap-3">
        <img src="assets/images/ptut-logo.svg" alt="PTUT Logo" width="46" height="46">
        <div>
            <h6 class="mb-0 fw-bold text-dark">Punjab Tianjin University of Technology</h6>
            <small class="text-muted">Library Management System &bull; Dept of Software Engineering Technology</small>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="#check-loans" class="btn btn-sm btn-light-custom">
            <i class="fas fa-id-badge text-primary me-1"></i> Check My Borrowed Books
        </a>
        <a href="login.php" class="btn btn-sm btn-primary-custom">
            <i class="fas fa-lock me-1"></i> Staff / Librarian Sign In
        </a>
    </div>
</nav>

<!-- Hero Section with Search -->
<section class="hero-section">
    <div class="container">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 mb-3">
            <i class="fas fa-university me-1"></i> 5th-Semester Project #101 &bull; Dr. Zaigham Mushtaq
        </span>
        <h1 class="display-6 fw-bold text-dark mb-2">Centralized Library Catalog (OPAC)</h1>
        <p class="text-muted mx-auto mb-4" style="max-width: 650px;">
            Search our physical repository for textbooks, software engineering references, algorithms, operating systems, and course research materials.
        </p>

        <!-- Big Search Bar -->
        <form method="GET" action="index.php" class="search-bar-large mb-4">
            <i class="fas fa-search"></i>
            <input type="text" name="q" class="form-control" placeholder="Search by Book Title, Author, or ISBN..." value="<?= htmlspecialchars($searchQuery) ?>" autofocus>
            <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                <select name="category" class="form-select form-select-sm" style="max-width: 260px;" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $selectedCategory == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-primary-custom px-4">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <?php if (!empty($searchQuery) || !empty($selectedCategory)): ?>
                    <a href="index.php" class="btn btn-sm btn-light-custom">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Live Quick Stats -->
        <div class="d-flex justify-content-center gap-4 text-muted small mt-2">
            <div><i class="fas fa-book me-1 text-primary"></i> <strong><?= $totalBooks ?></strong> Unique Titles</div>
            <div><i class="fas fa-layer-group me-1 text-success"></i> <strong><?= $availableBooks ?></strong> Copies Available</div>
            <div><i class="fas fa-user-graduate me-1 text-info"></i> <strong><?= $totalMembers ?></strong> Registered Students</div>
        </div>
    </div>
</section>

<!-- Main Catalog Container -->
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fas fa-books text-primary me-2"></i>Available Books
            <span class="badge bg-secondary-subtle text-secondary fs-6 ms-2"><?= count($books) ?> results</span>
        </h5>
        <div class="small text-muted">
            Shelf locations are labeled in the central library racks
        </div>
    </div>

    <!-- Books Grid -->
    <?php if (empty($books)): ?>
        <div class="surface-card text-center py-5">
            <i class="fas fa-book-open text-muted fs-1 mb-3"></i>
            <h5 class="text-secondary">No books matched your search query</h5>
            <p class="text-muted small">Try searching for keywords like "Code", "Database", "Tanenbaum", or "AI".</p>
            <a href="index.php" class="btn btn-sm btn-light-custom">View All Books</a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($books as $b): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="book-card">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="book-category-tag"><?= htmlspecialchars($b['category_name']) ?></span>
                                <?php if ($b['available_copies'] > 2): ?>
                                    <span class="badge-status badge-available"><i class="fas fa-check-circle"></i> Available</span>
                                <?php elseif ($b['available_copies'] > 0): ?>
                                    <span class="badge-status badge-low-stock"><i class="fas fa-exclamation-circle"></i> Low Stock</span>
                                <?php else: ?>
                                    <span class="badge-status badge-out-of-stock"><i class="fas fa-times-circle"></i> Out of Stock</span>
                                <?php endif; ?>
                            </div>
                            <h6 class="fw-bold text-dark mb-1" style="line-height: 1.35;"><?= htmlspecialchars($b['title']) ?></h6>
                            <div class="text-muted small mb-2"><i class="fas fa-pen-nib me-1"></i> <?= htmlspecialchars($b['author']) ?></div>
                            <div class="text-muted small" style="font-size: 0.8rem;">
                                <div><strong class="text-secondary">ISBN:</strong> <code><?= htmlspecialchars($b['isbn']) ?></code></div>
                                <div><strong class="text-secondary">Edition:</strong> <?= htmlspecialchars($b['edition'] ?? 'N/A') ?> (<?= $b['publication_year'] ?? 'N/A' ?>)</div>
                                <div><strong class="text-secondary">Publisher:</strong> <?= htmlspecialchars($b['publisher'] ?? 'N/A') ?></div>
                            </div>
                        </div>

                        <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center">
                            <div class="small">
                                <span class="badge bg-light text-dark border">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($b['shelf_no'] ?? 'Shelf 1') ?> &bull; <?= htmlspecialchars($b['rack_no'] ?? 'R-01') ?>
                                </span>
                            </div>
                            <div class="small fw-semibold text-end">
                                <span class="<?= $b['available_copies'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $b['available_copies'] ?> / <?= $b['total_copies'] ?> Copies
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Student Self-Service Loan Status Section -->
    <div class="surface-card mt-5" id="check-loans">
        <div class="surface-card-header bg-light">
            <h5><i class="fas fa-user-check text-primary"></i> Student Self-Service Borrowing Status</h5>
        </div>
        <div class="surface-card-body">
            <p class="text-muted small mb-3">
                Students can check currently issued books, due dates, and fine balances by entering their registered university Roll Number (e.g., <code>24-ST-072</code>).
            </p>
            <form method="GET" action="index.php#check-loans" class="row g-2 align-items-center mb-4">
                <div class="col-sm-8 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-id-card text-muted"></i></span>
                        <input type="text" name="check_roll_no" class="form-control" placeholder="Enter Roll Number (e.g., 24-ST-072)" value="<?= htmlspecialchars($studentRollNo) ?>" required>
                    </div>
                </div>
                <div class="col-sm-4 col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-search me-1"></i> Check Status
                    </button>
                </div>
            </form>

            <?php if (!empty($studentRollNo)): ?>
                <?php if (!$studentInfo): ?>
                    <div class="alert alert-warning small rounded-3">
                        <i class="fas fa-exclamation-triangle me-1"></i> No registered student found with Roll Number: <strong><?= htmlspecialchars($studentRollNo) ?></strong>. Please verify with library staff.
                    </div>
                <?php else: ?>
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($studentInfo['full_name']) ?> (<?= htmlspecialchars($studentInfo['roll_no']) ?>)</h6>
                                <div class="small text-muted"><?= htmlspecialchars($studentInfo['department']) ?> &bull; <?= htmlspecialchars($studentInfo['semester']) ?></div>
                            </div>
                            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                                <span class="badge bg-success-subtle text-success border border-success-subtle me-2">Account: <?= $studentInfo['status'] ?></span>
                                <span class="small text-muted">Max Limit: <strong><?= $studentInfo['max_books_allowed'] ?> Books</strong></span>
                            </div>
                        </div>
                    </div>

                    <?php if (empty($studentLoans)): ?>
                        <div class="alert alert-success small rounded-3">
                            <i class="fas fa-check-circle me-1"></i> You currently have no outstanding or overdue books borrowed!
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-custom border rounded">
                                <thead>
                                    <tr>
                                        <th>Issue Code</th>
                                        <th>Book Title</th>
                                        <th>Issue Date</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Fine Calculated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($studentLoans as $loan): 
                                        $overdueCheck = calculateOverdueDetails($loan['due_date']);
                                    ?>
                                        <tr>
                                            <td><code><?= htmlspecialchars($loan['issue_code']) ?></code></td>
                                            <td class="fw-semibold text-dark"><?= htmlspecialchars($loan['book_title']) ?></td>
                                            <td><?= htmlspecialchars($loan['issue_date']) ?></td>
                                            <td><?= htmlspecialchars($loan['due_date']) ?></td>
                                            <td>
                                                <?php if ($overdueCheck['is_overdue']): ?>
                                                    <span class="badge-status badge-overdue"><i class="fas fa-clock"></i> Overdue (<?= $overdueCheck['days_overdue'] ?> days)</span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-issued"><i class="fas fa-book"></i> Active</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($overdueCheck['fine_amount'] > 0): ?>
                                                    <span class="text-danger fw-bold">Rs. <?= number_format($overdueCheck['fine_amount'], 2) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">Rs. 0.00</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Academic Credits Footer -->
<footer class="py-4 bg-white border-top text-center text-muted small mt-5">
    <div class="container">
        <div class="mb-2">
            <strong>Punjab Tianjin University of Technology (PTUT)</strong> &bull; Department of Software Engineering Technology
        </div>
        <div>
            Project #101: Library Management System &bull; Instructor: <strong>Dr. Zaigham Mushtaq</strong> &bull; Developed by: <strong>Muhammad Arshad (24-ST-072)</strong>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
