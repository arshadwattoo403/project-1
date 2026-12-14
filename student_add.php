<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Student Registration
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Register New Student';
$pdo = getDbConnection();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollNo = strtoupper(cleanInput($_POST['roll_no'] ?? ''));
    $fullName = cleanInput($_POST['full_name'] ?? '');
    $email = cleanInput($_POST['email'] ?? '');
    $phone = cleanInput($_POST['phone'] ?? '');
    $department = cleanInput($_POST['department'] ?? 'Software Engineering Technology');
    $semester = cleanInput($_POST['semester'] ?? '5th Semester');
    $session = cleanInput($_POST['session'] ?? '2022-2026');
    $maxBooks = (int)($_POST['max_books_allowed'] ?? 3);
    $status = cleanInput($_POST['status'] ?? 'Active');

    if (empty($rollNo)) $errors[] = 'Student Roll Number is required (e.g. 24-ST-072).';
    if (empty($fullName)) $errors[] = 'Full student name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid university email is required.';
    if (empty($phone)) $errors[] = 'Contact phone number is required.';

    // Check duplicate Roll No or Email
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT id FROM students WHERE roll_no = ? OR email = ? LIMIT 1");
        $checkStmt->execute([$rollNo, $email]);
        if ($checkStmt->fetch()) {
            $errors[] = "A student member with Roll Number '{$rollNo}' or Email '{$email}' already exists.";
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO students (roll_no, full_name, email, phone, department, semester, session, status, max_books_allowed)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $rollNo, $fullName, $email, $phone, $department, $semester, $session, $status, $maxBooks
            ]);

            recordActivity('STUDENT_ADD', "Registered new student: {$fullName} ({$rollNo})");
            setFlash('success', "Student member {$fullName} ({$rollNo}) registered successfully.");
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
            <i class="fas fa-user-plus text-primary me-2"></i>Register New Student Member
        </h4>
        <div class="text-muted small">Enroll university students into the centralized library system</div>
    </div>
    <a href="students.php" class="btn btn-light-custom">
        <i class="fas fa-arrow-left me-1"></i> Back to Directory
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Please correct the following errors:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="surface-card">
    <div class="surface-card-header">
        <h5><i class="fas fa-id-card text-primary"></i> Student Profile Information</h5>
    </div>
    <div class="surface-card-body">
        <form method="POST" action="student_add.php">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="roll_no" class="form-label fw-semibold small text-muted">Roll Number (Student ID) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control font-monospace" id="roll_no" name="roll_no" placeholder="e.g. 24-ST-072" value="<?= htmlspecialchars($_POST['roll_no'] ?? '') ?>" required>
                    <small class="text-muted">Standard PTUT department format (e.g., 24-ST-072).</small>
                </div>

                <div class="col-md-6">
                    <label for="full_name" class="form-label fw-semibold small text-muted">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="full_name" name="full_name" placeholder="e.g. Muhammad Arshad" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small text-muted">University Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="e.g. arshad.24st072@ptut.edu.pk" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small text-muted">Contact Phone Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="e.g. +92 300 1234567" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                </div>

                <div class="col-md-4">
                    <label for="department" class="form-label fw-semibold small text-muted">Department</label>
                    <select class="form-select" id="department" name="department">
                        <option value="Software Engineering Technology" selected>Software Engineering Technology</option>
                        <option value="Computer Engineering Technology">Computer Engineering Technology</option>
                        <option value="Electrical Engineering Technology">Electrical Engineering Technology</option>
                        <option value="Mechanical Engineering Technology">Mechanical Engineering Technology</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="semester" class="form-label fw-semibold small text-muted">Semester</label>
                    <select class="form-select" id="semester" name="semester">
                        <option value="1st Semester">1st Semester</option>
                        <option value="2nd Semester">2nd Semester</option>
                        <option value="3rd Semester">3rd Semester</option>
                        <option value="4th Semester">4th Semester</option>
                        <option value="5th Semester" selected>5th Semester</option>
                        <option value="6th Semester">6th Semester</option>
                        <option value="7th Semester">7th Semester</option>
                        <option value="8th Semester">8th Semester</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="session" class="form-label fw-semibold small text-muted">Academic Session</label>
                    <input type="text" class="form-control" id="session" name="session" placeholder="e.g. 2022-2026" value="<?= htmlspecialchars($_POST['session'] ?? '2022-2026') ?>">
                </div>

                <div class="col-md-6">
                    <label for="max_books_allowed" class="form-label fw-semibold small text-muted">Max Concurrent Borrow Limit</label>
                    <input type="number" class="form-control" id="max_books_allowed" name="max_books_allowed" min="1" max="10" value="<?= htmlspecialchars($_POST['max_books_allowed'] ?? '3') ?>">
                    <small class="text-muted">Standard departmental policy is 3 books.</small>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold small text-muted">Membership Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="Active" selected>Active</option>
                        <option value="Suspended">Suspended</option>
                        <option value="Graduated">Graduated</option>
                    </select>
                </div>

                <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="students.php" class="btn btn-light-custom">Cancel</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-user-check me-1"></i> Register Student Member
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
