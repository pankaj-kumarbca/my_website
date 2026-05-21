<?php
/**
 * Admin - User Management
 */
$pageTitle = 'Manage Users - Admin';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$db = getDB();

// Toggle user active status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user'])) {
    $uid = (int)$_POST['toggle_user'];
    $db->prepare('UPDATE users SET is_active = NOT is_active WHERE id = ? AND role = "citizen"')->execute([$uid]);
    setFlash('success', 'User status updated.');
    redirect('users.php');
}

$users = $db->query("SELECT * FROM users WHERE role = 'citizen' ORDER BY created_at DESC")->fetchAll();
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
    <h4 class="fw-bold text-gov-primary mb-4"><i class="bi bi-people"></i> User Management</h4>

    <?php $flash = getFlash(); if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show"><?= $flash['msg'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card shadow rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Status</th><th>Registered</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td class="fw-semibold"><?= clean($u['full_name']) ?></td>
                            <td><?= clean($u['email']) ?></td>
                            <td><?= clean($u['phone'] ?? '-') ?></td>
                            <td><?= clean($u['city'] ?? '-') ?>, <?= clean($u['state'] ?? '') ?></td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="toggle_user" value="<?= $u['id'] ?>">
                                    <button class="btn btn-sm btn-outline-<?= $u['is_active'] ? 'danger' : 'success' ?>">
                                        <?= $u['is_active'] ? 'Disable' : 'Enable' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
