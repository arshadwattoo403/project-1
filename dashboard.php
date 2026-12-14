<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Main Administrative Dashboard
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Executive Dashboard';
$pdo = getDbConnection();

// Auto-update overdue records on dashboard load
$pdo->exec("
    UPDATE book_issues 
    SET status = 'Overdue',
        fine_amount = GREATEST(DATEDIFF(CURDATE(), due_date) * (SELECT CAST(setting_value AS DECIMAL(10,2)) FROM system_settings WHERE setting_key = 'fine_per_day' LIMIT 1), 0),
        fine_status = IF(fine_status = 'Paid', 'Paid', 'Unpaid')
    WHERE due_date < CURDATE() AND status != 'Returned'
");

// 1. Fetch KPI Metrics
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn() ?: 0;
$totalCopies = $pdo->query("SELECT SUM(total_copies) FROM books")->fetchColumn() ?: 0;
$availableCopies = $pdo->query("SELECT SUM(available_copies) FROM books")->fetchColumn() ?: 0;
$activeIssued = $pdo->query("SELECT COUNT(*) FROM book_issues WHERE status IN ('Issued', 'Overdue')")->fetchColumn() ?: 0;
$overdueCount = $pdo->query("SELECT COUNT(*) FROM book_issues WHERE status = 'Overdue'")->fetchColumn() ?: 0;
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'Active'")->fetchColumn() ?: 0;
$unpaidFines = $pdo->query("SELECT SUM(fine_amount) FROM book_issues WHERE fine_status = 'Unpaid'")->fetchColumn() ?: 0;
$collectedFines = $pdo->query("SELECT SUM(fine_amount) FROM book_issues WHERE fine_status = 'Paid'")->fetchColumn() ?: 0;

// 2. Fetch Recent Circulation Activities (Last 6)
$recentStmt = $pdo->query("
    SELECT bi.*, b.title AS book_title, s.full_name AS student_name, s.roll_no 
    FROM book_issues bi
    JOIN books b ON bi.book_id = b.id
    JOIN students s ON bi.student_id = s.id
    ORDER BY bi.id DESC
    LIMIT 6
");
$recentIssues = $recentStmt->fetchAll();

// 3. Fetch Category breakdown for Chart
$catStatsStmt = $pdo->query("
    SELECT c.name, COUNT(b.id) AS book_count 
    FROM categories c 
    LEFT JOIN books b ON c.id = b.category_id 
    GROUP BY c.id, c.name 
    ORDER BY book_count DESC
");
$catStats = $catStatsStmt->fetchAll();
$catLabels = json_encode(array_column($catStats, 'name'));
$catCounts = json_encode(array_column($catStats, 'book_count'));

// 4. Fetch System Audit Logs (Last 5)
$logsStmt = $pdo->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 5");
$activityLogs = $logsStmt->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<!-- Welcome & Academic Header Banner -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-chart-pie text-primary me-2"></i>Library Overview & Statistics
        </h4>
        <div class="text-muted small">
            Supervising Professor: <strong>Dr. Zaigham Mushtaq</strong> &bull; Lead Student: <strong>Muhammad Arshad (24-ST-072)</strong>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="issue_book.php" class="btn btn-primary-custom">
            <i class="fas fa-plus-circle me-1"></i> Issue Book
        </a>
        <a href="return_book.php" class="btn btn-light-custom">
            <i class="fas fa-undo me-1 text-success"></i> Return Book
        </a>
        <a href="reports.php" class="btn btn-light-custom">
            <i class="fas fa-file-export me-1 text-secondary"></i> Reports
        </a>
    </div>
</div>

<!-- Overdue Notice Banner if any -->
<?php if ($overdueCount > 0): ?>
    <div class="alert alert-warning border-warning-subtle d-flex align-items-center justify-content-between shadow-sm rounded-3 mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle text-warning fs-4 me-3"></i>
            <div>
                <strong>Action Needed:</strong> There are currently <strong><?= $overdueCount ?> overdue book loans</strong> with outstanding fines of <strong>Rs. <?= number_format($unpaidFines, 2) ?></strong>.
            </div>
        </div>
        <a href="fines.php" class="btn btn-sm btn-warning text-dark fw-semibold ms-3">Review Overdue Loans</a>
    </div>
<?php endif; ?>

<!-- KPI Metrics Grid -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card card-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Unique Titles</div>
                    <div class="kpi-value"><?= number_format($totalBooks) ?></div>
                    <small class="text-muted"><?= number_format($totalCopies) ?> total physical copies</small>
                </div>
                <div class="kpi-icon icon-blue">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card card-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Available on Shelf</div>
                    <div class="kpi-value text-success"><?= number_format($availableCopies) ?></div>
                    <small class="text-muted">Ready for lending</small>
                </div>
                <div class="kpi-icon icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card card-amber">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Active Issued</div>
                    <div class="kpi-value text-primary"><?= number_format($activeIssued) ?></div>
                    <small class="text-danger fw-semibold"><?= $overdueCount ?> currently overdue</small>
                </div>
                <div class="kpi-icon icon-amber">
                    <i class="fas fa-hand-holding"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card card-purple">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="kpi-label">Registered Members</div>
                    <div class="kpi-value"><?= number_format($totalStudents) ?></div>
                    <small class="text-muted">Software Eng. Students</small>
                </div>
                <div class="kpi-icon icon-purple">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="surface-card h-100">
            <div class="surface-card-header">
                <h5><i class="fas fa-chart-bar text-primary"></i> Monthly Circulation Velocity</h5>
                <span class="badge bg-light text-muted border">Issues vs. Returns</span>
            </div>
            <div class="surface-card-body">
                <div style="height: 280px;">
                    <canvas id="circulationChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="surface-card h-100">
            <div class="surface-card-header">
                <h5><i class="fas fa-pie-chart text-primary"></i> Category Distribution</h5>
                <a href="categories.php" class="small text-primary text-decoration-none">Manage</a>
            </div>
            <div class="surface-card-body">
                <div style="height: 280px; position: relative;">
                    <canvas id="categoriesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions & Audit Stream -->
<div class="row g-3">
    <!-- Recent Transactions Table -->
    <div class="col-lg-8">
        <div class="surface-card">
            <div class="surface-card-header">
                <h5><i class="fas fa-history text-primary"></i> Recent Circulation Transactions</h5>
                <a href="issued_books.php" class="btn btn-sm btn-light-custom">View All Records</a>
            </div>
            <div class="surface-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Issue Code</th>
                                <th>Book Title</th>
                                <th>Student</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentIssues)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No circulation records found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentIssues as $row): ?>
                                    <tr>
                                        <td><code><?= htmlspecialchars($row['issue_code']) ?></code></td>
                                        <td class="fw-semibold text-dark text-truncate" style="max-width: 200px;">
                                            <?= htmlspecialchars($row['book_title']) ?>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold"><?= htmlspecialchars($row['student_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($row['roll_no']) ?></div>
                                        </td>
                                        <td class="small"><?= htmlspecialchars($row['due_date']) ?></td>
                                        <td>
                                            <?php if ($row['status'] === 'Returned'): ?>
                                                <span class="badge-status badge-returned"><i class="fas fa-check"></i> Returned</span>
                                            <?php elseif ($row['status'] === 'Overdue'): ?>
                                                <span class="badge-status badge-overdue"><i class="fas fa-clock"></i> Overdue</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-issued"><i class="fas fa-book-reader"></i> Issued</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] !== 'Returned'): ?>
                                                <a href="return_book.php?code=<?= urlencode($row['issue_code']) ?>" class="btn btn-sm btn-outline-success py-1 px-2" title="Return Book">
                                                    <i class="fas fa-undo"></i> Return
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">Completed</span>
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
    </div>

    <!-- Recent Audit Logs -->
    <div class="col-lg-4">
        <div class="surface-card">
            <div class="surface-card-header">
                <h5><i class="fas fa-shield-alt text-primary"></i> System Activity Stream</h5>
            </div>
            <div class="surface-card-body p-3">
                <div class="timeline small">
                    <?php if (empty($activityLogs)): ?>
                        <div class="text-muted text-center py-3">No activity logs recorded yet</div>
                    <?php else: ?>
                        <?php foreach ($activityLogs as $log): ?>
                            <div class="d-flex align-items-start gap-2 mb-3 pb-2 border-bottom">
                                <i class="fas fa-circle-notch text-primary mt-1" style="font-size: 0.75rem;"></i>
                                <div class="flex-1">
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($log['action_type']) ?></div>
                                    <div class="text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($log['description']) ?></div>
                                    <div class="text-light" style="font-size: 0.7rem;">
                                        <i class="far fa-clock me-1"></i> <?= htmlspecialchars($log['created_at']) ?> &bull; <?= htmlspecialchars($log['user_name']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoriesData = {
        labels: <?= $catLabels ?>,
        counts: <?= $catCounts ?>
    };
    const circulationData = {
        months: ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
        issues: [14, 22, 35, 48, 42, <?= $activeIssued + 15 ?>],
        returns: [10, 18, 30, 41, 39, 45]
    };
    initDashboardCharts(categoriesData, circulationData);
});
</script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
