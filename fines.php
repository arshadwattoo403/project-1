<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Overdue & Fine Management
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Overdue & Fine Management';
$pdo = getDbConnection();

// Handle fine settlement action (Pay or Waive)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['settle_fine'])) {
    $issueId = (int)($_POST['issue_id'] ?? 0);
    $actionStatus = cleanInput($_POST['action_status'] ?? 'Paid'); // 'Paid' or 'Waived'

    if ($issueId > 0 && in_array($actionStatus, ['Paid', 'Waived'])) {
        $stmt = $pdo->prepare("UPDATE book_issues SET fine_status = ? WHERE id = ?");
        $stmt->execute([$actionStatus, $issueId]);

        recordActivity('FINE_SETTLE', "Marked fine for issue #{$issueId} as {$actionStatus}");
        setFlash('success', "Fine status updated to '{$actionStatus}'.");
        header("Location: fines.php");
        exit();
    }
}

// Fetch all loans with fines or currently overdue
$sql = "
    SELECT bi.*, b.title AS book_title, b.isbn,
           s.full_name AS student_name, s.roll_no, s.department, s.phone 
    FROM book_issues bi 
    JOIN books b ON bi.book_id = b.id 
    JOIN students s ON bi.student_id = s.id 
    WHERE bi.status = 'Overdue' OR bi.fine_amount > 0 
    ORDER BY bi.fine_status = 'Unpaid' DESC, bi.due_date ASC
";
$fines = $pdo->query($sql)->fetchAll();

// Statistics
$unpaidTotal = $pdo->query("SELECT COALESCE(SUM(fine_amount), 0) FROM book_issues WHERE fine_status = 'Unpaid'")->fetchColumn();
$paidTotal = $pdo->query("SELECT COALESCE(SUM(fine_amount), 0) FROM book_issues WHERE fine_status = 'Paid'")->fetchColumn();
$overdueCount = $pdo->query("SELECT COUNT(*) FROM book_issues WHERE status = 'Overdue'")->fetchColumn();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-receipt text-danger me-2"></i>Overdue Tracking & Fine Settlement
        </h4>
        <div class="text-muted small">Manage overdue book penalties, record cash receipts, and grant departmental waivers</div>
    </div>
    <a href="reports.php" class="btn btn-light-custom">
        <i class="fas fa-print me-1"></i> Print Fine Audit Summary
    </a>
</div>

<!-- KPI Cards for Fines -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4">
        <div class="kpi-card card-red">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Outstanding Unpaid Fines</div>
                    <div class="kpi-value text-danger">Rs. <?= number_format($unpaidTotal, 2) ?></div>
                    <small class="text-muted">Awaiting student payment</small>
                </div>
                <div class="kpi-icon icon-red">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4">
        <div class="kpi-card card-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Total Fines Collected</div>
                    <div class="kpi-value text-success">Rs. <?= number_format($paidTotal, 2) ?></div>
                    <small class="text-muted">Deposited into library fund</small>
                </div>
                <div class="kpi-icon icon-green">
                    <i class="fas fa-check-double"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4">
        <div class="kpi-card card-amber">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Active Overdue Books</div>
                    <div class="kpi-value text-warning"><?= $overdueCount ?></div>
                    <small class="text-muted">Not yet returned to library</small>
                </div>
                <div class="kpi-icon icon-amber">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fines Ledger Table -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5>
            <span>Overdue & Penalty Ledger</span>
            <span class="badge bg-secondary-subtle text-secondary ms-2 fs-6"><?= count($fines) ?> records</span>
        </h5>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Issue Code</th>
                        <th>Student / Member</th>
                        <th>Book Information</th>
                        <th>Due Date</th>
                        <th>Days Delayed</th>
                        <th>Fine Amount</th>
                        <th>Settlement Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fines)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-check-circle fs-2 text-success mb-2 d-block"></i>
                                Great! There are no overdue books or unpaid fines on record.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($fines as $f): 
                            $overdue = calculateOverdueDetails($f['due_date'], $f['return_date']);
                        ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($f['issue_code']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($f['student_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($f['roll_no']) ?> &bull; <?= htmlspecialchars($f['phone']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 200px;"><?= htmlspecialchars($f['book_title']) ?></div>
                                    <div class="text-muted small">Status: <strong><?= $f['status'] ?></strong></div>
                                </td>
                                <td class="small"><?= htmlspecialchars($f['due_date']) ?></td>
                                <td>
                                    <span class="badge bg-danger-subtle text-danger fw-semibold">
                                        <?= $overdue['days_overdue'] ?> Day(s) Late
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-danger fs-6">Rs. <?= number_format($f['fine_amount'], 2) ?></strong>
                                </td>
                                <td>
                                    <?php if ($f['fine_status'] === 'Paid'): ?>
                                        <span class="badge-status badge-available"><i class="fas fa-check-circle"></i> Paid</span>
                                    <?php elseif ($f['fine_status'] === 'Waived'): ?>
                                        <span class="badge-status badge-low-stock"><i class="fas fa-hand-holding-heart"></i> Waived</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-overdue"><i class="fas fa-times-circle"></i> Unpaid</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <?php if ($f['fine_status'] === 'Unpaid'): ?>
                                            <form method="POST" action="fines.php" class="d-inline">
                                                <input type="hidden" name="settle_fine" value="1">
                                                <input type="hidden" name="issue_id" value="<?= $f['id'] ?>">
                                                <input type="hidden" name="action_status" value="Paid">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Mark Fine as Paid">
                                                    <i class="fas fa-cash-register me-1"></i> Receive
                                                </button>
                                            </form>
                                            <form method="POST" action="fines.php" class="d-inline">
                                                <input type="hidden" name="settle_fine" value="1">
                                                <input type="hidden" name="issue_id" value="<?= $f['id'] ?>">
                                                <input type="hidden" name="action_status" value="Waived">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Waive Fine">
                                                    Waive
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($f['status'] !== 'Returned'): ?>
                                            <a href="return_book.php?code=<?= urlencode($f['issue_code']) ?>" class="btn btn-sm btn-outline-primary" title="Return Book Now">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        <?php endif; ?>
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
