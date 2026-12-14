<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Analytics, Reporting & Audit Export
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pdo = getDbConnection();

$reportType = cleanInput($_GET['type'] ?? 'circulation');
$startDate = cleanInput($_GET['start_date'] ?? date('Y-m-01'));
$endDate = cleanInput($_GET['end_date'] ?? date('Y-m-d'));
$exportCsv = isset($_GET['export_csv']) && $_GET['export_csv'] == '1';

// Handle CSV Export
if ($exportCsv) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=PTUT_Library_Report_' . $reportType . '_' . date('Ymd_His') . '.csv');
    $output = fopen('php://output', 'w');

    if ($reportType === 'circulation') {
        fputcsv($output, ['Issue Code', 'Book Title', 'ISBN', 'Student Name', 'Roll Number', 'Department', 'Issue Date', 'Due Date', 'Return Date', 'Status', 'Fine Amount', 'Fine Status']);
        $stmt = $pdo->prepare("
            SELECT bi.issue_code, b.title, b.isbn, s.full_name, s.roll_no, s.department, bi.issue_date, bi.due_date, COALESCE(bi.return_date, 'N/A'), bi.status, bi.fine_amount, bi.fine_status 
            FROM book_issues bi 
            JOIN books b ON bi.book_id = b.id 
            JOIN students s ON bi.student_id = s.id 
            WHERE bi.issue_date BETWEEN ? AND ? 
            ORDER BY bi.id DESC
        ");
        $stmt->execute([$startDate, $endDate]);
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            fputcsv($output, $row);
        }
    } elseif ($reportType === 'inventory') {
        fputcsv($output, ['ISBN', 'Title', 'Author', 'Category', 'Total Copies', 'Available Copies', 'Shelf No', 'Rack No', 'Stock Status']);
        $stmt = $pdo->query("
            SELECT b.isbn, b.title, b.author, c.name, b.total_copies, b.available_copies, b.shelf_no, b.rack_no, b.status 
            FROM books b 
            JOIN categories c ON b.category_id = c.id 
            ORDER BY b.title ASC
        ");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            fputcsv($output, $row);
        }
    } elseif ($reportType === 'overdue') {
        fputcsv($output, ['Issue Code', 'Student Name', 'Roll Number', 'Phone', 'Book Title', 'Due Date', 'Fine Amount (PKR)', 'Fine Status']);
        $stmt = $pdo->query("
            SELECT bi.issue_code, s.full_name, s.roll_no, s.phone, b.title, bi.due_date, bi.fine_amount, bi.fine_status 
            FROM book_issues bi 
            JOIN books b ON bi.book_id = b.id 
            JOIN students s ON bi.student_id = s.id 
            WHERE bi.status = 'Overdue' OR bi.fine_amount > 0 
            ORDER BY bi.due_date ASC
        ");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            fputcsv($output, $row);
        }
    }
    fclose($output);
    exit();
}

$pageTitle = 'Audit Reports & Analytics';

// Fetch Report Data based on selection
$reportData = [];
if ($reportType === 'circulation') {
    $stmt = $pdo->prepare("
        SELECT bi.*, b.title AS book_title, b.isbn, s.full_name AS student_name, s.roll_no, s.department 
        FROM book_issues bi 
        JOIN books b ON bi.book_id = b.id 
        JOIN students s ON bi.student_id = s.id 
        WHERE bi.issue_date BETWEEN ? AND ? 
        ORDER BY bi.id DESC
    ");
    $stmt->execute([$startDate, $endDate]);
    $reportData = $stmt->fetchAll();
} elseif ($reportType === 'inventory') {
    $reportData = $pdo->query("
        SELECT b.*, c.name AS category_name 
        FROM books b 
        JOIN categories c ON b.category_id = c.id 
        ORDER BY b.title ASC
    ")->fetchAll();
} elseif ($reportType === 'overdue') {
    $reportData = $pdo->query("
        SELECT bi.*, b.title AS book_title, b.isbn, s.full_name AS student_name, s.roll_no, s.department, s.phone 
        FROM book_issues bi 
        JOIN books b ON bi.book_id = b.id 
        JOIN students s ON bi.student_id = s.id 
        WHERE bi.status = 'Overdue' OR bi.fine_amount > 0 
        ORDER BY bi.due_date ASC
    ")->fetchAll();
}

include_once __DIR__ . '/includes/header.php';
?>

<!-- Printable Academic Report Header (visible only on print) -->
<div class="d-none d-print-block text-center mb-4 pb-3 border-bottom">
    <h3 class="fw-bold mb-1">Punjab Tianjin University of Technology (PTUT)</h3>
    <h5 class="text-secondary mb-1">Department of Software Engineering Technology</h5>
    <div class="small text-muted">Course: Project 1 (Lab) &bull; Project #101: Library Management System</div>
    <div class="small text-muted">Professor: <strong>Dr. Zaigham Mushtaq</strong> &bull; Lead Developer: <strong>Muhammad Arshad (24-ST-072)</strong></div>
    <div class="fw-bold mt-2 text-uppercase">Official <?= strtoupper($reportType) ?> Report &bull; Generated: <?= date('d M Y, H:i') ?></div>
</div>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 no-print">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-file-alt text-primary me-2"></i>Institutional Reports & Audit Logs
        </h4>
        <div class="text-muted small">Filter circulation trends, export official spreadsheets, or generate printer-friendly summaries</div>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-light-custom">
            <i class="fas fa-print me-1"></i> Print Report
        </button>
        <a href="reports.php?type=<?= urlencode($reportType) ?>&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>&export_csv=1" class="btn btn-primary-custom">
            <i class="fas fa-file-csv me-1"></i> Export to CSV
        </a>
    </div>
</div>

<!-- Filter Criteria Card -->
<div class="surface-card mb-4 no-print">
    <div class="surface-card-body p-3">
        <form method="GET" action="reports.php" class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Report Classification</label>
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="circulation" <?= $reportType === 'circulation' ? 'selected' : '' ?>>Circulation Activity (Issues & Returns)</option>
                    <option value="overdue" <?= $reportType === 'overdue' ? 'selected' : '' ?>>Overdue Books & Fine Collection</option>
                    <option value="inventory" <?= $reportType === 'inventory' ? 'selected' : '' ?>>Full Book Inventory & Stock Status</option>
                </select>
            </div>

            <?php if ($reportType === 'circulation'): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($startDate) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($endDate) ?>">
                </div>
            <?php else: ?>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted mb-1">Scope</label>
                    <div class="form-control bg-light text-muted small">All Active Institutional Records</div>
                </div>
            <?php endif; ?>

            <div class="col-md-2 mt-md-4">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fas fa-sync-alt me-1"></i> Generate
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Report Table Output -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5>
            <span><?= ucfirst($reportType) ?> Audit Record</span>
            <span class="badge bg-secondary-subtle text-secondary ms-2 fs-6"><?= count($reportData) ?> rows</span>
        </h5>
        <span class="small text-muted no-print">Generated: <?= date('Y-m-d H:i') ?></span>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <?php if ($reportType === 'circulation'): ?>
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Issue Code</th>
                            <th>Book Title & ISBN</th>
                            <th>Student Member</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine (PKR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reportData)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">No records found for specified dates.</td></tr>
                        <?php else: ?>
                            <?php foreach ($reportData as $row): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($row['issue_code']) ?></code></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['book_title']) ?></div>
                                        <div class="small text-muted">ISBN: <?= htmlspecialchars($row['isbn']) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($row['student_name']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($row['roll_no']) ?> &bull; <?= htmlspecialchars($row['department']) ?></div>
                                    </td>
                                    <td class="small"><?= htmlspecialchars($row['issue_date']) ?></td>
                                    <td class="small"><?= htmlspecialchars($row['due_date']) ?></td>
                                    <td class="small"><?= htmlspecialchars($row['return_date'] ?? '—') ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['status']) ?></span></td>
                                    <td>Rs. <?= number_format($row['fine_amount'], 2) ?> (<?= $row['fine_status'] ?>)</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php elseif ($reportType === 'inventory'): ?>
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Book Title & Author</th>
                            <th>Category</th>
                            <th>Shelf Location</th>
                            <th>Total Copies</th>
                            <th>Available</th>
                            <th>Stock Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportData as $row): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($row['isbn']) ?></code></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['title']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($row['author']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($row['category_name']) ?></td>
                                <td><?= htmlspecialchars($row['shelf_no'] ?? 'A-1') ?> (<?= htmlspecialchars($row['rack_no'] ?? 'R-01') ?>)</td>
                                <td><?= $row['total_copies'] ?></td>
                                <td class="fw-bold text-success"><?= $row['available_copies'] ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $row['status'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php elseif ($reportType === 'overdue'): ?>
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Issue Code</th>
                            <th>Student Member</th>
                            <th>Contact Phone</th>
                            <th>Book Title</th>
                            <th>Due Date</th>
                            <th>Fine Amount</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportData as $row): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($row['issue_code']) ?></code></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['student_name']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($row['roll_no']) ?> &bull; <?= htmlspecialchars($row['department']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['book_title']) ?></td>
                                <td class="text-danger fw-semibold"><?= htmlspecialchars($row['due_date']) ?></td>
                                <td class="fw-bold text-danger">Rs. <?= number_format($row['fine_amount'], 2) ?></td>
                                <td><span class="badge bg-danger-subtle text-danger"><?= htmlspecialchars($row['fine_status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Printable Signatures Block (visible on print) -->
<div class="d-none d-print-block mt-5 pt-4">
    <div class="row text-center">
        <div class="col-4">
            <div class="border-top pt-2">
                <strong>Muhammad Arshad (24-ST-072)</strong>
                <div class="small text-muted">Librarian / Student In-charge</div>
            </div>
        </div>
        <div class="col-4">
            <div class="border-top pt-2">
                <strong>Dr. Zaigham Mushtaq</strong>
                <div class="small text-muted">Course Professor / Project Lead</div>
            </div>
        </div>
        <div class="col-4">
            <div class="border-top pt-2">
                <strong>Department Stamp / Seal</strong>
                <div class="small text-muted">Software Engineering Technology</div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
