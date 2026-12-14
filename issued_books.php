<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Master Circulation Records
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Circulation Records';
$pdo = getDbConnection();

$filterStatus = cleanInput($_GET['status'] ?? '');
$search = cleanInput($_GET['q'] ?? '');

$sql = "
    SELECT bi.*, b.title AS book_title, b.isbn, b.shelf_no, b.rack_no,
           s.full_name AS student_name, s.roll_no, s.department, s.phone 
    FROM book_issues bi 
    JOIN books b ON bi.book_id = b.id 
    JOIN students s ON bi.student_id = s.id 
    WHERE 1=1
";
$params = [];

if (!empty($filterStatus)) {
    $sql .= " AND bi.status = ?";
    $params[] = $filterStatus;
}

if (!empty($search)) {
    $sql .= " AND (bi.issue_code LIKE ? OR s.roll_no LIKE ? OR s.full_name LIKE ? OR b.title LIKE ?)";
    $term = "%{$search}%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

$sql .= " ORDER BY bi.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();

// Circulation stats
$totalCount = $pdo->query("SELECT COUNT(*) FROM book_issues")->fetchColumn() ?: 0;
$activeCount = $pdo->query("SELECT COUNT(*) FROM book_issues WHERE status = 'Issued'")->fetchColumn() ?: 0;
$overdueCount = $pdo->query("SELECT COUNT(*) FROM book_issues WHERE status = 'Overdue'")->fetchColumn() ?: 0;
$returnedCount = $pdo->query("SELECT COUNT(*) FROM book_issues WHERE status = 'Returned'")->fetchColumn() ?: 0;

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-clipboard-list text-primary me-2"></i>Circulation Transaction Ledger
        </h4>
        <div class="text-muted small">Complete audit trail of all issued, returned, and overdue book loans</div>
    </div>
    <div class="d-flex gap-2">
        <a href="issue_book.php" class="btn btn-primary-custom">
            <i class="fas fa-plus-circle me-1"></i> Issue Book
        </a>
        <a href="return_book.php" class="btn btn-light-custom">
            <i class="fas fa-undo me-1 text-success"></i> Return Book
        </a>
    </div>
</div>

<!-- Circulation KPI summary pills -->
<div class="row g-2 mb-4">
    <div class="col-sm-6 col-md-3">
        <a href="issued_books.php" class="text-decoration-none">
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center <?= empty($filterStatus) ? 'border-primary shadow-sm' : '' ?>">
                <div>
                    <small class="text-muted d-block">All Records</small>
                    <strong class="fs-5 text-dark"><?= $totalCount ?></strong>
                </div>
                <i class="fas fa-folder-open text-primary fs-4 opacity-50"></i>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-md-3">
        <a href="issued_books.php?status=Issued" class="text-decoration-none">
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center <?= $filterStatus === 'Issued' ? 'border-primary shadow-sm' : '' ?>">
                <div>
                    <small class="text-muted d-block">Active Loans</small>
                    <strong class="fs-5 text-primary"><?= $activeCount ?></strong>
                </div>
                <i class="fas fa-book-reader text-primary fs-4 opacity-50"></i>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-md-3">
        <a href="issued_books.php?status=Overdue" class="text-decoration-none">
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center <?= $filterStatus === 'Overdue' ? 'border-danger shadow-sm' : '' ?>">
                <div>
                    <small class="text-muted d-block">Overdue Loans</small>
                    <strong class="fs-5 text-danger"><?= $overdueCount ?></strong>
                </div>
                <i class="fas fa-clock text-danger fs-4 opacity-50"></i>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-md-3">
        <a href="issued_books.php?status=Returned" class="text-decoration-none">
            <div class="p-3 bg-white rounded-3 border d-flex justify-content-between align-items-center <?= $filterStatus === 'Returned' ? 'border-success shadow-sm' : '' ?>">
                <div>
                    <small class="text-muted d-block">Returned Items</small>
                    <strong class="fs-5 text-success"><?= $returnedCount ?></strong>
                </div>
                <i class="fas fa-check-circle text-success fs-4 opacity-50"></i>
            </div>
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="surface-card mb-4">
    <div class="surface-card-body p-3">
        <form method="GET" action="issued_books.php" class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Search by Issue Code, Student Roll No, Name, or Book Title..." value="<?= htmlspecialchars($search) ?>" data-table-filter="circulationTable">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="Issued" <?= $filterStatus === 'Issued' ? 'selected' : '' ?>>Issued (Active)</option>
                    <option value="Overdue" <?= $filterStatus === 'Overdue' ? 'selected' : '' ?>>Overdue</option>
                    <option value="Returned" <?= $filterStatus === 'Returned' ? 'selected' : '' ?>>Returned</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary-custom w-100"><i class="fas fa-filter"></i> Filter</button>
                <?php if (!empty($search) || !empty($filterStatus)): ?>
                    <a href="issued_books.php" class="btn btn-light-custom" title="Clear Filters"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Circulation Table Card -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5>
            <span>Circulation Ledger</span>
            <span class="badge bg-secondary-subtle text-secondary ms-2 fs-6"><?= count($records) ?> records</span>
        </h5>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="circulationTable">
                <thead>
                    <tr>
                        <th>Issue Code</th>
                        <th>Book Information</th>
                        <th>Student / Member</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Fine Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr class="no-filter">
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-clipboard-check fs-2 mb-2 d-block"></i>
                                No circulation records found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $r): 
                            $overdue = calculateOverdueDetails($r['due_date'], $r['return_date']);
                        ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($r['issue_code']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 220px;"><?= htmlspecialchars($r['book_title']) ?></div>
                                    <div class="text-muted small">ISBN: <?= htmlspecialchars($r['isbn']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($r['student_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($r['roll_no']) ?></div>
                                </td>
                                <td class="small"><?= htmlspecialchars($r['issue_date']) ?></td>
                                <td class="small"><?= htmlspecialchars($r['due_date']) ?></td>
                                <td class="small"><?= htmlspecialchars($r['return_date'] ?? '—') ?></td>
                                <td>
                                    <?php if ($r['status'] === 'Returned'): ?>
                                        <span class="badge-status badge-returned"><i class="fas fa-check"></i> Returned</span>
                                    <?php elseif ($r['status'] === 'Overdue'): ?>
                                        <span class="badge-status badge-overdue"><i class="fas fa-clock"></i> Overdue (<?= $overdue['days_overdue'] ?>d)</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-issued"><i class="fas fa-book-reader"></i> Issued</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r['fine_amount'] > 0): ?>
                                        <span class="badge <?= $r['fine_status'] === 'Paid' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> fw-semibold">
                                            Rs. <?= number_format($r['fine_amount'], 2) ?> (<?= $r['fine_status'] ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">Rs. 0.00</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($r['status'] !== 'Returned'): ?>
                                        <a href="return_book.php?code=<?= urlencode($r['issue_code']) ?>" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-undo me-1"></i> Return
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small"><i class="fas fa-check-double text-success me-1"></i> Done</span>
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
