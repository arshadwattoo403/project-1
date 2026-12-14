<?php
// =====================================================================
// Punjab Tianjin University of Technology (PTUT)
// Library Management System - Student Deletion Safeguard Controller
// =====================================================================

require_once __DIR__ . '/includes/auth_check.php';

$pdo = getDbConnection();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // 1. Check if student has active loans
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM book_issues WHERE student_id = ? AND status IN ('Issued', 'Overdue')");
    $checkStmt->execute([$id]);
    $activeCount = $checkStmt->fetchColumn();

    if ($activeCount > 0) {
        setFlash('danger', "Cannot delete this student. They currently hold {$activeCount} issued/overdue book(s). All borrowed books must be returned before deleting the student membership.");
    } else {
        $stuStmt = $pdo->prepare("SELECT full_name, roll_no FROM students WHERE id = ?");
        $stuStmt->execute([$id]);
        $student = $stuStmt->fetch();

        if ($student) {
            $delStmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $delStmt->execute([$id]);
            recordActivity('STUDENT_DELETE', "Deleted student member: {$student['full_name']} ({$student['roll_no']})");
            setFlash('success', "Student member {$student['full_name']} ({$student['roll_no']}) removed successfully.");
        }
    }
}

header("Location: students.php");
exit();
