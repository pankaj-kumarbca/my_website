<?php
/**
 * Admin Dashboard
 */
$pageTitle = 'Admin Dashboard - Citizen Voice System';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$db = getDB();

// Statistics
$totalUsers      = $db->query("SELECT COUNT(*) FROM users WHERE role='citizen'")->fetchColumn();
$totalComplaints = $db->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$pendingCount    = $db->query("SELECT COUNT(*) FROM complaints WHERE status='pending'")->fetchColumn();
$resolvedCount   = $db->query("SELECT COUNT(*) FROM complaints WHERE status='resolved'")->fetchColumn();
$inProgressCount = $db->query("SELECT COUNT(*) FROM complaints WHERE status='in_progress'")->fetchColumn();
$totalIdeas      = $db->query("SELECT COUNT(*) FROM ideas")->fetchColumn();

// Monthly complaint data (last 6 months)
$monthlyData = $db->query(
    "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS cnt
     FROM complaints
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY month ORDER BY month"
)->fetchAll();

// Complaints by department
$deptData = $db->query(
    "SELECT d.name, COUNT(c.id) AS cnt
     FROM departments d
     LEFT JOIN complaints c ON c.department_id = d.id
     GROUP BY d.id ORDER BY cnt DESC"
)->fetchAll();

// Recent complaints
$recentComplaints = $db->query(
    'SELECT c.*, d.name AS department, u.full_name AS author
     FROM complaints c
     JOIN departments d ON c.department_id = d.id
     JOIN users u ON c.user_id = u.id
     ORDER BY c.created_at DESC LIMIT 8'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-content">
    <!-- Top bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-gov-primary mb-0">Admin Dashboard</h4>
            <small class="text-muted">Overview of system activity</small>
        </div>
        <button class="btn btn-outline-secondary d-lg-none" onclick="document.querySelector('.admin-sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card text-center">
                <div class="card-body p-3">
                    <div class="stat-icon mx-auto mb-2" style="background:var(--gov-accent)"><i class="bi bi-people"></i></div>
                    <div class="stat-number"><?= $totalUsers ?></div>
                    <small class="text-muted">Users</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card text-center">
                <div class="card-body p-3">
                    <div class="stat-icon mx-auto mb-2" style="background:var(--gov-yellow)"><i class="bi bi-clipboard-data"></i></div>
                    <div class="stat-number"><?= $totalComplaints ?></div>
                    <small class="text-muted">Complaints</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card text-center">
                <div class="card-body p-3">
                    <div class="stat-icon mx-auto mb-2" style="background:var(--gov-orange)"><i class="bi bi-hourglass"></i></div>
                    <div class="stat-number"><?= $pendingCount ?></div>
                    <small class="text-muted">Pending</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card text-center">
                <div class="card-body p-3">
                    <div class="stat-icon mx-auto mb-2" style="background:var(--gov-green)"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-number"><?= $resolvedCount ?></div>
                    <small class="text-muted">Resolved</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card text-center">
                <div class="card-body p-3">
                    <div class="stat-icon mx-auto mb-2" style="background:#805ad5"><i class="bi bi-arrow-repeat"></i></div>
                    <div class="stat-number"><?= $inProgressCount ?></div>
                    <small class="text-muted">In Progress</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card stat-card text-center">
                <div class="card-body p-3">
                    <div class="stat-icon mx-auto mb-2" style="background:var(--gov-red)"><i class="bi bi-lightbulb"></i></div>
                    <div class="stat-number"><?= $totalIdeas ?></div>
                    <small class="text-muted">Ideas</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow rounded-4">
                <div class="card-header bg-white"><h6 class="fw-bold mb-0"><i class="bi bi-graph-up"></i> Monthly Complaints</h6></div>
                <div class="card-body"><canvas id="monthlyChart" height="250"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow rounded-4">
                <div class="card-header bg-white"><h6 class="fw-bold mb-0"><i class="bi bi-pie-chart"></i> By Department</h6></div>
                <div class="card-body"><canvas id="deptChart" height="250"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Recent Complaints -->
    <div class="card shadow rounded-4">
        <div class="card-header bg-white d-flex justify-content-between">
            <h6 class="fw-bold mb-0"><i class="bi bi-clock-history"></i> Recent Complaints</h6>
            <a href="complaints.php" class="small">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>ID</th><th>Title</th><th>User</th><th>Department</th><th>Status</th><th>Date</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentComplaints as $c): ?>
                        <tr>
                            <td><code><?= clean($c['complaint_id']) ?></code></td>
                            <td class="fw-semibold"><?= clean($c['title']) ?></td>
                            <td><?= $c['is_anonymous'] ? '<em>Anonymous</em>' : clean($c['author']) ?></td>
                            <td><?= clean($c['department']) ?></td>
                            <td><span class="badge badge-<?= $c['status'] ?>"><?= ucwords(str_replace('_', ' ', $c['status'])) ?></span></td>
                            <td class="small text-muted"><?= date('M j', strtotime($c['created_at'])) ?></td>
                            <td><a href="complaints.php?view=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Monthly chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($monthlyData, 'month')) ?>,
            datasets: [{
                label: 'Complaints',
                data: <?= json_encode(array_map('intval', array_column($monthlyData, 'cnt'))) ?>,
                borderColor: '#1a3a5c',
                backgroundColor: 'rgba(26,58,92,.1)',
                fill: true,
                tension: .4
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    // Department chart
    new Chart(document.getElementById('deptChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($deptData, 'name')) ?>,
            datasets: [{
                data: <?= json_encode(array_map('intval', array_column($deptData, 'cnt'))) ?>,
                backgroundColor: ['#e53e3e','#d69e2e','#3182ce','#805ad5','#38a169','#e53e3e','#38a169','#dd6b20'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }, cutout: '60%' }
    });
});
</script>
</body>
</html>
