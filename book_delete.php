<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Safe Book Deletion Controller
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pdo = getDbConnection();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // 1. Check if there are active loans
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM book_issues WHERE book_id = ? AND status IN ('Issued', 'Overdue')");
    $checkStmt->execute([$id]);
    $activeCount = $checkStmt->fetchColumn();

    if ($activeCount > 0) {
        setFlash('danger', "Cannot delete this book. There are currently {$activeCount} active/overdue copy loans associated with it. Please return them first.");
    } else {
        // Fetch book title for audit log
        $titleStmt = $pdo->prepare("SELECT title, isbn FROM books WHERE id = ?");
        $titleStmt->execute([$id]);
        $book = $titleStmt->fetch();

        if ($book) {
            $delStmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
            $delStmt->execute([$id]);
            recordActivity('BOOK_DELETE', "Deleted book: '{$book['title']}' (ISBN: {$book['isbn']})");
            setFlash('success', "Book '{$book['title']}' has been removed from the library catalog.");
        }
    }
}

header("Location: books.php");
exit();
