
<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM students WHERE role = 'student'");
$totalStudents = (int) $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(DISTINCT programme) FROM students WHERE role = 'student'");
$totalProgrammes = (int) $stmt->fetchColumn();

$stmt = $pdo->query("
    SELECT full_name, student_number, email, programme, created_at
    FROM students
    WHERE role = 'student'
    ORDER BY created_at DESC
    LIMIT 5
");
$recentStudents = $stmt->fetchAll();

$pageTitle = 'Admin Dashboard | DeKUT Portal';
$pageDescription = 'Administrator management dashboard.';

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
            <a class="active" href="dashboard.php">
                <span>▦</span> Dashboard
            </a>

            <a href="students.php">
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
                <span class="admin-breadcrumb">Administration / Dashboard</span>
                <h1>Overview</h1>
            </div>

            <div class="admin-top-right">
                <span class="admin-status">
                    <span></span> System Active
                </span>
                <a class="admin-profile" href="../index.php">DeKUT Portal</a>
            </div>
        </div>

        <section class="admin-welcome">
            <div>
                <span class="welcome-label">UNIVERSITY MANAGEMENT SYSTEM</span>
                <h2>Welcome to the Admin Dashboard</h2>
                <p>Monitor student registrations and manage portal information from one central place.</p>

                <a href="students.php" class="admin-welcome-btn">
                    Manage Students →
                </a>
            </div>

            <div class="welcome-decoration">D</div>
        </section>

        <section class="admin-stats">

            <div class="admin-stat-card">
                <div class="stat-top">
                    <span>REGISTERED STUDENTS</span>
                    <span class="stat-icon">♙</span>
                </div>
                <h2><?= number_format($totalStudents) ?></h2>
                <p>Total student accounts</p>
            </div>

            <div class="admin-stat-card">
                <div class="stat-top">
                    <span>ACADEMIC PROGRAMMES</span>
                    <span class="stat-icon green">▤</span>
                </div>
                <h2><?= number_format($totalProgrammes) ?></h2>
                <p>Programmes represented</p>
            </div>

            <div class="admin-stat-card">
                <div class="stat-top">
                    <span>PORTAL STATUS</span>
                    <span class="stat-icon blue">✓</span>
                </div>
                <h2>Active</h2>
                <p>Management system status</p>
            </div>

        </section>

        <section class="admin-content-card">

            <div class="admin-card-heading">
                <div>
                    <span class="welcome-label">STUDENT MANAGEMENT</span>
                    <h2>Recent Registrations</h2>
                    <p>The five most recently registered students.</p>
                </div>

                <a href="students.php" class="admin-view-all">
                    View All Students →
                </a>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>STUDENT</th>
                            <th>STUDENT NUMBER</th>
                            <th>EMAIL ADDRESS</th>
                            <th>PROGRAMME</th>
                            <th>REGISTRATION DATE</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($recentStudents as $student): ?>
                            <tr>
                                <td>
                                    <strong><?= e($student['full_name']) ?></strong>
                                </td>
                                <td><?= e($student['student_number']) ?></td>
                                <td><?= e($student['email']) ?></td>
                                <td><?= e($student['programme']) ?></td>
                                <td><?= e($student['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$recentStudents): ?>
                            <tr>
                                <td colspan="5">No student registrations found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <section class="admin-quick-actions">
            <div>
                <h2>Quick Actions</h2>
                <p>Access frequently used administration tools.</p>
            </div>

            <div class="quick-action-grid">
                <a href="students.php">
                    <span>♙</span>
                    <strong>Manage Students</strong>
                    <small>Search, edit and manage records</small>
                </a>

                <a href="../index.php">
                    <span>⌂</span>
                    <strong>Public Website</strong>
                    <small>View the university portal</small>
                </a>
            </div>
        </section>

        <footer class="admin-footer">
            DeKUT Student Information Portal
            <span>Administrator Management Centre</span>
        </footer>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
