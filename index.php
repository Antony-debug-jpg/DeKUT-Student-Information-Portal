
<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'DeKUT Student Information Portal | Home';
$pageDescription = 'Access student registration, academic programme information and student services through the DeKUT portal.';

require __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION: RESTORED ORIGINAL CAMPUS BACKGROUND -->
<section class="hero">
    <div class="hero-shade"></div>

    <div class="container hero-content">
        <span class="eyebrow">
            DEDAN KIMATHI UNIVERSITY OF TECHNOLOGY
        </span>

        <h1>
            Your academic journey.<br>
            <em>Our priority.</em>
        </h1>

        <p>
            One secure place to access student services, manage your
            information and stay connected with your academic department.
        </p>

        <div class="hero-actions">
            <a class="btn btn-green" href="register.php">
                Create student account <span>→</span>
            </a>

            <a class="btn btn-outline" href="login.php">
                Student login
            </a>
        </div>

        <div class="hero-proof">
            <span>✓ Secure access</span>
            <span>✓ Student services</span>
            <span>✓ Responsive portal</span>
        </div>
    </div>
</section>

<!-- FEATURE STRIP -->
<section class="feature-strip">
    <div class="container feature-grid">

        <div class="feature">
            <span class="feature-icon">⌂</span>
            <div>
                <strong>Student services</strong>
                <small>Access essential portal services</small>
            </div>
        </div>

        <div class="feature">
            <span class="feature-icon">▤</span>
            <div>
                <strong>Academic information</strong>
                <small>Explore programme information</small>
            </div>
        </div>

        <div class="feature">
            <span class="feature-icon">◈</span>
            <div>
                <strong>Secure platform</strong>
                <small>Your account is protected</small>
            </div>
        </div>

        <div class="feature">
            <span class="feature-icon">◎</span>
            <div>
                <strong>Easy to use</strong>
                <small>Works across your devices</small>
            </div>
        </div>

    </div>
</section>

<!-- ABOUT THE PORTAL -->
<section class="section home-about">
    <div class="container">

        <div class="section-heading">
            <span class="eyebrow">WELCOME TO DEKUT</span>

            <h2>
                A smarter way to manage your
                academic information.
            </h2>

            <p>
                The DeKUT Student Information Portal provides a central
                platform where students can access their accounts,
                manage personal information and explore university services.
            </p>
        </div>

        <div class="home-service-grid">

            <article class="info-card">
                <div class="card-symbol">01</div>

                <h3>Student Registration</h3>

                <p>
                    Create your student portal account using your
                    registration details.
                </p>

                <a href="register.php" class="text-link">
                    Register now →
                </a>
            </article>

            <article class="info-card">
                <div class="card-symbol">02</div>

                <h3>Student Dashboard</h3>

                <p>
                    Access your student profile and available
                    portal services in one place.
                </p>

                <a href="login.php" class="text-link">
                    Sign in →
                </a>
            </article>

            <article class="info-card">
                <div class="card-symbol">03</div>

                <h3>Student Records</h3>

                <p>
                    Access and manage student information
                    according to your account permissions.
                </p>

                <a href="login.php" class="text-link">
                    Access portal →
                </a>
            </article>

        </div>
    </div>
</section>

<!-- PORTAL ACCESS SECTION -->
<section class="home-access-section">
    <div class="container home-access-inner">

        <div>
            <span class="eyebrow">STUDENT ACCESS</span>

            <h2>
                Your student information,
                organised in one place.
            </h2>

            <p>
                Sign in to access your dashboard, view your profile
                and manage your student information.
            </p>
        </div>

        <div class="home-access-actions">
            <a href="login.php" class="btn btn-green">
                Access Student Portal →
            </a>

            <a href="register.php" class="text-link">
                New student? Create an account
            </a>
        </div>

    </div>
</section>

<!-- FINAL CALL TO ACTION -->
<section class="callout home-final-section">
    <div class="container callout-inner">

        <div>
            <span class="eyebrow">GET STARTED</span>

            <h2>
                Make your student information
                easy to manage.
            </h2>
        </div>

        <a class="btn btn-green" href="register.php">
            Register today →
        </a>

    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
