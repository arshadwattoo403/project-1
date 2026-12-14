<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Book Inventory Management
// Project #101: Software Development / Database Management
// Instructor: Dr. Zaigham Mushtaq | Student: Muhammad Arshad (24-ST-072)
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pageTitle = 'Books Inventory';
$pdo = getDbConnection();

// Search and filter parameters
$search = cleanInput($_GET['q'] ?? '');
$catId = cleanInput($_GET['category'] ?? '');
$availability = cleanInput($_GET['availability'] ?? '');

$sql = "SELECT b.*, c.name AS category_name 
        FROM books b 
        JOIN categories c ON b.category_id = c.id 
        WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
    $term = "%{$search}%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if (!empty($catId)) {
    $sql .= " AND b.category_id = ?";
    $params[] = $catId;
}

if (!empty($availability)) {
    if ($availability === 'available') {
        $sql .= " AND b.available_copies > 0";
    } elseif ($availability === 'out_of_stock') {
        $sql .= " AND b.available_copies = 0";
    }
}

$sql .= " ORDER BY b.title ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

include_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-book text-primary me-2"></i>Books Inventory Repository
        </h4>
        <div class="text-muted small">Manage book titles, catalog entries, copies on hand, and rack assignments</div>
    </div>
    <div class="d-flex gap-2">
        <a href="book_add.php" class="btn btn-primary-custom">
            <i class="fas fa-plus-circle me-1"></i> Add New Book
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="surface-card mb-4">
    <div class="surface-card-body p-3">
        <form method="GET" action="books.php" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Search by Title, Author, or ISBN..." value="<?= htmlspecialchars($search) ?>" data-table-filter="booksTable">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $catId == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="availability" class="form-select" onchange="this.form.submit()">
                    <option value="">All Stock</option>
                    <option value="available" <?= $availability === 'available' ? 'selected' : '' ?>>In Stock Only</option>
                    <option value="out_of_stock" <?= $availability === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary-custom w-100"><i class="fas fa-filter"></i> Filter</button>
                <?php if (!empty($search) || !empty($catId) || !empty($availability)): ?>
                    <a href="books.php" class="btn btn-light-custom" title="Clear Filters"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Books Table Card -->
<div class="surface-card">
    <div class="surface-card-header">
        <h5>
            <span>Book Catalog</span>
            <span class="badge bg-secondary-subtle text-secondary ms-2 fs-6"><?= count($books) ?> total items</span>
        </h5>
    </div>
    <div class="surface-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="booksTable">
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Book Title & Author</th>
                        <th>Category</th>
                        <th>Shelf & Rack</th>
                        <th>Stock / Copies</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr class="no-filter">
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-book-open fs-2 mb-2 d-block"></i>
                                No books found matching your criteria.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $b): ?>
                            <tr>
                                <td>
                                    <code><?= htmlspecialchars($b['isbn']) ?></code>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($b['title']) ?></div>
                                    <div class="text-muted small"><i class="fas fa-user-edit me-1"></i> <?= htmlspecialchars($b['author']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($b['category_name']) ?></span>
                                </td>
                                <td>
                                    <span class="small text-secondary"><i class="fas fa-map-pin text-danger me-1"></i> <?= htmlspecialchars($b['shelf_no'] ?? 'A-1') ?> &bull; <?= htmlspecialchars($b['rack_no'] ?? 'R-01') ?></span>
                                </td>
                                <td>
                                    <div class="small fw-semibold">
                                        <span class="<?= $b['available_copies'] > 0 ? 'text-success' : 'text-danger' ?>">
                                            <?= $b['available_copies'] ?> Available
                                        </span>
                                        <span class="text-muted fw-normal"> / <?= $b['total_copies'] ?> Total</span>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($b['available_copies'] > 2): ?>
                                        <span class="badge-status badge-available"><i class="fas fa-check-circle"></i> Available</span>
                                    <?php elseif ($b['available_copies'] > 0): ?>
                                        <span class="badge-status badge-low-stock"><i class="fas fa-exclamation-circle"></i> Low Stock</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-out-of-stock"><i class="fas fa-times-circle"></i> Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="book_view.php?id=<?= $b['id'] ?>" class="btn btn-outline-secondary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="book_edit.php?id=<?= $b['id'] ?>" class="btn btn-outline-primary" title="Edit Book">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($b['available_copies'] > 0): ?>
                                            <a href="issue_book.php?book_id=<?= $b['id'] ?>" class="btn btn-outline-success" title="Issue this book">
                                                <i class="fas fa-plus"></i> Issue
                                            </a>
                                        <?php endif; ?>
                                        <a href="book_delete.php?id=<?= $b['id'] ?>" class="btn btn-outline-danger confirm-delete" data-item="book" title="Delete Book">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
