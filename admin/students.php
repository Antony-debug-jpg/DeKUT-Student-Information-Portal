
<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

$q = trim($_GET['q'] ?? '');

$sql = "
    SELECT id, full_name, student_number, email, programme, created_at
    FROM students
    WHERE role = 'student'
";

$params = [];

if ($q !== '') {
    $sql .= " AND (
        full_name LIKE ?
        OR student_number LIKE ?
        OR email LIKE ?
        OR programme LIKE ?
    )";

    $term = "%{$q}%";
    $params = [$term, $term, $term, $term];
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle = 'Manage Students | DeKUT Portal';
$pageDescription = 'Administrator student records management.';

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
                    Administration / Student Management
                </span>
                <h1>Student Records</h1>
            </div>

            <div class="admin-top-right">
                <span class="admin-status">
                    <span></span> System Active
                </span>

                <a class="admin-profile" href="dashboard.php">
                    Dashboard
                </a>
            </div>
        </div>

        <section class="admin-welcome">
            <div>
                <span class="welcome-label">STUDENT INFORMATION MANAGEMENT</span>

                <h2>Manage Student Records</h2>

                <p>
                    Search, review and manage registered students
                    in the DeKUT Student Information Portal.
                </p>
            </div>

            <div class="welcome-decoration">D</div>
        </section>

        <section class="admin-content-card student-records-card">
            <?php if ($success = flash('success')): ?>
    <div class="portal-notification success">
        ✓ <?= e($success) ?>
    </div>
<?php endif; ?>

<?php if ($error = flash('error')): ?>
    <div class="portal-notification error">
        ! <?= e($error) ?>
    </div>
<?php endif; ?>

            <div class="admin-card-heading">
                <div>
                    <span class="welcome-label">STUDENT DATABASE</span>
                    <h2>Registered Students</h2>
                    <p>
                        <?= count($students) ?> student record(s) displayed.
                    </p>
                </div>
            </div>

            <form method="get" class="student-search-form">

                <div class="student-search-input">
                    <span>⌕</span>

                    <input
                        type="search"
                        name="q"
                        placeholder="Search name, student number, email or programme..."
                        value="<?= e($q) ?>"
                    >
                </div>

                <button type="submit" class="admin-search-btn">
                    Search Students
                </button>

                <?php if ($q !== ''): ?>
                    <a href="students.php" class="admin-clear-btn">
                        Clear
                    </a>
                <?php endif; ?>

            </form>

            <div class="admin-table-wrap">

                <table class="admin-table student-table">

                    <thead>
                        <tr>
                            <th>STUDENT NAME</th>
                            <th>STUDENT NUMBER</th>
                            <th>EMAIL ADDRESS</th>
                            <th>PROGRAMME</th>
                            <th>REGISTRATION DATE</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($students as $row): ?>

                            <tr>

                                <td>
                                    <strong><?= e($row['full_name']) ?></strong>
                                </td>

                                <td>
                                    <?= e($row['student_number']) ?>
                                </td>

                                <td>
                                    <?= e($row['email']) ?>
                                </td>

                                <td>
                                    <?= e($row['programme']) ?>
                                </td>

                                <td>
                                    <?= e($row['created_at']) ?>
                                </td>

                                <td>
                                    <div class="student-actions">

                                        <a
                                            class="student-edit-btn"
                                            href="edit_student.php?id=<?= (int)$row['id'] ?>"
                                        >
                                            Edit
                                        </a>

                                        <?php if ((int)$row['id'] !== (int)$_SESSION['user_id']): ?>

                                            <form
                                                method="post"
                                                action="delete_student.php"
                                                onsubmit="return confirm('Are you sure you want to delete this student record?')"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e(csrf_token()) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int)$row['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="student-delete-btn"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$students): ?>

                            <tr>
                                <td colspan="6" class="student-empty">
                                    No student records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer class="admin-footer">
            DeKUT Student Information Portal
            <span>Student Records Management</span>
        </footer>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
