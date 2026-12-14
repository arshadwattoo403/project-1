<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Add New Book Entry
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Add New Book';
$pdo = getDbConnection();
$errors = [];

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = cleanInput($_POST['isbn'] ?? '');
    $title = cleanInput($_POST['title'] ?? '');
    $author = cleanInput($_POST['author'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $publisher = cleanInput($_POST['publisher'] ?? '');
    $pubYear = !empty($_POST['publication_year']) ? (int)$_POST['publication_year'] : null;
    $edition = cleanInput($_POST['edition'] ?? '1st Edition');
    $totalCopies = (int)($_POST['total_copies'] ?? 1);
    $shelfNo = cleanInput($_POST['shelf_no'] ?? 'Shelf-1');
    $rackNo = cleanInput($_POST['rack_no'] ?? 'Rack-01');
    $description = cleanInput($_POST['description'] ?? '');

    // Validation
    if (empty($isbn)) $errors[] = 'ISBN number is required.';
    if (empty($title)) $errors[] = 'Book title is required.';
    if (empty($author)) $errors[] = 'Author name is required.';
    if ($categoryId <= 0) $errors[] = 'Please select a valid book category.';
    if ($totalCopies < 1) $errors[] = 'Total copies must be at least 1.';

    // Check duplicate ISBN
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT id FROM books WHERE isbn = ? LIMIT 1");
        $checkStmt->execute([$isbn]);
        if ($checkStmt->fetch()) {
            $errors[] = "A book with ISBN '{$isbn}' already exists in the catalog.";
        }
    }

    // Insert record
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO books (isbn, title, author, category_id, publisher, publication_year, edition, total_copies, available_copies, shelf_no, rack_no, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $isbn, $title, $author, $categoryId, $publisher, $pubYear, $edition,
                $totalCopies, $totalCopies, $shelfNo, $rackNo, $description
            ]);

            recordActivity('BOOK_ADD', "Added new book: '{$title}' by {$author} (ISBN: {$isbn})");
            setFlash('success', "Book '{$title}' has been successfully cataloged into the library inventory.");
            header("Location: books.php");
            exit();
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-plus-circle text-primary me-2"></i>Add New Book to Inventory
        </h4>
        <div class="text-muted small">Catalog incoming textbooks, lab manuals, and academic references</div>
    </div>
    <a href="books.php" class="btn btn-light-custom">
        <i class="fas fa-arrow-left me-1"></i> Back to Inventory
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
        <h5><i class="fas fa-book-medical text-primary"></i> Book Specification Details</h5>
    </div>
    <div class="surface-card-body">
        <form method="POST" action="book_add.php">
            <div class="row g-3">
                <!-- ISBN with generator -->
                <div class="col-md-6">
                    <label for="isbn" class="form-label fw-semibold small text-muted">ISBN (International Standard Book Number) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" class="form-control font-monospace" id="isbn" name="isbn" placeholder="e.g. 978-0132350884" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>" required>
                        <button type="button" class="btn btn-outline-secondary" id="generateIsbnBtn" title="Generate random standard ISBN">
                            <i class="fas fa-magic me-1"></i> Auto
                        </button>
                    </div>
                </div>

                <!-- Book Title -->
                <div class="col-md-6">
                    <label for="title" class="form-label fw-semibold small text-muted">Book Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="e.g. Clean Code" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                </div>

                <!-- Author -->
                <div class="col-md-6">
                    <label for="author" class="form-label fw-semibold small text-muted">Author / Contributors <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="author" name="author" placeholder="e.g. Robert C. Martin" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>" required>
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <label for="category_id" class="form-label fw-semibold small text-muted">Disciplinary Category <span class="text-danger">*</span></label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">-- Choose Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?> (<?= htmlspecialchars($cat['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Publisher -->
                <div class="col-md-4">
                    <label for="publisher" class="form-label fw-semibold small text-muted">Publisher</label>
                    <input type="text" class="form-control" id="publisher" name="publisher" placeholder="e.g. Prentice Hall" value="<?= htmlspecialchars($_POST['publisher'] ?? '') ?>">
                </div>

                <!-- Publication Year -->
                <div class="col-md-4">
                    <label for="publication_year" class="form-label fw-semibold small text-muted">Publication Year</label>
                    <input type="number" class="form-control" id="publication_year" name="publication_year" placeholder="e.g. 2022" min="1900" max="2099" value="<?= htmlspecialchars($_POST['publication_year'] ?? date('Y')) ?>">
                </div>

                <!-- Edition -->
                <div class="col-md-4">
                    <label for="edition" class="form-label fw-semibold small text-muted">Edition</label>
                    <input type="text" class="form-control" id="edition" name="edition" placeholder="e.g. 4th Edition" value="<?= htmlspecialchars($_POST['edition'] ?? '1st Edition') ?>">
                </div>

                <!-- Total Copies -->
                <div class="col-md-4">
                    <label for="total_copies" class="form-label fw-semibold small text-muted">Total Copies <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="total_copies" name="total_copies" min="1" max="100" value="<?= htmlspecialchars($_POST['total_copies'] ?? '5') ?>" required>
                    <small class="text-muted">Initial available count matches this amount.</small>
                </div>

                <!-- Shelf Location -->
                <div class="col-md-4">
                    <label for="shelf_no" class="form-label fw-semibold small text-muted">Library Shelf ID</label>
                    <input type="text" class="form-control" id="shelf_no" name="shelf_no" placeholder="e.g. Shelf-SE-1" value="<?= htmlspecialchars($_POST['shelf_no'] ?? 'Shelf-SE-1') ?>">
                </div>

                <!-- Rack No -->
                <div class="col-md-4">
                    <label for="rack_no" class="form-label fw-semibold small text-muted">Rack Assignment</label>
                    <input type="text" class="form-control" id="rack_no" name="rack_no" placeholder="e.g. Rack-01" value="<?= htmlspecialchars($_POST['rack_no'] ?? 'Rack-01') ?>">
                </div>

                <!-- Description / Abstract -->
                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small text-muted">Brief Synopsis / Course Scope</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Summary of chapters, concepts, or course relevance..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <!-- Submit buttons -->
                <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="books.php" class="btn btn-light-custom">Cancel</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-save me-1"></i> Save Book to Inventory
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
