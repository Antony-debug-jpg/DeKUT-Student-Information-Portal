
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

if (logged_in()) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        redirect('/dekut-student-portal/admin/dashboard.php');
    } else {
        redirect('/dekut-student-portal/student/dashboard.php');
    }
}

$error = '';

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
        password_verify($password, $user['password']) &&
        $user['role'] === 'admin'
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        redirect('/dekut-student-portal/admin/dashboard.php');

    } else {
        $error = 'Invalid administrator email or password.';
    }
}

$pageTitle = 'Administrator Login | DeKUT Portal';
$pageDescription = 'Secure administrator access to the DeKUT Student Information Portal.';

require __DIR__ . '/includes/header.php';
?>

<section class="auth-section">

    <div class="auth-aside">

        <span class="eyebrow">ADMINISTRATION PORTAL</span>

        <h1>Welcome back.</h1>

        <p>
            Sign in to access the DeKUT Student Information
            Portal administration dashboard.
        </p>

        <div class="auth-benefits">

            <div class="auth-check">
                <span>✓</span>
                Secure administrator access
            </div>

            <div class="auth-check">
                <span>✓</span>
                Student records management
            </div>

            <div class="auth-check">
                <span>✓</span>
                Portal administration
            </div>

        </div>

    </div>

    <div class="auth-panel">

        <div class="login-heading">

            <span class="eyebrow">ADMINISTRATOR ACCESS</span>

            <h2>Admin Sign In</h2>

            <p class="muted">
                Enter your administrator credentials below.
            </p>

        </div>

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

                <label for="email">Administrator Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter administrator email"
                    required
                    autocomplete="username"
                    value="<?= e($_POST['email'] ?? '') ?>"
                >

            </div>

            <div class="login-field">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

            </div>

            <button class="btn btn-primary full login-submit" type="submit">
                Admin Sign In →
            </button>

        </form>

        <div class="form-foot">
            <span>Are you a student?</span>
            <a href="login.php">Student Login</a>
        </div>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
