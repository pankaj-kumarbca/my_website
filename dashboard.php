<?php
/**
 * Citizen Voice System - User Dashboard
 */
$pageTitle = 'Dashboard - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';
requireLogin();

$db = getDB();
$uid = $_SESSION['user_id'];

// Fetch statistics
$total    = $db->prepare('SELECT COUNT(*) FROM complaints WHERE user_id = ?'); $total->execute([$uid]);
$pending  = $db->prepare("SELECT COUNT(*) FROM complaints WHERE user_id = ? AND status = 'pending'"); $pending->execute([$uid]);
$progress = $db->prepare("SELECT COUNT(*) FROM complaints WHERE user_id = ? AND status = 'in_progress'"); $progress->execute([$uid]);
$resolved = $db->prepare("SELECT COUNT(*) FROM complaints WHERE user_id = ? AND status = 'resolved'"); $resolved->execute([$uid]);

$stats = [
    'total'    => $total->fetchColumn(),
    'pending'  => $pending->fetchColumn(),
    'progress' => $progress->fetchColumn(),
    'resolved' => $resolved->fetchColumn(),
];

// Recent complaints
$recent = $db->prepare(
    'SELECT c.*, d.name AS department
     FROM complaints c
     JOIN departments d ON c.department_id = d.id
     WHERE c.user_id = ?
     ORDER BY c.created_at DESC LIMIT 5'
);
$recent->execute([$uid]);
$recentComplaints = $recent->fetchAll();

// Unread notifications count
$notifStmt = $db->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
$notifStmt->execute([$uid]);
$unreadNotifs = $notifStmt->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-4">
    <div class="container-fluid px-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="dashboard-sidebar">
                    <div class="text-center p-4 border-bottom">
                        <div class="auth-icon mb-2 mx-auto">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h6 class="fw-bold mb-0"><?= clean($_SESSION['user_name']) ?></h6>
                        <small class="text-muted"><?= clean($_SESSION['user_email']) ?></small>
                    </div>
                    <nav class="nav flex-column mt-3">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a class="nav-link" href="submit-complaint.php">
                            <i class="bi bi-pencil-square me-2"></i> New Complaint
                        </a>
                        <a class="nav-link" href="my-complaints.php">
                            <i class="bi bi-list-check me-2"></i> My Complaints
                        </a>
                        <a class="nav-link" href="notifications.php">
                            <i class="bi bi-bell me-2"></i> Notifications
                            <?php if ($unreadNotifs > 0): ?>
                                <span class="badge bg-danger ms-1"><?= $unreadNotifs ?></span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link" href="ideas.php">
                            <i class="bi bi-lightbulb me-2"></i> Ideas
                        </a>
                        <a class="nav-link" href="profile.php">
                            <i class="bi bi-person-gear me-2"></i> Profile
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Welcome -->
                <div class="card mb-4 bg-gov-light border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-gov-primary mb-1">
                            Welcome back, <?= clean($_SESSION['user_name']) ?>!
                        </h4>
                        <p class="text-muted mb-0">
                            Here's an overview of your complaints and activity.
                        </p>
                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="card stat-card h-100">
                            <div class="card-body text-center p-3">
                                <div class="stat-icon mx-auto mb-2" style="background:var(--gov-accent)">
                                    <i class="bi bi-clipboard-data"></i>
                                </div>
                                <div class="stat-number"><?= $stats['total'] ?></div>
                                <small class="text-muted">Total</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card stat-card h-100">
                            <div class="card-body text-center p-3">
                                <div class="stat-icon mx-auto mb-2" style="background:var(--gov-yellow)">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                                <div class="stat-number"><?= $stats['pending'] ?></div>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card stat-card h-100">
                            <div class="card-body text-center p-3">
                                <div class="stat-icon mx-auto mb-2" style="background:var(--gov-orange)">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                                <div class="stat-number"><?= $stats['progress'] ?></div>
                                <small class="text-muted">In Progress</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card stat-card h-100">
                            <div class="card-body text-center p-3">
                                <div class="stat-icon mx-auto mb-2" style="background:var(--gov-green)">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="stat-number"><?= $stats['resolved'] ?></div>
                                <small class="text-muted">Resolved</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Complaint Status Chart -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-white">
                                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart"></i> Status Overview</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-white d-flex justify-content-between">
                                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history"></i> Recent Activity</h6>
                                <a href="my-complaints.php" class="small">View All</a>
                            </div>
                            <div class="card-body p-0">
                                <?php if (empty($recentComplaints)): ?>
                                    <div class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        No complaints yet. <a href="submit-complaint.php">File one now</a>.
                                    </div>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                    <?php foreach ($recentComplaints as $c): ?>
                                        <a href="view-complaint.php?id=<?= $c['id'] ?>" class="list-group-item list-group-item-action py-3">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1 fw-semibold"><?= clean($c['title']) ?></h6>
                                                    <small class="text-muted"><?= clean($c['department']) ?> · <?= timeAgo($c['created_at']) ?></small>
                                                </div>
                                                <span class="badge badge-<?= $c['status'] ?>"><?= ucwords(str_replace('_', ' ', $c['status'])) ?></span>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('statusChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'In Progress', 'Resolved'],
                datasets: [{
                    data: [<?= $stats['pending'] ?>, <?= $stats['progress'] ?>, <?= $stats['resolved'] ?>],
                    backgroundColor: ['#d69e2e', '#dd6b20', '#38a169'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                cutout: '65%'
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
