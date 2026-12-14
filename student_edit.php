<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Edit Student Member
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Edit Student Member';
$pdo = getDbConnection();
$errors = [];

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollNo = strtoupper(cleanInput($_POST['roll_no'] ?? ''));
    $fullName = cleanInput($_POST['full_name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $phone = cleanInput($_POST['phone'] ?? '');
    $department = cleanInput($_POST['department'] ?? '');
    $semester = cleanInput($_POST['semester'] ?? '');
    $session = cleanInput($_POST['session'] ?? '');
    $maxBooks = (int)($_POST['max_books_allowed'] ?? 3);
    $status = cleanInput($_POST['status'] ?? 'Active');

    if (empty($rollNo)) $errors[] = 'Roll Number is required.';
    if (empty($fullName)) $errors[] = 'Student full name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';

    // Check duplicate
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT id FROM students WHERE (roll_no = ? OR email = ?) AND id != ? LIMIT 1");
        $checkStmt->execute([$rollNo, $email, $id]);
        if ($checkStmt->fetch()) {
            $errors[] = "Another student with Roll Number '{$rollNo}' or Email '{$email}' already exists.";
        }
    }

    if (empty($errors)) {
        try {
            $updateStmt = $pdo->prepare("
                UPDATE students SET 
                    roll_no = ?, full_name = ?, email = ?, phone = ?, 
                    department = ?, semester = ?, session = ?, status = ?, max_books_allowed = ?
                WHERE id = ?
            ");
            $updateStmt->execute([
                $rollNo, $fullName, $email, $phone,
                $department, $semester, $session, $status, $maxBooks, $id
            ]);

            recordActivity('STUDENT_EDIT', "Updated student record for {$fullName} ({$rollNo})");
            setFlash('success', "Student member {$fullName} updated successfully.");
            header("Location: students.php");
            exit();
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-user-edit text-primary me-2"></i>Modify Student Profile
        </h4>
        <div class="text-muted small">Update enrollment details, borrowing limit, or account standing</div>
    </div>
    <a href="students.php" class="btn btn-light-custom">
        <i class="fas fa-arrow-left me-1"></i> Back to Directory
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

<div class="surface-card">
    <div class="surface-card-header">
        <h5><i class="fas fa-id-card text-primary"></i> Edit Profile: <?= htmlspecialchars($student['full_name']) ?> (<?= htmlspecialchars($student['roll_no']) ?>)</h5>
    </div>
    <div class="surface-card-body">
        <form method="POST" action="student_edit.php?id=<?= $id ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="roll_no" class="form-label fw-semibold small text-muted">Roll Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control font-monospace" id="roll_no" name="roll_no" value="<?= htmlspecialchars($_POST['roll_no'] ?? $student['roll_no']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="full_name" class="form-label fw-semibold small text-muted">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? $student['full_name']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small text-muted">University Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $student['email']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small text-muted">Contact Phone <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? $student['phone']) ?>" required>
                </div>

                <div class="col-md-4">
                    <label for="department" class="form-label fw-semibold small text-muted">Department</label>
                    <input type="text" class="form-control" id="department" name="department" value="<?= htmlspecialchars($_POST['department'] ?? $student['department']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="semester" class="form-label fw-semibold small text-muted">Semester</label>
                    <input type="text" class="form-control" id="semester" name="semester" value="<?= htmlspecialchars($_POST['semester'] ?? $student['semester']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="session" class="form-label fw-semibold small text-muted">Session</label>
                    <input type="text" class="form-control" id="session" name="session" value="<?= htmlspecialchars($_POST['session'] ?? $student['session']) ?>">
                </div>

                <div class="col-md-6">
                    <label for="max_books_allowed" class="form-label fw-semibold small text-muted">Max Allowed Books</label>
                    <input type="number" class="form-control" id="max_books_allowed" name="max_books_allowed" min="1" max="10" value="<?= htmlspecialchars($_POST['max_books_allowed'] ?? $student['max_books_allowed']) ?>">
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold small text-muted">Account Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="Active" <?= ((isset($_POST['status']) ? $_POST['status'] : $student['status']) === 'Active') ? 'selected' : '' ?>>Active</option>
                        <option value="Suspended" <?= ((isset($_POST['status']) ? $_POST['status'] : $student['status']) === 'Suspended') ? 'selected' : '' ?>>Suspended</option>
                        <option value="Graduated" <?= ((isset($_POST['status']) ? $_POST['status'] : $student['status']) === 'Graduated') ? 'selected' : '' ?>>Graduated</option>
                    </select>
                </div>

                <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="students.php" class="btn btn-light-custom">Cancel</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
