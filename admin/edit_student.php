
<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('/dekut-student-portal/admin/students.php');
}

$stmt = $pdo->prepare("
    SELECT id, full_name, student_number, email, programme
    FROM students
    WHERE id = ?
    AND role = 'student'
");

$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    redirect('/dekut-student-portal/admin/students.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $programme = trim($_POST['programme'] ?? '');

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $programme === ''
    ) {
        $error = 'Complete all fields with valid information.';
    } else {

        try {

            $up = $pdo->prepare("
                UPDATE students
                SET full_name = ?, email = ?, programme = ?
                WHERE id = ?
                AND role = 'student'
            ");

            $up->execute([
                $name,
                $email,
                $programme,
                $id
            ]);

            flash('success', 'Student record updated successfully.');

            redirect('/dekut-student-portal/admin/students.php');

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $error = 'Email address is already in use.';
            } else {
                $error = 'Unable to update the student record. Please try again.';
            }
        }
    }

    $student['full_name'] = $name;
    $student['email'] = $email;
    $student['programme'] = $programme;
}

$pageTitle = 'Edit Student | DeKUT Portal';
$pageDescription = 'Administrator student record management.';

require __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">

    <aside class="admin-sidebar">

        <div class="admin-logo">
            <div class="admin-logo-mark">D</div>
            <div>
                <strong>DeKUT</strong>
                <small>ADMINISTRATION</small>
            </div>
        </div>

        <div class="sidebar-label">MAIN MENU</div>

        <nav class="admin-menu">

            <a href="dashboard.php">
                <span>▦</span> Dashboard
            </a>

            <a class="active" href="students.php">
                <span>♙</span> Student Records
            </a>

            <a href="../programmes.php">
                <span>▤</span> Academic Programmes
            </a>

        </nav>

        <div class="sidebar-label">GENERAL</div>

        <nav class="admin-menu">

            <a href="../index.php">
                <span>⌂</span> Public Website
            </a>

            <a href="../logout.php">
                <span>↪</span> Sign Out
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="admin-avatar">A</div>
            <div>
                <strong>Administrator</strong>
                <small>Portal Management</small>
            </div>
        </div>

    </aside>

    <main class="admin-main">

        <div class="admin-topbar">

            <div>
                <span class="admin-breadcrumb">
                    Administration / Student Records / Edit
                </span>

                <h1>Edit Student</h1>
            </div>

            <div class="admin-top-right">

                <span class="admin-status">
                    <span></span> System Active
                </span>

                <a class="admin-profile" href="students.php">
                    Student Records
                </a>

            </div>

        </div>

        <section class="admin-welcome">

            <div>
                <span class="welcome-label">
                    STUDENT INFORMATION MANAGEMENT
                </span>

                <h2>Update Student Information</h2>

                <p>
                    Review and update the student's personal and
                    academic information below.
                </p>

            </div>

            <div class="welcome-decoration">D</div>

        </section>

        <section class="admin-content-card edit-student-card">

            <div class="admin-card-heading">

                <div>
                    <span class="welcome-label">STUDENT PROFILE</span>

                    <h2>Student Details</h2>

                    <p>
                        Make the necessary changes and save the updated record.
                    </p>
                </div>

                <a href="students.php" class="admin-view-all">
                    ← Back to Records
                </a>

            </div>

            <?php if ($error): ?>

                <div class="alert error">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="post" class="edit-student-form">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrf_token()) ?>"
                >

                <div class="edit-form-grid">

                    <label>
                        Full Name

                        <input
                            type="text"
                            name="full_name"
                            required
                            value="<?= e($student['full_name']) ?>"
                        >
                    </label>

                    <label>
                        Student Number

                        <input
                            type="text"
                            disabled
                            value="<?= e($student['student_number']) ?>"
                        >

                        <small>Student number cannot be changed here.</small>
                    </label>

                    <label>
                        Email Address

                        <input
                            type="email"
                            name="email"
                            required
                            value="<?= e($student['email']) ?>"
                        >
                    </label>

                    <label>
                        Academic Programme

                        <input
                            type="text"
                            name="programme"
                            required
                            value="<?= e($student['programme']) ?>"
                        >
                    </label>

                </div>

                <div class="edit-form-actions">

                    <a href="students.php" class="edit-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="edit-save-btn">
                        Save Changes →
                    </button>

                </div>

            </form>

        </section>

        <footer class="admin-footer">
            DeKUT Student Information Portal
            <span>Student Records Management</span>
        </footer>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
