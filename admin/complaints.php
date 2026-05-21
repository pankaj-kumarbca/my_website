<?php
/**
 * Admin - Complaint Management
 */
$pageTitle = 'Manage Complaints - Admin';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$db = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Update status
    if ($action === 'update_status') {
        $cid    = (int)$_POST['complaint_id'];
        $status = $_POST['status'];
        $validStatuses = ['pending','under_review','in_progress','resolved','rejected'];
        if (in_array($status, $validStatuses)) {
            $db->prepare('UPDATE complaints SET status = ? WHERE id = ?')->execute([$status, $cid]);
            // Notify user
            $comp = $db->prepare('SELECT user_id, title, complaint_id FROM complaints WHERE id = ?');
            $comp->execute([$cid]);
            $c = $comp->fetch();
            if ($c) {
                $db->prepare(
                    'INSERT INTO notifications (user_id, title, message, type, reference_id) VALUES (?, ?, ?, ?, ?)'
                )->execute([
                    $c['user_id'],
                    'Status Updated: ' . $c['complaint_id'],
                    "Your complaint '{$c['title']}' status changed to: " . ucwords(str_replace('_', ' ', $status)),
                    'status_change',
                    $cid
                ]);
            }
            setFlash('success', 'Complaint status updated.');
        }
    }

    // Admin response
    if ($action === 'respond') {
        $cid      = (int)$_POST['complaint_id'];
        $response = clean($_POST['response'] ?? '');
        if (!empty($response)) {
            $db->prepare(
                'INSERT INTO admin_responses (complaint_id, admin_id, response) VALUES (?, ?, ?)'
            )->execute([$cid, $_SESSION['user_id'], $response]);
            // Notify
            $comp = $db->prepare('SELECT user_id, title, complaint_id FROM complaints WHERE id = ?');
            $comp->execute([$cid]);
            $c = $comp->fetch();
            if ($c) {
                $db->prepare(
                    'INSERT INTO notifications (user_id, title, message, type, reference_id) VALUES (?, ?, ?, ?, ?)'
                )->execute([
                    $c['user_id'],
                    'Admin Response: ' . $c['complaint_id'],
                    "An administrator responded to your complaint '{$c['title']}'.",
                    'admin_response',
                    $cid
                ]);
            }
            setFlash('success', 'Response submitted.');
        }
    }

    // Delete complaint
    if ($action === 'delete') {
        $cid = (int)$_POST['complaint_id'];
        $db->prepare('DELETE FROM complaints WHERE id = ?')->execute([$cid]);
        setFlash('success', 'Complaint deleted.');
    }

    redirect('complaints.php');
}

// View single complaint
$viewId = (int)($_GET['view'] ?? 0);
$viewing = null;
$viewFiles = [];
$viewResponses = [];

if ($viewId > 0) {
    $stmt = $db->prepare(
        'SELECT c.*, d.name AS department, u.full_name AS author, u.email AS author_email, u.phone AS author_phone
         FROM complaints c
         JOIN departments d ON c.department_id = d.id
         JOIN users u ON c.user_id = u.id
         WHERE c.id = ?'
    );
    $stmt->execute([$viewId]);
    $viewing = $stmt->fetch();

    if ($viewing) {
        $viewFiles = $db->prepare('SELECT * FROM complaint_files WHERE complaint_id = ?');
        $viewFiles->execute([$viewId]);
        $viewFiles = $viewFiles->fetchAll();

        $viewResponses = $db->prepare('SELECT ar.*, u.full_name AS admin_name FROM admin_responses ar JOIN users u ON ar.admin_id = u.id WHERE ar.complaint_id = ? ORDER BY ar.created_at ASC');
        $viewResponses->execute([$viewId]);
        $viewResponses = $viewResponses->fetchAll();
    }
}

// Filters
$statusFilter = $_GET['status'] ?? '';
$deptFilter   = (int)($_GET['department'] ?? 0);

$sql = 'SELECT c.*, d.name AS department, u.full_name AS author FROM complaints c JOIN departments d ON c.department_id = d.id JOIN users u ON c.user_id = u.id WHERE 1=1';
$params = [];
if ($statusFilter) { $sql .= ' AND c.status = ?'; $params[] = $statusFilter; }
if ($deptFilter > 0) { $sql .= ' AND c.department_id = ?'; $params[] = $deptFilter; }
$sql .= ' ORDER BY c.created_at DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$complaints = $stmt->fetchAll();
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
        <h4 class="fw-bold text-gov-primary mb-0"><i class="bi bi-clipboard-data"></i> Complaints</h4>
        <button class="btn btn-outline-secondary d-lg-none" onclick="document.querySelector('.admin-sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <?php $flash = getFlash(); if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
        <?= $flash['msg'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if ($viewing): ?>
    <!-- Single Complaint View -->
    <a href="complaints.php" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Back</a>
    <div class="card shadow rounded-4 mb-4">
        <div class="card-header bg-gov-primary text-white rounded-top-4">
            <h5 class="mb-0"><?= clean($viewing['title']) ?> <code class="text-white-50">[<?= clean($viewing['complaint_id']) ?>]</code></h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3 mb-4">
                <div class="col-md-3"><small class="text-muted d-block">Author</small><strong><?= $viewing['is_anonymous'] ? 'Anonymous' : clean($viewing['author']) ?></strong></div>
                <div class="col-md-3"><small class="text-muted d-block">Email</small><?= $viewing['is_anonymous'] ? 'Hidden' : clean($viewing['author_email']) ?></div>
                <div class="col-md-3"><small class="text-muted d-block">Department</small><strong><?= clean($viewing['department']) ?></strong></div>
                <div class="col-md-3"><small class="text-muted d-block">Priority</small><span class="priority-<?= $viewing['priority'] ?> fw-bold"><i class="bi bi-flag-fill"></i> <?= ucfirst($viewing['priority']) ?></span></div>
                <div class="col-md-3"><small class="text-muted d-block">Status</small><span class="badge badge-<?= $viewing['status'] ?>"><?= ucwords(str_replace('_', ' ', $viewing['status'])) ?></span></div>
                <div class="col-md-3"><small class="text-muted d-block">Location</small><?= clean($viewing['location'] ?: 'N/A') ?></div>
                <div class="col-md-3"><small class="text-muted d-block">Submitted</small><?= date('M j, Y g:i A', strtotime($viewing['created_at'])) ?></div>
            </div>
            <h6 class="fw-bold">Description</h6>
            <p class="bg-light p-3 rounded"><?= nl2br(clean($viewing['description'])) ?></p>

            <?php if (!empty($viewFiles)): ?>
            <h6 class="fw-bold mt-3">Uploaded Evidence</h6>
            <div class="row g-2">
                <?php foreach ($viewFiles as $f): ?>
                <div class="col-md-3">
                    <?php if (in_array(strtolower(pathinfo($f['file_name'], PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif'])): ?>
                        <a href="../<?= $f['file_path'] ?>" target="_blank"><img src="../<?= $f['file_path'] ?>" class="img-fluid rounded" alt="evidence"></a>
                    <?php else: ?>
                        <a href="../<?= $f['file_path'] ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-file-earmark"></i> <?= clean($f['file_name']) ?></a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Update Status -->
            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="card border">
                        <div class="card-body">
                            <h6 class="fw-bold"><i class="bi bi-arrow-repeat"></i> Update Status</h6>
                            <form method="POST">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="complaint_id" value="<?= $viewing['id'] ?>">
                                <select name="status" class="form-select mb-2">
                                    <?php foreach (['pending','under_review','in_progress','resolved','rejected'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $viewing['status'] === $s ? 'selected' : '' ?>>
                                        <?= ucwords(str_replace('_', ' ', $s)) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-gov-primary btn-sm">Update Status</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border">
                        <div class="card-body">
                            <h6 class="fw-bold"><i class="bi bi-chat-dots"></i> Respond</h6>
                            <form method="POST">
                                <input type="hidden" name="action" value="respond">
                                <input type="hidden" name="complaint_id" value="<?= $viewing['id'] ?>">
                                <textarea name="response" class="form-control mb-2" rows="3" placeholder="Type your response..." required></textarea>
                                <button type="submit" class="btn btn-gov-primary btn-sm">Send Response</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous responses -->
            <?php if (!empty($viewResponses)): ?>
            <h6 class="fw-bold mt-4">Previous Responses</h6>
            <?php foreach ($viewResponses as $r): ?>
            <div class="card border mb-2 bg-light">
                <div class="card-body py-2 px-3">
                    <div class="d-flex justify-content-between">
                        <strong class="small text-gov-primary"><i class="bi bi-shield-check"></i> <?= clean($r['admin_name']) ?></strong>
                        <small class="text-muted"><?= timeAgo($r['created_at']) ?></small>
                    </div>
                    <p class="mb-0 mt-1"><?= nl2br(clean($r['response'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php else: ?>
    <!-- Complaints List -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <?php foreach (['pending','under_review','in_progress','resolved','rejected'] as $s): ?>
                        <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="department" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $deptFilter === $d['id'] ? 'selected' : '' ?>><?= clean($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-gov-primary w-100"><i class="bi bi-filter"></i> Filter</button></div>
            </form>
        </div>
    </div>
    <div class="card shadow rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>ID</th><th>Title</th><th>User</th><th>Department</th><th>Priority</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($complaints as $c): ?>
                        <tr>
                            <td><code><?= clean($c['complaint_id']) ?></code></td>
                            <td class="fw-semibold"><?= clean($c['title']) ?></td>
                            <td><?= $c['is_anonymous'] ? '<em>Anonymous</em>' : clean($c['author']) ?></td>
                            <td><?= clean($c['department']) ?></td>
                            <td><span class="priority-<?= $c['priority'] ?> fw-semibold"><?= ucfirst($c['priority']) ?></span></td>
                            <td><span class="badge badge-<?= $c['status'] ?>"><?= ucwords(str_replace('_', ' ', $c['status'])) ?></span></td>
                            <td class="small text-muted"><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
                            <td>
                                <a href="?view=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this complaint?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="complaint_id" value="<?= $c['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
