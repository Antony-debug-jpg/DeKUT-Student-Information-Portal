
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

// Only students can use this login page.
if (logged_in()) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        redirect('/dekut-student-portal/admin/dashboard.php');
    }

    redirect('/dekut-student-portal/student/dashboard.php');
}

$error = '';
$success = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, full_name, email, password, role
         FROM students
         WHERE email = ?
         LIMIT 1'
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (
        $user &&
        $user['role'] === 'student' &&
        password_verify($password, $user['password'])
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        redirect('/dekut-student-portal/student/dashboard.php');

    } else {
        $error = 'Invalid student email or password.';
    }
}

$pageTitle = 'Student Login | DeKUT Portal';
$pageDescription = 'Sign in securely to the DeKUT Student Information Portal.';

require __DIR__ . '/includes/header.php';
?>

<section class="auth-section">

    <div class="auth-aside">

        <span class="eyebrow">STUDENT PORTAL</span>

        <h1>Welcome back.</h1>

        <p>
            Sign in to access your student profile,
            academic information and available student services.
        </p>

        <div class="auth-benefits">

            <div class="auth-check">
                <span>✓</span>
                Private student access
            </div>

            <div class="auth-check">
                <span>✓</span>
                Secure student sign-in
            </div>

            <div class="auth-check">
                <span>✓</span>
                Access student services
            </div>

        </div>

    </div>

    <div class="auth-panel">

        <div class="login-heading">

            <span class="eyebrow">STUDENT ACCESS</span>

            <h2>Student Sign In</h2>

            <p class="muted">
                Enter your registered student email and password.
            </p>

        </div>

        <?php if ($success): ?>
            <div class="alert success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form login-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="login-field">

                <label for="email">
                    Student Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your student email"
                    required
                    autocomplete="username"
                    value="<?= e($_POST['email'] ?? '') ?>"
                >

            </div>

            <div class="login-field">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

            </div>

            <button
                class="btn btn-primary full login-submit"
                type="submit"
            >
                Student Sign In →
            </button>

        </form>

        <div class="form-foot">
            <span>New student?</span>
            <a href="register.php">Create an account</a>
        </div>

        <div class="form-foot">
            <span>DeKUT Administrator?</span>
            <a href="admin-login.php">Admin Login</a>
        </div>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
