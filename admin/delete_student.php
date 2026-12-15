
<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/dekut-student-portal/admin/students.php');
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    flash('error', 'Invalid student record selected.');
    redirect('/dekut-student-portal/admin/students.php');
}

if ($id === (int) $_SESSION['user_id']) {
    flash('error', 'You cannot delete your own account.');
    redirect('/dekut-student-portal/admin/students.php');
}

$stmt = $pdo->prepare("
    DELETE FROM students
    WHERE id = ?
    AND role = 'student'
");

$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    flash('success', 'Student record deleted successfully.');
} else {
    flash('error', 'Student record was not found.');
}

redirect('/dekut-student-portal/admin/students.php');
