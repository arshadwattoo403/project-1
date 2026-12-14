<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Book Detail & Circulation Ledger
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pdo = getDbConnection();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: books.php");
    exit();
}

// Fetch book and category
$stmt = $pdo->prepare("
    SELECT b.*, c.name AS category_name, c.code AS category_code 
    FROM books b 
    JOIN categories c ON b.category_id = c.id 
    WHERE b.id = ? LIMIT 1
");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    setFlash('danger', 'Book not found.');
    header("Location: books.php");
    exit();
}

$pageTitle = $book['title'];

// Fetch circulation history for this book
$circStmt = $pdo->prepare("
    SELECT bi.*, s.full_name AS student_name, s.roll_no, s.department 
    FROM book_issues bi 
    JOIN students s ON bi.student_id = s.id 
    WHERE bi.book_id = ? 
    ORDER BY bi.id DESC
");
$circStmt->execute([$id]);
$circulationRecords = $circStmt->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-book-reader text-primary me-2"></i>Book Details & Inventory Record
        </h4>
        <div class="text-muted small">Catalog metadata, physical shelving location, and lifetime lending history</div>
    </div>
    <div class="d-flex gap-2">
        <a href="books.php" class="btn btn-light-custom">
            <i class="fas fa-arrow-left me-1"></i> Back to Inventory
        </a>
        <a href="book_edit.php?id=<?= $book['id'] ?>" class="btn btn-outline-primary">
            <i class="fas fa-edit me-1"></i> Edit Book
        </a>
        <?php if ($book['available_copies'] > 0): ?>
            <a href="issue_book.php?book_id=<?= $book['id'] ?>" class="btn btn-primary-custom">
                <i class="fas fa-plus me-1"></i> Issue Copy
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Main Book Metadata Card -->
    <div class="col-lg-8">
        <div class="surface-card h-100">
            <div class="surface-card-header">
                <h5><i class="fas fa-info-circle text-primary"></i> Specification Overview</h5>
                <span class="badge bg-light text-primary border"><?= htmlspecialchars($book['category_name']) ?></span>
            </div>
            <div class="surface-card-body">
                <h4 class="fw-bold text-dark mb-2"><?= htmlspecialchars($book['title']) ?></h4>
                <div class="text-muted mb-4"><i class="fas fa-pen-nib text-secondary me-1"></i> Written by <strong><?= htmlspecialchars($book['author']) ?></strong></div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-md-4">
                        <small class="text-muted d-block">ISBN</small>
                        <strong class="font-monospace text-dark"><?= htmlspecialchars($book['isbn']) ?></strong>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <small class="text-muted d-block">Publisher</small>
                        <strong class="text-dark"><?= htmlspecialchars($book['publisher'] ?? 'N/A') ?></strong>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <small class="text-muted d-block">Year / Edition</small>
                        <strong class="text-dark"><?= htmlspecialchars($book['publication_year'] ?? 'N/A') ?> &bull; <?= htmlspecialchars($book['edition'] ?? '1st Edition') ?></strong>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <small class="text-muted d-block">Shelf Identification</small>
                        <strong class="text-dark"><i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($book['shelf_no'] ?? 'N/A') ?></strong>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <small class="text-muted d-block">Rack No</small>
                        <strong class="text-dark"><?= htmlspecialchars($book['rack_no'] ?? 'N/A') ?></strong>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <small class="text-muted d-block">Catalog Added On</small>
                        <strong class="text-dark"><?= htmlspecialchars($book['created_at']) ?></strong>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2">Book Abstract / Summary</h6>
                <p class="text-muted small" style="line-height: 1.6;">
                    <?= nl2br(htmlspecialchars($book['description'] ?: 'No detailed abstract recorded for this volume.')) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Stock & Availability Card -->
    <div class="col-lg-4">
        <div class="surface-card h-100">
            <div class="surface-card-header">
                <h5><i class="fas fa-boxes text-primary"></i> Stock & Circulation Status</h5>
            </div>
            <div class="surface-card-body text-center py-4">
                <div class="mb-3">
                    <?php if ($book['available_copies'] > 2): ?>
                        <span class="badge-status badge-available fs-6 py-2 px-3"><i class="fas fa-check-circle"></i> In Stock & Available</span>
                    <?php elseif ($book['available_copies'] > 0): ?>
                        <span class="badge-status badge-low-stock fs-6 py-2 px-3"><i class="fas fa-exclamation-circle"></i> Low Stock Warning</span>
                    <?php else: ?>
                        <span class="badge-status badge-out-of-stock fs-6 py-2 px-3"><i class="fas fa-times-circle"></i> All Copies Checked Out</span>
                    <?php endif; ?>
                </div>

                <div class="display-4 fw-bold text-primary mb-1">
                    <?= $book['available_copies'] ?> <span class="fs-4 text-muted fw-normal">/ <?= $book['total_copies'] ?></span>
                </div>
                <div class="text-muted small mb-4">Physical copies currently on shelf</div>

                <div class="p-3 bg-light rounded-3 text-start border small">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Library Copies:</span>
                        <strong><?= $book['total_copies'] ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Copies Currently Lent:</span>
                        <strong class="text-primary"><?= $book['total_copies'] - $book['available_copies'] ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Copies On Shelf:</span>
                        <strong class="text-success"><?= $book['available_copies'] ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Circulation History Table -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5><i class="fas fa-history text-primary"></i> Lending History for this Title</h5>
        <span class="badge bg-secondary-subtle text-secondary"><?= count($circulationRecords) ?> total transactions</span>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Issue Code</th>
                        <th>Student / Member</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Fine Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($circulationRecords)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No past or active circulation records for this book.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($circulationRecords as $rec): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($rec['issue_code']) ?></code></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($rec['student_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($rec['roll_no']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($rec['issue_date']) ?></td>
                                <td><?= htmlspecialchars($rec['due_date']) ?></td>
                                <td><?= htmlspecialchars($rec['return_date'] ?? '—') ?></td>
                                <td>
                                    <?php if ($rec['status'] === 'Returned'): ?>
                                        <span class="badge-status badge-returned"><i class="fas fa-check"></i> Returned</span>
                                    <?php elseif ($rec['status'] === 'Overdue'): ?>
                                        <span class="badge-status badge-overdue"><i class="fas fa-clock"></i> Overdue</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-issued"><i class="fas fa-book-reader"></i> Issued</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($rec['fine_amount'] > 0): ?>
                                        <span class="<?= $rec['fine_status'] === 'Paid' ? 'text-success' : 'text-danger' ?> fw-semibold">
                                            Rs. <?= number_format($rec['fine_amount'], 2) ?> (<?= $rec['fine_status'] ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">None</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
