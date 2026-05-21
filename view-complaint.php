<?php
/**
 * Citizen Voice System - View Single Complaint
 */
$pageTitle = 'View Complaint - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';
requireLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare(
    'SELECT c.*, d.name AS department, d.icon AS dept_icon, u.full_name AS author
     FROM complaints c
     JOIN departments d ON c.department_id = d.id
     JOIN users u ON c.user_id = u.id
     WHERE c.id = ? AND c.user_id = ?'
);
$stmt->execute([$id, $_SESSION['user_id']]);
$complaint = $stmt->fetch();

if (!$complaint) {
    setFlash('danger', 'Complaint not found.');
    redirect('my-complaints.php');
}

// Get files
$fileStmt = $db->prepare('SELECT * FROM complaint_files WHERE complaint_id = ?');
$fileStmt->execute([$id]);
$files = $fileStmt->fetchAll();

// Get admin responses
$respStmt = $db->prepare(
    'SELECT ar.*, u.full_name AS admin_name
     FROM admin_responses ar
     JOIN users u ON ar.admin_id = u.id
     WHERE ar.complaint_id = ?
     ORDER BY ar.created_at ASC'
);
$respStmt->execute([$id]);
$responses = $respStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Back -->
                <a href="my-complaints.php" class="btn btn-outline-secondary btn-sm mb-3">
                    <i class="bi bi-arrow-left"></i> Back to My Complaints
                </a>

                <!-- Complaint Detail Card -->
                <div class="card shadow rounded-4">
                    <div class="card-header bg-gov-primary text-white rounded-top-4 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi <?= clean($complaint['dept_icon']) ?>"></i> <?= clean($complaint['title']) ?></h5>
                        <span class="badge badge-<?= $complaint['status'] ?>"><?= ucwords(str_replace('_', ' ', $complaint['status'])) ?></span>
                    </div>
                    <div class="card-body p-4">
                        <!-- Meta info -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Tracking ID</small>
                                <code class="fs-6"><?= clean($complaint['complaint_id']) ?></code>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Department</small>
                                <strong><?= clean($complaint['department']) ?></strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Priority</small>
                                <span class="priority-<?= $complaint['priority'] ?> fw-semibold">
                                    <i class="bi bi-flag-fill"></i> <?= ucfirst($complaint['priority']) ?>
                                </span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Submitted</small>
                                <?= date('F j, Y g:i A', strtotime($complaint['created_at'])) ?>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Last Updated</small>
                                <?= date('F j, Y g:i A', strtotime($complaint['updated_at'])) ?>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Location</small>
                                <?= $complaint['location'] ? clean($complaint['location']) : '<em class="text-muted">Not specified</em>' ?>
                            </div>
                        </div>

                        <!-- Description -->
                        <h6 class="fw-bold">Description</h6>
                        <p class="bg-light p-3 rounded"><?= nl2br(clean($complaint['description'])) ?></p>

                        <!-- Uploaded Files -->
                        <?php if (!empty($files)): ?>
                        <h6 class="fw-bold mt-4">Uploaded Evidence</h6>
                        <div class="row g-2">
                            <?php foreach ($files as $f): ?>
                            <div class="col-md-4">
                                <?php if (in_array(pathinfo($f['file_name'], PATHINFO_EXTENSION), ['jpg','jpeg','png','gif'])): ?>
                                    <img src="<?= BASE_URL . $f['file_path'] ?>" class="img-fluid rounded shadow-sm" alt="evidence">
                                <?php else: ?>
                                    <a href="<?= BASE_URL . $f['file_path'] ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-file-earmark"></i> <?= clean($f['file_name']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Status Timeline -->
                        <h6 class="fw-bold mt-4">Status Progress</h6>
                        <div class="d-flex gap-2 flex-wrap mb-4">
                            <?php
                            $statuses = ['pending','under_review','in_progress','resolved'];
                            $currentIdx = array_search($complaint['status'], $statuses);
                            if ($complaint['status'] === 'rejected') $currentIdx = -1;
                            foreach ($statuses as $i => $s):
                                $active = ($i <= $currentIdx);
                            ?>
                            <div class="text-center flex-fill">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-1"
                                     style="width:36px;height:36px;background:<?= $active ? 'var(--gov-green)' : '#e2e8f0' ?>;color:<?= $active ? '#fff' : '#a0aec0' ?>">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <small class="d-block <?= $active ? 'fw-semibold text-gov-green' : 'text-muted' ?>">
                                    <?= ucwords(str_replace('_', ' ', $s)) ?>
                                </small>
                            </div>
                            <?php if ($i < count($statuses) - 1): ?>
                            <div class="flex-fill d-flex align-items-center" style="max-width:60px">
                                <hr class="w-100" style="border-color:<?= $i < $currentIdx ? 'var(--gov-green)' : '#e2e8f0' ?>">
                            </div>
                            <?php endif; endforeach; ?>
                        </div>

                        <!-- Admin Responses -->
                        <?php if (!empty($responses)): ?>
                        <h6 class="fw-bold mt-4">Admin Responses</h6>
                        <?php foreach ($responses as $r): ?>
                        <div class="card mb-2 border bg-light">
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
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
