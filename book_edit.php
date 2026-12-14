<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Edit Book Details
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Edit Book Record';
$pdo = getDbConnection();
$errors = [];

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: books.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    setFlash('danger', 'The requested book was not found in the inventory.');
    header("Location: books.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = cleanInput($_POST['isbn'] ?? '');
    $title = cleanInput($_POST['title'] ?? '');
    $author = cleanInput($_POST['author'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $publisher = cleanInput($_POST['publisher'] ?? '');
    $pubYear = !empty($_POST['publication_year']) ? (int)$_POST['publication_year'] : null;
    $edition = cleanInput($_POST['edition'] ?? '1st Edition');
    $newTotalCopies = (int)($_POST['total_copies'] ?? 1);
    $shelfNo = cleanInput($_POST['shelf_no'] ?? '');
    $rackNo = cleanInput($_POST['rack_no'] ?? '');
    $description = cleanInput($_POST['description'] ?? '');

    // Validation
    if (empty($isbn)) $errors[] = 'ISBN number is required.';
    if (empty($title)) $errors[] = 'Book title is required.';
    if (empty($author)) $errors[] = 'Author name is required.';
    if ($categoryId <= 0) $errors[] = 'Please select a valid book category.';
    if ($newTotalCopies < 1) $errors[] = 'Total copies must be at least 1.';

    // Check duplicate ISBN on other books
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT id FROM books WHERE isbn = ? AND id != ? LIMIT 1");
        $checkStmt->execute([$isbn, $id]);
        if ($checkStmt->fetch()) {
            $errors[] = "Another book is already registered with ISBN '{$isbn}'.";
        }
    }

    // Calculate copy adjustment
    $copyDifference = $newTotalCopies - (int)$book['total_copies'];
    $newAvailableCopies = (int)$book['available_copies'] + $copyDifference;
    if ($newAvailableCopies < 0) {
        $errors[] = "Cannot reduce total copies below currently issued copies ({$book['total_copies']} total - {$book['available_copies']} available = " . ($book['total_copies'] - $book['available_copies']) . " actively issued).";
    }

    if (empty($errors)) {
        try {
            $updateStmt = $pdo->prepare("
                UPDATE books SET 
                    isbn = ?, title = ?, author = ?, category_id = ?, publisher = ?, 
                    publication_year = ?, edition = ?, total_copies = ?, available_copies = ?, 
                    shelf_no = ?, rack_no = ?, description = ?
                WHERE id = ?
            ");
            $updateStmt->execute([
                $isbn, $title, $author, $categoryId, $publisher,
                $pubYear, $edition, $newTotalCopies, $newAvailableCopies,
                $shelfNo, $rackNo, $description, $id
            ]);

            recordActivity('BOOK_EDIT', "Updated book details for '{$title}' (ID #{$id})");
            setFlash('success', "Book '{$title}' updated successfully.");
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
            <i class="fas fa-edit text-primary me-2"></i>Modify Book Record
        </h4>
        <div class="text-muted small">Update metadata, physical shelf position, or stock allocations</div>
    </div>
    <a href="books.php" class="btn btn-light-custom">
        <i class="fas fa-arrow-left me-1"></i> Back to Inventory
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Error:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="surface-card">
    <div class="surface-card-header">
        <h5><i class="fas fa-book text-primary"></i> Edit: <?= htmlspecialchars($book['title']) ?></h5>
    </div>
    <div class="surface-card-body">
        <form method="POST" action="book_edit.php?id=<?= $id ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="isbn" class="form-label fw-semibold small text-muted">ISBN <span class="text-danger">*</span></label>
                    <input type="text" class="form-control font-monospace" id="isbn" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? $book['isbn']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="title" class="form-label fw-semibold small text-muted">Book Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? $book['title']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="author" class="form-label fw-semibold small text-muted">Author / Contributors <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="author" name="author" value="<?= htmlspecialchars($_POST['author'] ?? $book['author']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="category_id" class="form-label fw-semibold small text-muted">Category <span class="text-danger">*</span></label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ((isset($_POST['category_id']) ? $_POST['category_id'] : $book['category_id']) == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="publisher" class="form-label fw-semibold small text-muted">Publisher</label>
                    <input type="text" class="form-control" id="publisher" name="publisher" value="<?= htmlspecialchars($_POST['publisher'] ?? $book['publisher']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="publication_year" class="form-label fw-semibold small text-muted">Publication Year</label>
                    <input type="number" class="form-control" id="publication_year" name="publication_year" value="<?= htmlspecialchars($_POST['publication_year'] ?? $book['publication_year']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="edition" class="form-label fw-semibold small text-muted">Edition</label>
                    <input type="text" class="form-control" id="edition" name="edition" value="<?= htmlspecialchars($_POST['edition'] ?? $book['edition']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="total_copies" class="form-label fw-semibold small text-muted">Total Copies <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="total_copies" name="total_copies" min="1" max="200" value="<?= htmlspecialchars($_POST['total_copies'] ?? $book['total_copies']) ?>" required>
                    <small class="text-muted">Currently available: <strong><?= $book['available_copies'] ?></strong></small>
                </div>

                <div class="col-md-4">
                    <label for="shelf_no" class="form-label fw-semibold small text-muted">Shelf ID</label>
                    <input type="text" class="form-control" id="shelf_no" name="shelf_no" value="<?= htmlspecialchars($_POST['shelf_no'] ?? $book['shelf_no']) ?>">
                </div>

                <div class="col-md-4">
                    <label for="rack_no" class="form-label fw-semibold small text-muted">Rack Assignment</label>
                    <input type="text" class="form-control" id="rack_no" name="rack_no" value="<?= htmlspecialchars($_POST['rack_no'] ?? $book['rack_no']) ?>">
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small text-muted">Description / Abstract</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($_POST['description'] ?? $book['description']) ?></textarea>
                </div>

                <div class="col-12 mt-4 pt-3 border-top d-flex gap-2 justify-content-end">
                    <a href="books.php" class="btn btn-light-custom">Cancel</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-save me-1"></i> Update Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
