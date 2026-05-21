<?php
/**
 * Citizen Voice System - My Complaints (View & Track)
 */
$pageTitle = 'My Complaints - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';
requireLogin();

$db  = getDB();
$uid = $_SESSION['user_id'];

// Filters
$statusFilter = $_GET['status'] ?? '';
$deptFilter   = (int)($_GET['department'] ?? 0);
$dateFilter   = $_GET['date'] ?? '';

$sql = 'SELECT c.*, d.name AS department
        FROM complaints c
        JOIN departments d ON c.department_id = d.id
        WHERE c.user_id = ?';
$params = [$uid];

if ($statusFilter && in_array($statusFilter, ['pending','under_review','in_progress','resolved','rejected'])) {
    $sql .= ' AND c.status = ?';
    $params[] = $statusFilter;
}
if ($deptFilter > 0) {
    $sql .= ' AND c.department_id = ?';
    $params[] = $deptFilter;
}
if ($dateFilter) {
    $sql .= ' AND DATE(c.created_at) = ?';
    $params[] = $dateFilter;
}

$sql .= ' ORDER BY c.created_at DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$complaints = $stmt->fetchAll();

$departments = $db->query('SELECT * FROM departments ORDER BY name')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h4 class="fw-bold text-gov-primary mb-0"><i class="bi bi-list-check"></i> My Complaints</h4>
            <a href="submit-complaint.php" class="btn btn-gov-primary">
                <i class="bi bi-plus-lg"></i> New Complaint
            </a>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" id="complaintSearch" class="form-control" placeholder="Search complaints...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="under_review" <?= $statusFilter === 'under_review' ? 'selected' : '' ?>>Under Review</option>
                            <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="resolved" <?= $statusFilter === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                            <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Department</label>
                        <select name="department" class="form-select">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= $deptFilter === $d['id'] ? 'selected' : '' ?>>
                                <?= clean($d['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Date</label>
                        <input type="date" name="date" class="form-control" value="<?= clean($dateFilter) ?>">
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-gov-primary w-100"><i class="bi bi-filter"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Complaints Table -->
        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($complaints)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <p>No complaints found.</p>
                        <a href="submit-complaint.php" class="btn btn-gov-outline btn-sm">Submit your first complaint</a>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Department</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($complaints as $c): ?>
                            <tr class="complaint-row">
                                <td><code><?= clean($c['complaint_id']) ?></code></td>
                                <td class="fw-semibold"><?= clean($c['title']) ?></td>
                                <td><?= clean($c['department']) ?></td>
                                <td><span class="priority-<?= $c['priority'] ?> fw-semibold"><i class="bi bi-flag-fill"></i> <?= ucfirst($c['priority']) ?></span></td>
                                <td><span class="badge badge-<?= $c['status'] ?>"><?= ucwords(str_replace('_', ' ', $c['status'])) ?></span></td>
                                <td class="small text-muted"><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
                                <td>
                                    <a href="view-complaint.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
