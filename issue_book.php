<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Book Issuance Module
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Issue Book to Student';
$pdo = getDbConnection();
$errors = [];

// Pre-fill parameters if provided via URL
$preSelectedStudentId = (int)($_GET['student_id'] ?? 0);
$preSelectedBookId = (int)($_GET['book_id'] ?? 0);

$defaultDuration = (int)getSystemSetting('max_issue_days', 14);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)($_POST['student_id'] ?? 0);
    $bookId = (int)($_POST['book_id'] ?? 0);
    $issueDate = cleanInput($_POST['issue_date'] ?? date('Y-m-d'));
    $dueDate = cleanInput($_POST['due_date'] ?? '');
    $notes = cleanInput($_POST['notes'] ?? '');

    // Validation checks
    if ($studentId <= 0) $errors[] = 'Please select a registered student.';
    if ($bookId <= 0) $errors[] = 'Please select a book to issue.';
    if (empty($issueDate)) $errors[] = 'Issue date is required.';
    if (empty($dueDate)) $errors[] = 'Due date is required.';

    if (empty($errors)) {
        // 1. Verify student standing & limits
        $stuStmt = $pdo->prepare("SELECT * FROM students WHERE id = ? LIMIT 1");
        $stuStmt->execute([$studentId]);
        $student = $stuStmt->fetch();

        if (!$student) {
            $errors[] = 'Selected student does not exist.';
        } elseif ($student['status'] !== 'Active') {
            $errors[] = "Cannot issue book. Student account status is '{$student['status']}'.";
        } else {
            // Check active loan count
            $loanCountStmt = $pdo->prepare("SELECT COUNT(*) FROM book_issues WHERE student_id = ? AND status IN ('Issued', 'Overdue')");
            $loanCountStmt->execute([$studentId]);
            $currentLoans = (int)$loanCountStmt->fetchColumn();

            if ($currentLoans >= (int)$student['max_books_allowed']) {
                $errors[] = "Student {$student['full_name']} has already reached their limit of {$student['max_books_allowed']} borrowed books.";
            }

            // Check if student already holds this exact book
            $holdingStmt = $pdo->prepare("SELECT id FROM book_issues WHERE student_id = ? AND book_id = ? AND status IN ('Issued', 'Overdue') LIMIT 1");
            $holdingStmt->execute([$studentId, $bookId]);
            if ($holdingStmt->fetch()) {
                $errors[] = "Student currently has a copy of this book already checked out.";
            }
        }

        // 2. Verify book availability
        $bookStmt = $pdo->prepare("SELECT * FROM books WHERE id = ? LIMIT 1");
        $bookStmt->execute([$bookId]);
        $book = $bookStmt->fetch();

        if (!$book) {
            $errors[] = 'Selected book does not exist.';
        } elseif ((int)$book['available_copies'] <= 0) {
            $errors[] = "Cannot issue. All physical copies of '{$book['title']}' are currently on loan (Out of Stock).";
        }
    }

    // 3. Execute Transaction
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Generate unique issue code
            $issueCode = 'ISS-' . date('Y') . '-' . str_pad((string)mt_rand(1000, 99999), 5, '0', STR_PAD_LEFT);

            // Insert issue record
            $issueStmt = $pdo->prepare("
                INSERT INTO book_issues (issue_code, book_id, student_id, issue_date, due_date, status, fine_amount, fine_status, notes, issued_by)
                VALUES (?, ?, ?, ?, ?, 'Issued', 0.00, 'None', ?, ?)
            ");
            $issuedBy = $_SESSION['user_name'] ?? 'Librarian';
            $issueStmt->execute([$issueCode, $bookId, $studentId, $issueDate, $dueDate, $notes, $issuedBy]);

            // Decrement book available copies
            $updateBookStmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
            $updateBookStmt->execute([$bookId]);

            // Commit transaction
            $pdo->commit();

            recordActivity('BOOK_ISSUE', "Issued '{$book['title']}' to {$student['full_name']} ({$student['roll_no']}) under code {$issueCode}");
            setFlash('success', "Book '{$book['title']}' has been successfully issued to {$student['full_name']} ({$student['roll_no']}) with Due Date {$dueDate}. Issue Code: <strong>{$issueCode}</strong>");
            header("Location: issued_books.php");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Transaction error: ' . $e->getMessage();
        }
    }
}

// Fetch active students
$students = $pdo->query("SELECT id, roll_no, full_name, department, semester FROM students WHERE status = 'Active' ORDER BY roll_no ASC")->fetchAll();

// Fetch books with available copies
$books = $pdo->query("
    SELECT b.id, b.isbn, b.title, b.author, b.available_copies, b.total_copies, c.name AS category_name 
    FROM books b 
    JOIN categories c ON b.category_id = c.id 
    WHERE b.available_copies > 0 
    ORDER BY b.title ASC
")->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-arrow-circle-up text-primary me-2"></i>Issue Book to Student
        </h4>
        <div class="text-muted small">Perform real-time eligibility checks, record loan transaction, and set return schedule</div>
    </div>
    <a href="issued_books.php" class="btn btn-light-custom">
        <i class="fas fa-list me-1"></i> View Circulation Records
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Cannot Complete Issuance:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="surface-card">
            <div class="surface-card-header">
                <h5><i class="fas fa-clipboard-check text-primary"></i> Issuance Transaction Form</h5>
            </div>
            <div class="surface-card-body">
                <form method="POST" action="issue_book.php">
                    <input type="hidden" id="loan_duration_days" value="<?= $defaultDuration ?>">

                    <div class="row g-3">
                        <!-- Student Selection -->
                        <div class="col-12">
                            <label for="student_id" class="form-label fw-semibold small text-muted">Select Student / Member <span class="text-danger">*</span></label>
                            <select class="form-select select2-enable" id="student_id" name="student_id" required>
                                <option value="">-- Choose Enrolled Student by Roll No or Name --</option>
                                <?php foreach ($students as $stu): ?>
                                    <option value="<?= $stu['id'] ?>" <?= ((isset($_POST['student_id']) ? $_POST['student_id'] : $preSelectedStudentId) == $stu['id']) ? 'selected' : '' ?>>
                                        [<?= htmlspecialchars($stu['roll_no']) ?>] <?= htmlspecialchars($stu['full_name']) ?> &bull; <?= htmlspecialchars($stu['department']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Book Selection -->
                        <div class="col-12">
                            <label for="book_id" class="form-label fw-semibold small text-muted">Select Book from Inventory <span class="text-danger">*</span></label>
                            <select class="form-select" id="book_id" name="book_id" required>
                                <option value="">-- Choose Available Book by Title or ISBN --</option>
                                <?php foreach ($books as $b): ?>
                                    <option value="<?= $b['id'] ?>" <?= ((isset($_POST['book_id']) ? $_POST['book_id'] : $preSelectedBookId) == $b['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($b['title']) ?> (by <?= htmlspecialchars($b['author']) ?>) &bull; <?= $b['available_copies'] ?> / <?= $b['total_copies'] ?> on shelf
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Issue Date -->
                        <div class="col-md-6">
                            <label for="issue_date" class="form-label fw-semibold small text-muted">Issue Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= htmlspecialchars($_POST['issue_date'] ?? date('Y-m-d')) ?>" required>
                        </div>

                        <!-- Due Date -->
                        <div class="col-md-6">
                            <label for="due_date" class="form-label fw-semibold small text-muted">Due Date (Default: +<?= $defaultDuration ?> days) <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="due_date" name="due_date" value="<?= htmlspecialchars($_POST['due_date'] ?? date('Y-m-d', strtotime("+{$defaultDuration} days"))) ?>" required>
                        </div>

                        <!-- Remarks / Notes -->
                        <div class="col-12">
                            <label for="notes" class="form-label fw-semibold small text-muted">Transaction Notes / Purpose</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="e.g. Reference for Final Year Project / Lab Assignment"><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                            <a href="issued_books.php" class="btn btn-light-custom">Cancel</a>
                            <button type="submit" class="btn btn-primary-custom px-4">
                                <i class="fas fa-check-circle me-1"></i> Confirm & Issue Book
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Circulation Policy Card -->
    <div class="col-lg-4">
        <div class="surface-card">
            <div class="surface-card-header">
                <h5><i class="fas fa-info-circle text-primary"></i> Circulation Rules</h5>
            </div>
            <div class="surface-card-body small">
                <div class="mb-3 pb-3 border-bottom">
                    <strong class="text-dark d-block mb-1"><i class="fas fa-calendar-day text-primary me-1"></i> Standard Loan Duration</strong>
                    <span class="text-muted">Books are lent for a standard period of <strong><?= $defaultDuration ?> days</strong>.</span>
                </div>
                <div class="mb-3 pb-3 border-bottom">
                    <strong class="text-dark d-block mb-1"><i class="fas fa-coins text-warning me-1"></i> Overdue Fine Policy</strong>
                    <span class="text-muted">Overdue books incur a penalty of <strong>Rs. <?= number_format((float)getSystemSetting('fine_per_day', 10), 2) ?> per day</strong> automatically calculated upon return.</span>
                </div>
                <div>
                    <strong class="text-dark d-block mb-1"><i class="fas fa-layer-group text-success me-1"></i> Borrowing Cap</strong>
                    <span class="text-muted">Students may hold a maximum of <strong><?= getSystemSetting('max_books_per_student', 3) ?> books concurrently</strong>.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
