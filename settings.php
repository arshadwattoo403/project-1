<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Institutional & Circulation Settings
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'System & Library Settings';
$pdo = getDbConnection();
$errors = [];

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $settingsToUpdate = [
        'university_name' => cleanInput($_POST['university_name'] ?? ''),
        'department_name' => cleanInput($_POST['department_name'] ?? ''),
        'course_name' => cleanInput($_POST['course_name'] ?? ''),
        'instructor_name' => cleanInput($_POST['instructor_name'] ?? ''),
        'student_name' => cleanInput($_POST['student_name'] ?? ''),
        'fine_per_day' => number_format((float)($_POST['fine_per_day'] ?? 10), 2, '.', ''),
        'max_issue_days' => (string)(int)($_POST['max_issue_days'] ?? 14),
        'max_books_per_student' => (string)(int)($_POST['max_books_per_student'] ?? 3)
    ];

    try {
        $stmt = $pdo->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = ?");
        foreach ($settingsToUpdate as $key => $val) {
            $stmt->execute([$val, $key]);
        }
        recordActivity('SETTINGS_UPDATE', 'Updated institutional parameters and circulation rules');
        setFlash('success', 'System settings saved successfully.');
        header("Location: settings.php");
        exit();
    } catch (Exception $e) {
        $errors[] = 'Update failed: ' . $e->getMessage();
    }
}

// Fetch all settings
$settingsRows = $pdo->query("SELECT * FROM system_settings")->fetchAll();
$settings = [];
foreach ($settingsRows as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-sliders-h text-primary me-2"></i>Institutional & System Settings
        </h4>
        <div class="text-muted small">Configure university headers, circulation duration, and daily penalty calculation rates</div>
    </div>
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

<div class="row g-4">
    <div class="col-lg-8">
        <div class="surface-card">
            <div class="surface-card-header">
                <h5><i class="fas fa-university text-primary"></i> Academic & Course Configuration</h5>
            </div>
            <div class="surface-card-body">
                <form method="POST" action="settings.php">
                    <input type="hidden" name="save_settings" value="1">

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Institutional Metadata</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">University Name</label>
                            <input type="text" name="university_name" class="form-control" value="<?= htmlspecialchars($settings['university_name'] ?? 'Punjab Tianjin University of Technology (PTUT)') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Academic Department</label>
                            <input type="text" name="department_name" class="form-control" value="<?= htmlspecialchars($settings['department_name'] ?? 'Department of Software Engineering Technology') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Course / Subject</label>
                            <input type="text" name="course_name" class="form-control" value="<?= htmlspecialchars($settings['course_name'] ?? 'Project 1 (Lab)') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Supervising Professor</label>
                            <input type="text" name="instructor_name" class="form-control" value="<?= htmlspecialchars($settings['instructor_name'] ?? 'Dr. Zaigham Mushtaq') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Lead Student Developer</label>
                            <input type="text" name="student_name" class="form-control" value="<?= htmlspecialchars($settings['student_name'] ?? 'Muhammad Arshad (24-ST-072)') ?>" required>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Circulation & Fine Rules</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Fine Rate Per Day (PKR)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">Rs.</span>
                                <input type="number" step="0.50" name="fine_per_day" class="form-control" value="<?= htmlspecialchars($settings['fine_per_day'] ?? '10.00') ?>" required>
                            </div>
                            <small class="text-muted">Charged on overdue returns.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Standard Loan Period (Days)</label>
                            <input type="number" name="max_issue_days" class="form-control" value="<?= htmlspecialchars($settings['max_issue_days'] ?? '14') ?>" required>
                            <small class="text-muted">Default days between issue & due date.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Max Books Allowed Per Student</label>
                            <input type="number" name="max_books_per_student" class="form-control" value="<?= htmlspecialchars($settings['max_books_per_student'] ?? '3') ?>" required>
                            <small class="text-muted">Concurrent active loan ceiling.</small>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- System Diagnostic Summary -->
    <div class="col-lg-4">
        <div class="surface-card">
            <div class="surface-card-header">
                <h5><i class="fas fa-server text-primary"></i> Environment Diagnostics</h5>
            </div>
            <div class="surface-card-body small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Server Software:</span>
                    <strong><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'PHP CLI / Built-in') ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">PHP Engine:</span>
                    <strong><?= phpversion() ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">PDO Driver:</span>
                    <strong class="text-success"><i class="fas fa-check me-1"></i> mysql (Active)</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Database Engine:</span>
                    <strong>MySQL / InnoDB</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Default Timezone:</span>
                    <strong><?= date_default_timezone_get() ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Server Local Clock:</span>
                    <strong><?= date('Y-m-d H:i:s') ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
