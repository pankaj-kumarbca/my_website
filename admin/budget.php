<?php
/**
 * Admin - Budget Management
 */
$pageTitle = 'Manage Budget - Admin';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$db = getDB();

// Add budget entry
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dept = (int)$_POST['department_id'];
    $year = clean($_POST['fiscal_year'] ?? '');
    $allocated = (float)($_POST['allocated_budget'] ?? 0);
    $spent = (float)($_POST['spent_budget'] ?? 0);
    $project = clean($_POST['project_name'] ?? '');
    $status = $_POST['project_status'] ?? 'planned';
    $desc = clean($_POST['description'] ?? '');

    if ($dept > 0 && !empty($year) && $allocated > 0) {
        $db->prepare(
            'INSERT INTO budget_reports (department_id, fiscal_year, allocated_budget, spent_budget, project_name, project_status, description, published_by) VALUES (?,?,?,?,?,?,?,?)'
        )->execute([$dept, $year, $allocated, $spent, $project, $status, $desc, $_SESSION['user_id']]);
        setFlash('success', 'Budget entry added.');
    }
    redirect('budget.php');
}

// Delete
if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM budget_reports WHERE id = ?')->execute([(int)$_GET['delete']]);
    setFlash('success', 'Entry deleted.');
    redirect('budget.php');
}

$reports = $db->query(
    'SELECT br.*, d.name AS department FROM budget_reports br JOIN departments d ON br.department_id = d.id ORDER BY br.created_at DESC'
)->fetchAll();
$departments = $db->query('SELECT * FROM departments ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-gov-primary mb-0"><i class="bi bi-bar-chart"></i> Budget Management</h4>
        <button class="btn btn-gov-primary btn-sm" data-bs-toggle="modal" data-bs-target="#budgetModal">
            <i class="bi bi-plus-lg"></i> Add Entry
        </button>
    </div>

    <?php $flash = getFlash(); if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show"><?= $flash['msg'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card shadow rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Department</th><th>Project</th><th>Year</th><th>Allocated</th><th>Spent</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($reports as $r): ?>
                        <tr>
                            <td><?= clean($r['department']) ?></td>
                            <td class="fw-semibold"><?= clean($r['project_name'] ?: 'General') ?></td>
                            <td><?= clean($r['fiscal_year']) ?></td>
                            <td>&#8377;<?= number_format($r['allocated_budget'], 0) ?></td>
                            <td>&#8377;<?= number_format($r['spent_budget'], 0) ?></td>
                            <td><span class="badge bg-<?= $r['project_status'] === 'completed' ? 'success' : ($r['project_status'] === 'ongoing' ? 'warning' : 'secondary') ?>"><?= ucfirst($r['project_status']) ?></span></td>
                            <td><a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Add Budget Modal -->
<div class="modal fade" id="budgetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-gov-primary text-white">
                    <h5 class="modal-title">Add Budget Entry</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Department *</label>
                        <select name="department_id" class="form-select" required>
                            <option value="">Select</option>
                            <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= clean($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Project Name</label>
                        <input type="text" name="project_name" class="form-control">
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Fiscal Year *</label>
                            <input type="text" name="fiscal_year" class="form-control" placeholder="2025-26" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Project Status</label>
                            <select name="project_status" class="form-select">
                                <option value="planned">Planned</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Allocated Budget *</label>
                            <input type="number" name="allocated_budget" class="form-control" min="0" step="0.01" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Spent Budget</label>
                            <input type="number" name="spent_budget" class="form-control" min="0" step="0.01" value="0">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-gov-primary">Add Entry</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
