<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Disciplinary Categories
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Book Categories';
$pdo = getDbConnection();
$errors = [];

// Handle New Category Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = cleanInput($_POST['name'] ?? '');
    $code = strtoupper(cleanInput($_POST['code'] ?? ''));
    $desc = cleanInput($_POST['description'] ?? '');

    if (empty($name)) $errors[] = 'Category name is required.';
    if (empty($code)) $errors[] = 'Category code is required (e.g. CS-SE).';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name, code, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $code, $desc]);
            recordActivity('CATEGORY_ADD', "Added new category: {$name} ({$code})");
            setFlash('success', "Category '{$name}' created successfully.");
            header("Location: categories.php");
            exit();
        } catch (Exception $e) {
            $errors[] = 'Category name or code already exists.';
        }
    }
}

// Handle Category Deletion
if (isset($_GET['delete_id'])) {
    $delId = (int)$_GET['delete_id'];
    // Check if books are assigned
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE category_id = ?");
    $checkStmt->execute([$delId]);
    $bookCount = $checkStmt->fetchColumn();

    if ($bookCount > 0) {
        setFlash('danger', "Cannot delete category. There are {$bookCount} book(s) assigned to it. Please reclassify or remove those books first.");
    } else {
        $delStmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $delStmt->execute([$delId]);
        recordActivity('CATEGORY_DELETE', "Deleted category ID #{$delId}");
        setFlash('success', "Category deleted successfully.");
    }
    header("Location: categories.php");
    exit();
}

// Fetch Categories with Book Counts
$categories = $pdo->query("
    SELECT c.*, COUNT(b.id) AS total_books, COALESCE(SUM(b.total_copies), 0) AS total_copies 
    FROM categories c 
    LEFT JOIN books b ON c.id = b.category_id 
    GROUP BY c.id 
    ORDER BY c.name ASC
")->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-tags text-primary me-2"></i>Academic Subject Categories
        </h4>
        <div class="text-muted small">Organize books into Software Engineering, AI, Databases, Networks, and Systems</div>
    </div>
    <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus-circle me-1"></i> Add Category
    </button>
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

<div class="row g-3">
    <?php foreach ($categories as $cat): ?>
        <div class="col-md-6 col-lg-4">
            <div class="surface-card h-100 mb-0">
                <div class="surface-card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold"><?= htmlspecialchars($cat['code']) ?></span>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v text-muted"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <a href="books.php?category=<?= $cat['id'] ?>" class="dropdown-item small">
                                            <i class="fas fa-search me-2 text-muted"></i> View Books
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a href="categories.php?delete_id=<?= $cat['id'] ?>" class="dropdown-item small text-danger confirm-delete" data-item="category">
                                            <i class="fas fa-trash me-2"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($cat['name']) ?></h5>
                        <p class="text-muted small mb-3" style="min-height: 40px;">
                            <?= htmlspecialchars($cat['description'] ?: 'No category notes provided.') ?>
                        </p>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted">
                            <i class="fas fa-book me-1 text-primary"></i> <strong><?= $cat['total_books'] ?></strong> Titles
                        </span>
                        <span class="small text-muted">
                            <i class="fas fa-layer-group me-1 text-success"></i> <strong><?= $cat['total_copies'] ?></strong> Copies
                        </span>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal: Add Category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="categories.php" class="modal-content">
            <input type="hidden" name="action" value="add">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-tag text-primary me-2"></i>Create New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Cloud Computing & DevOps" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Classification Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="e.g. CS-CLOUD" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Description / Subject Scope</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Overview of covered subjects..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-custom" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom">Create Category</button>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
