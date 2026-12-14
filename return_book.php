<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Book Return & Fine Calculation Module
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Process Book Return';
$pdo = getDbConnection();
$errors = [];

$fineRate = (float)getSystemSetting('fine_per_day', 10.00);

// Selected Issue Code from URL or POST
$issueCode = cleanInput($_GET['code'] ?? ($_POST['issue_code'] ?? ''));
$selectedIssue = null;

if (!empty($issueCode)) {
    $stmt = $pdo->prepare("
        SELECT bi.*, b.title AS book_title, b.author AS book_author, b.isbn, b.id AS book_id,
               s.full_name AS student_name, s.roll_no, s.department, s.phone 
        FROM book_issues bi
        JOIN books b ON bi.book_id = b.id
        JOIN students s ON bi.student_id = s.id
        WHERE bi.issue_code = ? AND bi.status IN ('Issued', 'Overdue')
        LIMIT 1
    ");
    $stmt->execute([$issueCode]);
    $selectedIssue = $stmt->fetch();

    if (!$selectedIssue && empty($_POST)) {
        setFlash('warning', "No active or overdue loan found for code '{$issueCode}'. It may have already been returned.");
    }
}

// Handle Return Processing Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_return'])) {
    $issueId = (int)($_POST['issue_id'] ?? 0);
    $returnDate = cleanInput($_POST['return_date'] ?? date('Y-m-d'));
    $fineStatus = cleanInput($_POST['fine_status'] ?? 'None');
    $customFine = isset($_POST['fine_amount']) ? (float)$_POST['fine_amount'] : 0.00;
    $returnNotes = cleanInput($_POST['return_notes'] ?? '');

    if ($issueId <= 0) {
        $errors[] = 'Invalid circulation record specified.';
    }

    if (empty($errors)) {
        // Fetch current record
        $stmt = $pdo->prepare("SELECT * FROM book_issues WHERE id = ? AND status IN ('Issued', 'Overdue') LIMIT 1");
        $stmt->execute([$issueId]);
        $record = $stmt->fetch();

        if (!$record) {
            $errors[] = 'Record not found or already returned.';
        } else {
            // Re-calculate fine server-side for safety
            $overdueDetails = calculateOverdueDetails($record['due_date'], $returnDate, $fineRate);
            $fineAmount = $overdueDetails['fine_amount'];

            // If fine is 0, status is None
            if ($fineAmount <= 0) {
                $fineStatus = 'None';
            }

            try {
                $pdo->beginTransaction();

                // 1. Update book_issues
                $returnedBy = $_SESSION['user_name'] ?? 'Librarian';
                $updateStmt = $pdo->prepare("
                    UPDATE book_issues SET 
                        return_date = ?, 
                        status = 'Returned', 
                        fine_amount = ?, 
                        fine_status = ?, 
                        notes = CONCAT(COALESCE(notes, ''), ' | Return note: ', ?), 
                        returned_by = ? 
                    WHERE id = ?
                ");
                $updateStmt->execute([$returnDate, $fineAmount, $fineStatus, $returnNotes, $returnedBy, $issueId]);

                // 2. Increment books available copies
                $incStmt = $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
                $incStmt->execute([$record['book_id']]);

                $pdo->commit();

                recordActivity('BOOK_RETURN', "Processed return for loan {$record['issue_code']}. Fine: Rs. {$fineAmount} ({$fineStatus})");
                setFlash('success', "Book successfully returned and restocked onto the shelf. Fine recorded: Rs. " . number_format($fineAmount, 2) . " [{$fineStatus}].");
                header("Location: issued_books.php");
                exit();
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Return processing error: ' . $e->getMessage();
            }
        }
    }
}

// Fetch all active/overdue loans for the quick selector
$activeLoans = $pdo->query("
    SELECT bi.issue_code, bi.due_date, b.title AS book_title, s.full_name AS student_name, s.roll_no 
    FROM book_issues bi 
    JOIN books b ON bi.book_id = b.id 
    JOIN students s ON bi.student_id = s.id 
    WHERE bi.status IN ('Issued', 'Overdue') 
    ORDER BY bi.due_date ASC
")->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-arrow-circle-down text-success me-2"></i>Process Book Return & Fine Settlement
        </h4>
        <div class="text-muted small">Verify loan dates, calculate overdue duration, update stock, and collect fines</div>
    </div>
    <a href="issued_books.php" class="btn btn-light-custom">
        <i class="fas fa-list me-1"></i> View All Records
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger shadow-sm rounded-3 mb-4">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Issue Selector Card -->
<div class="surface-card mb-4">
    <div class="surface-card-body p-3">
        <form method="GET" action="return_book.php" class="row g-2 align-items-center">
            <div class="col-md-9">
                <label class="form-label small fw-semibold text-muted mb-1">Search or Select Active Borrowing Record</label>
                <select name="code" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Choose Active Loan (by Issue Code, Student Roll No, or Book) --</option>
                    <?php foreach ($activeLoans as $al): ?>
                        <option value="<?= htmlspecialchars($al['issue_code']) ?>" <?= $issueCode === $al['issue_code'] ? 'selected' : '' ?>>
                            [<?= htmlspecialchars($al['issue_code']) ?>] <?= htmlspecialchars($al['student_name']) ?> (<?= htmlspecialchars($al['roll_no']) ?>) &bull; <?= htmlspecialchars($al['book_title']) ?> &bull; Due: <?= $al['due_date'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mt-md-4">
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fas fa-search me-1"></i> Load Loan Details
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedIssue): 
    $overdue = calculateOverdueDetails($selectedIssue['due_date'], date('Y-m-d'), $fineRate);
?>
    <div class="row g-4">
        <!-- Return Form -->
        <div class="col-lg-8">
            <div class="surface-card">
                <div class="surface-card-header">
                    <h5><i class="fas fa-undo text-success"></i> Return Confirmation: <?= htmlspecialchars($selectedIssue['issue_code']) ?></h5>
                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($selectedIssue['issue_date']) ?> to <?= htmlspecialchars($selectedIssue['due_date']) ?></span>
                </div>
                <div class="surface-card-body">
                    <form method="POST" action="return_book.php">
                        <input type="hidden" name="process_return" value="1">
                        <input type="hidden" name="issue_id" value="<?= $selectedIssue['id'] ?>">
                        <input type="hidden" id="due_date_ref" value="<?= htmlspecialchars($selectedIssue['due_date']) ?>">
                        <input type="hidden" id="fine_rate_per_day" value="<?= $fineRate ?>">
                        <input type="hidden" id="fine_amount_input" name="fine_amount" value="<?= $overdue['fine_amount'] ?>">

                        <div class="row g-3">
                            <!-- Book & Student Summary Box -->
                            <div class="col-12">
                                <div class="p-3 bg-light rounded-3 border">
                                    <div class="row g-2">
                                        <div class="col-md-6 border-end-md">
                                            <small class="text-muted d-block">Book Being Returned</small>
                                            <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($selectedIssue['book_title']) ?></h6>
                                            <span class="small text-muted">Author: <?= htmlspecialchars($selectedIssue['book_author']) ?> &bull; ISBN: <?= htmlspecialchars($selectedIssue['isbn']) ?></span>
                                        </div>
                                        <div class="col-md-6 ps-md-3">
                                            <small class="text-muted d-block">Borrowing Student</small>
                                            <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($selectedIssue['student_name']) ?> (<?= htmlspecialchars($selectedIssue['roll_no']) ?>)</h6>
                                            <span class="small text-muted"><?= htmlspecialchars($selectedIssue['department']) ?> &bull; <?= htmlspecialchars($selectedIssue['phone']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Return Date Field -->
                            <div class="col-md-6">
                                <label for="return_date" class="form-label fw-semibold small text-muted">Actual Return Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="return_date" name="return_date" value="<?= date('Y-m-d') ?>" required>
                                <small class="text-muted">Change date to dynamically preview historical or backdated calculations.</small>
                            </div>

                            <!-- Dynamic Fine Calculation Box -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-muted">Overdue Status & Penalty</label>
                                <div class="p-2 px-3 bg-light rounded-2 border">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small text-muted">Overdue Days:</span>
                                        <strong id="overdue_days_display" class="small"><?= $overdue['days_overdue'] ?> Day(s)</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="small text-muted">Calculated Fine (@ Rs. <?= number_format($fineRate, 2) ?>/day):</span>
                                        <strong id="calculated_fine_display" class="fs-5 <?= $overdue['fine_amount'] > 0 ? 'text-danger' : 'text-success' ?>">
                                            Rs. <?= number_format($overdue['fine_amount'], 2) ?>
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Fine Payment Status Selection -->
                            <div class="col-md-6">
                                <label for="fine_status" class="form-label fw-semibold small text-muted">Fine Settlement Status</label>
                                <select class="form-select" id="fine_status" name="fine_status">
                                    <option value="Paid" <?= $overdue['fine_amount'] > 0 ? 'selected' : '' ?>>Paid (Cash Received on Counter)</option>
                                    <option value="Unpaid">Unpaid (Leave as Pending Balance on Student Profile)</option>
                                    <option value="Waived">Waived (Departmental Exemption / Academic Approval)</option>
                                    <option value="None" <?= $overdue['fine_amount'] == 0 ? 'selected' : '' ?>>None (Returned On Time)</option>
                                </select>
                            </div>

                            <!-- Return Remarks -->
                            <div class="col-md-6">
                                <label for="return_notes" class="form-label fw-semibold small text-muted">Condition Notes</label>
                                <input type="text" class="form-control" id="return_notes" name="return_notes" placeholder="Book condition inspected, undamaged...">
                            </div>

                            <!-- Submit -->
                            <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                                <a href="return_book.php" class="btn btn-light-custom">Cancel</a>
                                <button type="submit" class="btn btn-primary-custom px-4">
                                    <i class="fas fa-check-double me-1"></i> Complete Return & Restock
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Overdue Policy Card -->
        <div class="col-lg-4">
            <div class="surface-card">
                <div class="surface-card-header">
                    <h5><i class="fas fa-calculator text-primary"></i> Computation Formula</h5>
                </div>
                <div class="surface-card-body small">
                    <p class="text-muted">
                        In accordance with the 5th-semester project specifications approved by <strong>Dr. Zaigham Mushtaq</strong>:
                    </p>
                    <div class="p-2 bg-light rounded border font-monospace small mb-3">
                        Fine = MAX(0, ReturnDate - DueDate) &times; Rs. <?= number_format($fineRate, 2) ?>
                    </div>
                    <ul class="text-muted ps-3 mb-0">
                        <li>Returns on or before the due date result in <strong>Rs. 0.00</strong> fine.</li>
                        <li>Overdue records increment automatically each day until the book is marked <code>Returned</code>.</li>
                        <li>The book's <code>available_copies</code> count in the database is automatically incremented upon confirmation.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
