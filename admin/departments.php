<?php
/**
 * Admin - Department Management
 */
$pageTitle = 'Manage Departments - Admin';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$db = getDB();

// Add / edit department
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $desc = clean($_POST['description'] ?? '');
    $icon = clean($_POST['icon'] ?? 'bi-building');
    $editId = (int)($_POST['edit_id'] ?? 0);

    if (!empty($name)) {
        if ($editId > 0) {
            $db->prepare('UPDATE departments SET name=?, description=?, icon=? WHERE id=?')
               ->execute([$name, $desc, $icon, $editId]);
            setFlash('success', 'Department updated.');
        } else {
            $db->prepare('INSERT INTO departments (name, description, icon) VALUES (?, ?, ?)')
               ->execute([$name, $desc, $icon]);
            setFlash('success', 'Department added.');
        }
    }
    redirect('departments.php');
}

// Delete
if (isset($_GET['delete'])) {
    $db->prepare('DELETE FROM departments WHERE id = ?')->execute([(int)$_GET['delete']]);
    setFlash('success', 'Department deleted.');
    redirect('departments.php');
}

$departments = $db->query(
    'SELECT d.*, COUNT(c.id) AS complaint_count
     FROM departments d
     LEFT JOIN complaints c ON c.department_id = d.id
     GROUP BY d.id ORDER BY d.name'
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-gov-primary mb-0"><i class="bi bi-building"></i> Departments</h4>
        <button class="btn btn-gov-primary btn-sm" data-bs-toggle="modal" data-bs-target="#deptModal">
            <i class="bi bi-plus-lg"></i> Add Department
        </button>
    </div>

    <?php $flash = getFlash(); if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show"><?= $flash['msg'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($departments as $d): ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi <?= clean($d['icon']) ?> fs-1 text-gov-primary"></i>
                    <h5 class="fw-bold mt-2"><?= clean($d['name']) ?></h5>
                    <p class="text-muted small"><?= clean($d['description'] ?? '') ?></p>
                    <span class="badge bg-gov-light text-gov-primary"><?= $d['complaint_count'] ?> complaints</span>
                    <div class="mt-3">
                        <a href="?delete=<?= $d['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this department?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<!-- Add Department Modal -->
<div class="modal fade" id="deptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-gov-primary text-white">
                    <h5 class="modal-title">Add Department</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" value="0">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Icon (Bootstrap Icons class)</label>
                        <input type="text" name="icon" class="form-control" value="bi-building" placeholder="e.g. bi-building">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-gov-primary">Save Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
