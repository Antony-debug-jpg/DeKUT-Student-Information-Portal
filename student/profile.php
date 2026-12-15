<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
require_once __DIR__ . '/../config/database.php';
$stmt = $pdo->prepare('SELECT id, full_name, student_number, email, programme FROM students WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $programme = trim($_POST['programme'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $programme === '') {
        $error = 'Please provide a valid name, email and programme.';
    } else {
        try {
            $update = $pdo->prepare('UPDATE students SET full_name = ?, email = ?, programme = ? WHERE id = ?');
            $update->execute([$name, $email, $programme, $_SESSION['user_id']]);
            $_SESSION['full_name'] = $name;
            $_SESSION['email'] = $email;
            flash('success', 'Your profile has been updated.');
            redirect('/dekut-student-portal/student/profile.php');
        } catch (PDOException $e) { $error = 'That email may already be in use.'; }
    }
}
$success = flash('success');
$pageTitle = 'My Profile | DeKUT Portal';
$pageDescription = 'Private student profile.';
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-shell"><div class="container narrow"><div class="dashboard-welcome"><div><span class="eyebrow">STUDENT WORKSPACE</span><h1>My profile</h1><p>View and update your personal portal information.</p></div><a class="btn btn-outline-dark" href="dashboard.php">← Dashboard</a></div>
<div class="panel" id="edit"><h2>Personal information</h2><?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Full name<input name="full_name" required value="<?= e($student['full_name']) ?>"></label>
<label>Student number<input value="<?= e($student['student_number']) ?>" disabled></label>
<label>Email address<input type="email" name="email" required value="<?= e($student['email']) ?>"></label>
<label>Programme<input name="programme" required value="<?= e($student['programme']) ?>"></label>
<button class="btn btn-primary" type="submit">Save changes</button></form></div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
