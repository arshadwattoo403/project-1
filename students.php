<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Student & Member Directory
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Students & Members Directory';
$pdo = getDbConnection();

// Search & filters
$search = cleanInput($_GET['q'] ?? '');
$status = cleanInput($_GET['status'] ?? '');

$sql = "
    SELECT s.*, 
        (SELECT COUNT(*) FROM book_issues bi WHERE bi.student_id = s.id AND bi.status IN ('Issued', 'Overdue')) AS active_loans,
        (SELECT COALESCE(SUM(bi.fine_amount), 0) FROM book_issues bi WHERE bi.student_id = s.id AND bi.fine_status = 'Unpaid') AS pending_fine
    FROM students s
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (s.roll_no LIKE ? OR s.full_name LIKE ? OR s.email LIKE ?)";
    $term = "%{$search}%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if (!empty($status)) {
    $sql .= " AND s.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY s.roll_no ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-user-graduate text-primary me-2"></i>Students & Members Directory
        </h4>
        <div class="text-muted small">Manage enrolled university student memberships, borrowing limits, and loan eligibility</div>
    </div>
    <a href="student_add.php" class="btn btn-primary-custom">
        <i class="fas fa-user-plus me-1"></i> Register New Student
    </a>
</div>

<!-- Search Bar -->
<div class="surface-card mb-4">
    <div class="surface-card-body p-3">
        <form method="GET" action="students.php" class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Search by Roll No (e.g. 24-ST-072), Name, or Email..." value="<?= htmlspecialchars($search) ?>" data-table-filter="studentsTable">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active Members</option>
                    <option value="Suspended" <?= $status === 'Suspended' ? 'selected' : '' ?>>Suspended</option>
                    <option value="Graduated" <?= $status === 'Graduated' ? 'selected' : '' ?>>Graduated</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary-custom w-100"><i class="fas fa-filter"></i> Filter</button>
                <?php if (!empty($search) || !empty($status)): ?>
                    <a href="students.php" class="btn btn-light-custom" title="Clear Filters"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5>
            <span>Enrolled Student Members</span>
            <span class="badge bg-secondary-subtle text-secondary ms-2 fs-6"><?= count($students) ?> total</span>
        </h5>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="studentsTable">
                <thead>
                    <tr>
                        <th>Roll Number</th>
                        <th>Student Name & Email</th>
                        <th>Department & Semester</th>
                        <th>Contact Phone</th>
                        <th>Active Loans</th>
                        <th>Unpaid Fine</th>
                        <th>Account</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr class="no-filter">
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-user-slash fs-2 mb-2 d-block"></i>
                                No student members found matching your search.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($s['roll_no']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($s['full_name']) ?></div>
                                    <div class="text-muted small"><i class="far fa-envelope me-1"></i> <?= htmlspecialchars($s['email']) ?></div>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= htmlspecialchars($s['department']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($s['semester']) ?> &bull; <?= htmlspecialchars($s['session']) ?></div>
                                </td>
                                <td class="small text-muted">
                                    <?= htmlspecialchars($s['phone']) ?>
                                </td>
                                <td>
                                    <span class="badge <?= $s['active_loans'] > 0 ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-muted' ?>">
                                        <?= $s['active_loans'] ?> / <?= $s['max_books_allowed'] ?> Books
                                    </span>
                                </td>
                                <td>
                                    <?php if ($s['pending_fine'] > 0): ?>
                                        <span class="text-danger fw-bold small">Rs. <?= number_format($s['pending_fine'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">Rs. 0.00</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($s['status'] === 'Active'): ?>
                                        <span class="badge-status badge-available"><i class="fas fa-check-circle"></i> Active</span>
                                    <?php elseif ($s['status'] === 'Suspended'): ?>
                                        <span class="badge-status badge-out-of-stock"><i class="fas fa-ban"></i> Suspended</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-returned"><?= htmlspecialchars($s['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="student_view.php?id=<?= $s['id'] ?>" class="btn btn-outline-secondary" title="View Profile">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="student_edit.php?id=<?= $s['id'] ?>" class="btn btn-outline-primary" title="Edit Member">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($s['active_loans'] < $s['max_books_allowed'] && $s['status'] === 'Active'): ?>
                                            <a href="issue_book.php?student_id=<?= $s['id'] ?>" class="btn btn-outline-success" title="Issue Book">
                                                <i class="fas fa-plus"></i> Issue
                                            </a>
                                        <?php endif; ?>
                                        <a href="student_delete.php?id=<?= $s['id'] ?>" class="btn btn-outline-danger confirm-delete" data-item="student member" title="Delete Student">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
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
