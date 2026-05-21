<?php
/**
 * Citizen Voice System - Home / Landing Page
 */
$pageTitle = 'Citizen Voice System - Your Voice Matters';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:1">
        <div class="row align-items-center">
            <div class="col-lg-7 animate-in">
                <span class="badge bg-white text-gov-primary px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-shield-check"></i> Government Digital Platform
                </span>
                <h1 class="display-4 fw-bold mb-3">Your Voice,<br>Our Responsibility</h1>
                <p class="lead mb-4">
                    Submit complaints, report corruption, share development ideas, and
                    track government transparency — all from one secure platform.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <?php if (isLoggedIn()): ?>
                        <a href="submit-complaint.php" class="btn btn-light btn-lg px-4 fw-semibold text-gov-primary">
                            <i class="bi bi-pencil-square"></i> File a Complaint
                        </a>
                        <a href="dashboard.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-light btn-lg px-4 fw-semibold text-gov-primary">
                            <i class="bi bi-person-plus"></i> Get Started
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center animate-in delay-2">
                <div class="p-4">
                    <i class="bi bi-megaphone-fill" style="font-size: 12rem; opacity: .15;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Counter -->
<?php
try {
    $db = getDB();
    $totalComplaints = $db->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
    $resolvedComplaints = $db->query("SELECT COUNT(*) FROM complaints WHERE status='resolved'")->fetchColumn();
    $totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role='citizen'")->fetchColumn();
    $totalIdeas = $db->query("SELECT COUNT(*) FROM ideas")->fetchColumn();
} catch (Exception $e) {
    $totalComplaints = $resolvedComplaints = $totalUsers = $totalIdeas = 0;
}
?>
<section class="py-5" style="margin-top:-40px; position:relative; z-index:2">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon" style="background:var(--gov-accent)"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="stat-number"><?= number_format($totalUsers) ?></div>
                            <small class="text-muted">Registered Citizens</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll delay-1">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon" style="background:var(--gov-yellow)"><i class="bi bi-clipboard-check"></i></div>
                        <div>
                            <div class="stat-number"><?= number_format($totalComplaints) ?></div>
                            <small class="text-muted">Complaints Filed</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll delay-2">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon" style="background:var(--gov-green)"><i class="bi bi-check-circle-fill"></i></div>
                        <div>
                            <div class="stat-number"><?= number_format($resolvedComplaints) ?></div>
                            <small class="text-muted">Issues Resolved</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll delay-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon" style="background:var(--gov-orange)"><i class="bi bi-lightbulb-fill"></i></div>
                        <div>
                            <div class="stat-number"><?= number_format($totalIdeas) ?></div>
                            <small class="text-muted">Ideas Shared</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-gov-primary">How It Works</h2>
            <p class="text-muted">Empowering citizens through digital governance</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-pencil-square"></i></div>
                    <h5 class="fw-bold">Submit Complaint</h5>
                    <p class="text-muted small">File complaints about civic issues with supporting evidence.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll delay-1">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-search"></i></div>
                    <h5 class="fw-bold">Track Progress</h5>
                    <p class="text-muted small">Monitor your complaint status in real time with unique IDs.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll delay-2">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-lightbulb"></i></div>
                    <h5 class="fw-bold">Share Ideas</h5>
                    <p class="text-muted small">Propose development ideas and vote on community suggestions.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 animate-on-scroll delay-3">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-bar-chart-line"></i></div>
                    <h5 class="fw-bold">View Transparency</h5>
                    <p class="text-muted small">Access government budget reports and department spending data.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Department Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-gov-primary">Government Departments</h2>
            <p class="text-muted">Select a department to file your complaint</p>
        </div>
        <div class="row g-4">
            <?php
            $departments = [
                ['Road',        'bi-signpost-2',         '#e53e3e'],
                ['Electricity', 'bi-lightning',          '#d69e2e'],
                ['Water',       'bi-droplet',            '#3182ce'],
                ['Corruption',  'bi-shield-exclamation', '#805ad5'],
                ['Education',   'bi-mortarboard',        '#38a169'],
                ['Health',      'bi-heart-pulse',        '#e53e3e'],
                ['Environment', 'bi-tree',               '#38a169'],
                ['Transport',   'bi-bus-front',          '#dd6b20'],
            ];
            foreach ($departments as $i => $dept): ?>
            <div class="col-lg-3 col-md-4 col-6 animate-on-scroll delay-<?= $i % 4 ?>">
                <div class="feature-card h-100 text-center" style="border-top: 3px solid <?= $dept[2] ?>">
                    <i class="bi <?= $dept[1] ?>" style="font-size:2.5rem; color:<?= $dept[2] ?>"></i>
                    <h6 class="fw-bold mt-3"><?= $dept[0] ?></h6>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-gov-light">
    <div class="container text-center">
        <h2 class="fw-bold text-gov-primary mb-3">Ready to Make a Difference?</h2>
        <p class="text-muted mb-4">Join thousands of citizens who are shaping the future of governance.</p>
        <?php if (!isLoggedIn()): ?>
        <a href="register.php" class="btn btn-gov-primary btn-lg px-5">
            <i class="bi bi-person-plus"></i> Register Now — It's Free
        </a>
        <?php else: ?>
        <a href="submit-complaint.php" class="btn btn-gov-primary btn-lg px-5">
            <i class="bi bi-pencil-square"></i> Submit a Complaint
        </a>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
