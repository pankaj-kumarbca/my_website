<?php
/**
 * Citizen Voice System - Budget Transparency
 */
$pageTitle = 'Budget Transparency - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';

$db = getDB();

// Fetch budget reports grouped by department
try {
    $reports = $db->query(
        'SELECT br.*, d.name AS department, d.icon AS dept_icon
         FROM budget_reports br
         JOIN departments d ON br.department_id = d.id
         ORDER BY d.name, br.fiscal_year DESC'
    )->fetchAll();

    // Aggregate by department
    $deptTotals = $db->query(
        'SELECT d.name, d.icon,
                SUM(br.allocated_budget) AS total_allocated,
                SUM(br.spent_budget) AS total_spent
         FROM budget_reports br
         JOIN departments d ON br.department_id = d.id
         GROUP BY d.id
         ORDER BY total_allocated DESC'
    )->fetchAll();
} catch (Exception $e) {
    $reports = [];
    $deptTotals = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-gov-primary"><i class="bi bi-bar-chart-line"></i> Budget Transparency</h2>
            <p class="text-muted">Government spending data for public accountability</p>
        </div>

        <?php if (empty($deptTotals)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-bar-chart fs-1 d-block mb-2"></i>
            <p>No budget data published yet. Check back later.</p>
        </div>
        <?php else: ?>

        <!-- Overview Chart -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card budget-card shadow rounded-4">
                    <div class="card-header bg-white">
                        <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart"></i> Department-wise Budget Allocation</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="budgetChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card budget-card shadow rounded-4 h-100">
                    <div class="card-header bg-white">
                        <h6 class="fw-bold mb-0"><i class="bi bi-cash-stack"></i> Quick Stats</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $grandTotal = array_sum(array_column($deptTotals, 'total_allocated'));
                        $grandSpent = array_sum(array_column($deptTotals, 'total_spent'));
                        $pct = $grandTotal > 0 ? round(($grandSpent / $grandTotal) * 100) : 0;
                        ?>
                        <div class="text-center mb-4">
                            <small class="text-muted d-block">Total Budget</small>
                            <h3 class="fw-bold text-gov-primary">&#8377;<?= number_format($grandTotal, 0) ?></h3>
                        </div>
                        <div class="text-center mb-4">
                            <small class="text-muted d-block">Total Spent</small>
                            <h4 class="fw-bold text-gov-green">&#8377;<?= number_format($grandSpent, 0) ?></h4>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small">
                                <span>Utilisation</span>
                                <span class="fw-semibold"><?= $pct ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-gov-green" style="width:<?= $pct ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Progress Bars -->
        <div class="row g-4 mb-5">
            <?php foreach ($deptTotals as $dt): ?>
            <?php $utilPct = $dt['total_allocated'] > 0 ? round(($dt['total_spent'] / $dt['total_allocated']) * 100) : 0; ?>
            <div class="col-md-6">
                <div class="card shadow-sm rounded-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0"><i class="bi <?= clean($dt['icon']) ?> me-1"></i> <?= clean($dt['name']) ?></h6>
                            <span class="badge bg-gov-light text-gov-primary"><?= $utilPct ?>%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar <?= $utilPct > 90 ? 'bg-danger' : ($utilPct > 70 ? 'bg-warning' : 'bg-success') ?>"
                                 style="width:<?= $utilPct ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted">
                            <span>Allocated: &#8377;<?= number_format($dt['total_allocated'], 0) ?></span>
                            <span>Spent: &#8377;<?= number_format($dt['total_spent'], 0) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Projects Table -->
        <div class="card shadow rounded-4">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0"><i class="bi bi-table"></i> Project-wise Budget Details</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Project</th>
                                <th>Fiscal Year</th>
                                <th>Allocated</th>
                                <th>Spent</th>
                                <th>Utilisation</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($reports as $r): ?>
                            <?php $u = $r['allocated_budget'] > 0 ? round(($r['spent_budget'] / $r['allocated_budget']) * 100) : 0; ?>
                            <tr>
                                <td><i class="bi <?= clean($r['dept_icon']) ?>"></i> <?= clean($r['department']) ?></td>
                                <td class="fw-semibold"><?= clean($r['project_name'] ?? 'General') ?></td>
                                <td><?= clean($r['fiscal_year']) ?></td>
                                <td>&#8377;<?= number_format($r['allocated_budget'], 0) ?></td>
                                <td>&#8377;<?= number_format($r['spent_budget'], 0) ?></td>
                                <td>
                                    <div class="progress" style="width:80px">
                                        <div class="progress-bar bg-success" style="width:<?= $u ?>%"></div>
                                    </div>
                                    <small><?= $u ?>%</small>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $r['project_status'] === 'completed' ? 'success' : ($r['project_status'] === 'ongoing' ? 'warning' : ($r['project_status'] === 'cancelled' ? 'danger' : 'secondary')) ?>">
                                        <?= ucfirst($r['project_status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('budgetChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: <?= json_encode(array_column($deptTotals, 'name')) ?>,
                        datasets: [
                            {
                                label: 'Allocated',
                                data: <?= json_encode(array_map('floatval', array_column($deptTotals, 'total_allocated'))) ?>,
                                backgroundColor: 'rgba(26,58,92,.7)'
                            },
                            {
                                label: 'Spent',
                                data: <?= json_encode(array_map('floatval', array_column($deptTotals, 'total_spent'))) ?>,
                                backgroundColor: 'rgba(56,161,105,.7)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'top' } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }
        });
        </script>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
