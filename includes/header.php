
<?php
$pageTitle = $pageTitle ?? 'DeKUT Student Portal';
$pageDescription = $pageDescription ?? 'Student information and academic services portal.';
$base = '/dekut-student-portal';

$privatePage = preg_match('#/(student|admin)/#', $_SERVER['PHP_SELF'])
    || in_array(basename($_SERVER['PHP_SELF']), ['login.php', 'register.php'], true);

$isAdmin = logged_in() && (($_SESSION['role'] ?? '') === 'admin');
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#082b55">

    <?php if ($privatePage): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>

    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
    <script defer src="<?= $base ?>/assets/js/main.js"></script>
</head>

<body>

<header class="site-header">

    <div class="topbar">
        <div class="container topbar-inner">
            <span>Dedan Kimathi University of Technology</span>
            <span>Student Information Portal</span>
        </div>
    </div>

    <div class="container nav-wrap">

        <a class="brand" href="<?= $base ?>/index.php" aria-label="DeKUT portal home">

            <span class="brand-mark">D</span>

            <span class="brand-text">
                <strong>DeKUT</strong>
                <small>Student Information Portal</small>
            </span>

        </a>

        <button
            class="menu-toggle"
            type="button"
            aria-label="Toggle navigation"
            aria-expanded="false"
        >
            ☰
        </button>

        <nav class="main-nav" aria-label="Main navigation">

            <a href="<?= $base ?>/index.php">Home</a>

            <a href="<?= $base ?>/about.php">About</a>

            <a href="<?= $base ?>/programmes.php">Programmes</a>

            <a href="<?= $base ?>/contact.php">Contact</a>

            <?php if (logged_in()): ?>

                <?php if ($isAdmin): ?>

                    <a class="nav-cta" href="<?= $base ?>/admin/dashboard.php">
                        Admin Dashboard
                    </a>

                <?php else: ?>

                    <a class="nav-cta" href="<?= $base ?>/student/dashboard.php">
                        My Dashboard
                    </a>

                <?php endif; ?>

            <?php else: ?>

                <a class="nav-cta" href="<?= $base ?>/login.php">
                    Student Login
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<main>
