<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
if (logged_in()) redirect('/dekut-student-portal/student/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $studentNo = trim($_POST['student_number'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $programme = trim($_POST['programme'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || $studentNo === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $programme === '' || strlen($password) < 8) {
        $error = 'Complete all fields. Use a valid email and a password of at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO students (full_name, student_number, email, programme, password) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $studentNo, $email, $programme, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Your account has been created. You can now sign in.');
            redirect('/dekut-student-portal/login.php');
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'That student number or email is already registered.' : 'Registration could not be completed.';
        }
    }
}
$pageTitle = 'Student Registration | DeKUT Portal';
$pageDescription = 'Create a student account on the DeKUT Student Information Portal.';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section"><div class="auth-aside"><span class="eyebrow">WELCOME TO THE PORTAL</span><h1>Start your academic journey here.</h1><p>Create your account to access your student dashboard and information.</p><div class="auth-check">✓ Secure account registration</div><div class="auth-check">✓ Personal student profile</div></div>
<div class="auth-panel"><span class="eyebrow">STUDENT ACCOUNT</span><h2>Create an account</h2><p class="muted">Enter your details to register.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Full name<input name="full_name" required maxlength="120" value="<?= e($_POST['full_name'] ?? '') ?>"></label>
<label>Student number<input name="student_number" required maxlength="40" value="<?= e($_POST['student_number'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Programme<input name="programme" required maxlength="120" placeholder="e.g. BSc Computer Science" value="<?= e($_POST['programme'] ?? '') ?>"></label>
<label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
<button class="btn btn-primary full" type="submit">Create account →</button>
</form><p class="form-foot">Already registered? <a href="login.php">Sign in</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
