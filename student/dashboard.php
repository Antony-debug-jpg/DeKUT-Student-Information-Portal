
<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->prepare(
    'SELECT id, full_name, student_number, email, programme, role, created_at
     FROM students
     WHERE id = ?'
);

$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    session_destroy();
    redirect('/dekut-student-portal/login.php');
}

$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

$pageTitle = 'My Dashboard | DeKUT Portal';
$pageDescription = 'Private student dashboard.';

require __DIR__ . '/../includes/header.php';
?>

<section class="dashboard-shell">
    <div class="container">

        <!-- Welcome section -->
        <div class="dashboard-welcome">

            <div class="welcome-text">
                <span class="eyebrow">
                    <?= $isAdmin ? 'ADMIN WORKSPACE' : 'STUDENT WORKSPACE' ?>
                </span>

                <h1>
                    Hello, <?= e($student['full_name']) ?>.
                </h1>

                <p>
                    Welcome to your <?= $isAdmin ? 'administration' : 'student information' ?> dashboard.
                </p>
            </div>

            <span class="status-pill">
                ● Account active
            </span>

        </div>


        <!-- Main dashboard layout -->
        <div class="dashboard-grid">

            <!-- Sidebar -->
            <aside class="dashboard-side">

                <div class="side-user">

                    <div class="avatar">
                        <?= e(strtoupper(substr($student['full_name'], 0, 1))) ?>
                    </div>

                    <strong>
                        <?= e($student['full_name']) ?>
                    </strong>

                    <small>
                        <?= e($student['student_number']) ?>
                    </small>

                </div>

                <nav class="dashboard-navigation">

                    <a class="side-link active" href="dashboard.php">
                        <span>▦</span>
                        Overview
                    </a>

                    <a class="side-link" href="profile.php">
                        <span>◉</span>
                        My Profile
                    </a>

                    <?php if ($isAdmin): ?>

                        <a class="side-link" href="../admin/students.php">
                            <span>▤</span>
                            Manage Students
                        </a>

                    <?php endif; ?>

                    <a class="side-link" href="../logout.php">
                        <span>↪</span>
                        Sign Out
                    </a>

                </nav>

            </aside>


            <!-- Main content -->
            <div class="dashboard-main">

                <!-- Statistics -->
                <div class="stat-grid">

                    <div class="stat-card">
                        <small>STUDENT NUMBER</small>

                        <strong>
                            <?= e($student['student_number']) ?>
                        </strong>

                        <span>Your registered identifier</span>
                    </div>


                    <div class="stat-card">
                        <small>PROGRAMME</small>

                        <strong>
                            <?= e($student['programme']) ?>
                        </strong>

                        <span>Registered programme</span>
                    </div>


                    <div class="stat-card">
                        <small>ACCOUNT ROLE</small>

                        <strong>
                            <?= e(ucfirst($student['role'] ?? 'student')) ?>
                        </strong>

                        <span>Portal access level</span>
                    </div>

                </div>


                <!-- Quick access -->
                <div class="panel">

                    <div class="panel-heading">
                        <div>
                            <span class="eyebrow">QUICK ACCESS</span>

                            <h2>Manage your information</h2>

                            <p>
                                Quickly access your account and available portal services.
                            </p>
                        </div>
                    </div>


                    <div class="quick-grid">

                        <a class="quick-card" href="profile.php">

                            <span class="quick-icon">◉</span>

                            <strong>View Profile</strong>

                            <small>
                                Review your personal details.
                            </small>

                        </a>


                        <a class="quick-card" href="profile.php#edit">

                            <span class="quick-icon">✎</span>

                            <strong>Update Information</strong>

                            <small>
                                Keep your details up to date.
                            </small>

                        </a>


                        <?php if ($isAdmin): ?>

                            <a class="quick-card" href="../admin/students.php">

                                <span class="quick-icon">▤</span>

                                <strong>Student Records</strong>

                                <small>
                                    Search and manage student records.
                                </small>

                            </a>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- Account information -->
                <div class="panel profile-summary">

                    <div class="panel-heading">
                        <div>
                            <span class="eyebrow">ACCOUNT INFORMATION</span>

                            <h2>Your registered details</h2>

                            <p>
                                Personal information associated with your portal account.
                            </p>
                        </div>
                    </div>


                    <div class="detail-grid">

                        <div class="detail-item">
                            <small>Full Name</small>

                            <strong>
                                <?= e($student['full_name']) ?>
                            </strong>
                        </div>


                        <div class="detail-item">
                            <small>Email Address</small>

                            <strong>
                                <?= e($student['email']) ?>
                            </strong>
                        </div>


                        <div class="detail-item">
                            <small>Student Number</small>

                            <strong>
                                <?= e($student['student_number']) ?>
                            </strong>
                        </div>


                        <div class="detail-item">
                            <small>Programme</small>

                            <strong>
                                <?= e($student['programme']) ?>
                            </strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
