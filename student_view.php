<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Student Profile & Circulation Ledger
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pdo = getDbConnection();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: students.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Student not found.');
    header("Location: students.php");
    exit();
}

$pageTitle = $student['full_name'] . ' (' . $student['roll_no'] . ')';

// Fetch active loans
$activeStmt = $pdo->prepare("
    SELECT bi.*, b.title AS book_title, b.isbn, b.shelf_no, b.rack_no 
    FROM book_issues bi 
    JOIN books b ON bi.book_id = b.id 
    WHERE bi.student_id = ? AND bi.status IN ('Issued', 'Overdue')
    ORDER BY bi.due_date ASC
");
$activeStmt->execute([$id]);
$activeLoans = $activeStmt->fetchAll();

// Fetch completed / past loans
$pastStmt = $pdo->prepare("
    SELECT bi.*, b.title AS book_title, b.isbn 
    FROM book_issues bi 
    JOIN books b ON bi.book_id = b.id 
    WHERE bi.student_id = ? AND bi.status = 'Returned'
    ORDER BY bi.id DESC
");
$pastStmt->execute([$id]);
$pastLoans = $pastStmt->fetchAll();

// Total fine calculations
$unpaidFine = $pdo->query("SELECT COALESCE(SUM(fine_amount), 0) FROM book_issues WHERE student_id = {$id} AND fine_status = 'Unpaid'")->fetchColumn();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-id-card text-primary me-2"></i>Student Member Profile
        </h4>
        <div class="text-muted small">Academic credentials, borrowing standing, and active loan ledger</div>
    </div>
    <div class="d-flex gap-2">
        <a href="students.php" class="btn btn-light-custom">
            <i class="fas fa-arrow-left me-1"></i> Back to Directory
        </a>
        <a href="student_edit.php?id=<?= $student['id'] ?>" class="btn btn-outline-primary">
            <i class="fas fa-edit me-1"></i> Edit Profile
        </a>
        <?php if (count($activeLoans) < $student['max_books_allowed'] && $student['status'] === 'Active'): ?>
            <a href="issue_book.php?student_id=<?= $student['id'] ?>" class="btn btn-primary-custom">
                <i class="fas fa-plus me-1"></i> Issue Book
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Student Details Card -->
    <div class="col-lg-7">
        <div class="surface-card h-100">
            <div class="surface-card-header">
                <h5><i class="fas fa-user-graduate text-primary"></i> Academic Enrollment</h5>
                <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($student['roll_no']) ?></span>
            </div>
            <div class="surface-card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="assets/images/default-avatar.svg" alt="Avatar" width="60" height="60" class="rounded-circle border">
                    <div>
                        <h4 class="fw-bold text-dark mb-0"><?= htmlspecialchars($student['full_name']) ?></h4>
                        <span class="text-muted small"><?= htmlspecialchars($student['email']) ?></span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Department</small>
                        <strong class="text-dark"><?= htmlspecialchars($student['department']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Semester & Session</small>
                        <strong class="text-dark"><?= htmlspecialchars($student['semester']) ?> &bull; <?= htmlspecialchars($student['session']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Contact Phone</small>
                        <strong class="text-dark"><?= htmlspecialchars($student['phone']) ?></strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Registration Date</small>
                        <strong class="text-dark"><?= htmlspecialchars($student['created_at']) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Borrowing Standing Card -->
    <div class="col-lg-5">
        <div class="surface-card h-100">
            <div class="surface-card-header">
                <h5><i class="fas fa-chart-line text-primary"></i> Borrowing Standing</h5>
                <?php if ($student['status'] === 'Active'): ?>
                    <span class="badge-status badge-available"><i class="fas fa-check"></i> Active</span>
                <?php else: ?>
                    <span class="badge-status badge-out-of-stock"><?= htmlspecialchars($student['status']) ?></span>
                <?php endif; ?>
            </div>
            <div class="surface-card-body">
                <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mb-3 border">
                    <div>
                        <div class="text-muted small">Current Active Loans</div>
                        <div class="fs-4 fw-bold text-primary"><?= count($activeLoans) ?> / <?= $student['max_books_allowed'] ?></div>
                    </div>
                    <i class="fas fa-book-reader fs-1 text-primary opacity-50"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center p-3 <?= $unpaidFine > 0 ? 'bg-danger-subtle border-danger-subtle' : 'bg-light' ?> rounded-3 border">
                    <div>
                        <div class="text-muted small">Outstanding Unpaid Fine</div>
                        <div class="fs-4 fw-bold <?= $unpaidFine > 0 ? 'text-danger' : 'text-success' ?>">
                            Rs. <?= number_format($unpaidFine, 2) ?>
                        </div>
                    </div>
                    <i class="fas fa-receipt fs-1 <?= $unpaidFine > 0 ? 'text-danger' : 'text-success' ?> opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Borrowed Books Table -->
<div class="surface-card mb-4">
    <div class="surface-card-header">
        <h5><i class="fas fa-book text-primary"></i> Currently Borrowed Books (Active Loans)</h5>
        <span class="badge bg-primary-subtle text-primary"><?= count($activeLoans) ?> active</span>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Issue Code</th>
                        <th>Book Title & ISBN</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Calculated Fine</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activeLoans)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No books currently issued to this student.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($activeLoans as $row): 
                            $overdue = calculateOverdueDetails($row['due_date']);
                        ?>
                            <tr>
                                <td><code><?= htmlspecialchars($row['issue_code']) ?></code></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($row['book_title']) ?></div>
                                    <div class="text-muted small">ISBN: <?= htmlspecialchars($row['isbn']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($row['issue_date']) ?></td>
                                <td><?= htmlspecialchars($row['due_date']) ?></td>
                                <td>
                                    <?php if ($overdue['is_overdue']): ?>
                                        <span class="badge-status badge-overdue"><i class="fas fa-clock"></i> Overdue (<?= $overdue['days_overdue'] ?> days)</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-issued"><i class="fas fa-book"></i> Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($overdue['fine_amount'] > 0): ?>
                                        <span class="text-danger fw-bold">Rs. <?= number_format($overdue['fine_amount'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Rs. 0.00</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="return_book.php?code=<?= urlencode($row['issue_code']) ?>" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-undo me-1"></i> Return
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Past Borrowing History Table -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5><i class="fas fa-history text-secondary"></i> Past Completed Borrowing History</h5>
        <span class="badge bg-secondary-subtle text-secondary"><?= count($pastLoans) ?> returned</span>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Issue Code</th>
                        <th>Book Title</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Fine Paid</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pastLoans)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No past loans recorded.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pastLoans as $row): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($row['issue_code']) ?></code></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($row['book_title']) ?></td>
                                <td><?= htmlspecialchars($row['issue_date']) ?></td>
                                <td><?= htmlspecialchars($row['due_date']) ?></td>
                                <td><?= htmlspecialchars($row['return_date']) ?></td>
                                <td>
                                    <?php if ($row['fine_amount'] > 0): ?>
                                        <span class="text-success fw-semibold">Rs. <?= number_format($row['fine_amount'], 2) ?> (<?= $row['fine_status'] ?>)</span>
                                    <?php else: ?>
                                        <span class="text-muted">Rs. 0.00</span>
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
