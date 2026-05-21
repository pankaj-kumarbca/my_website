<?php
/**
 * Citizen Voice System - Notifications
 */
$pageTitle = 'Notifications - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';
requireLogin();

$db  = getDB();
$uid = $_SESSION['user_id'];

// Mark single as read
if (isset($_GET['mark'])) {
    $markId = (int)$_GET['mark'];
    $stmt = $db->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
    $stmt->execute([$markId, $uid]);
    redirect('notifications.php');
}

// Mark all as read
if (isset($_GET['markall'])) {
    $db->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([$uid]);
    redirect('notifications.php');
}

// Fetch notifications
$stmt = $db->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50');
$stmt->execute([$uid]);
$notifications = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-gov-primary mb-0"><i class="bi bi-bell"></i> Notifications</h4>
            <a href="?markall=1" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-check-all"></i> Mark all as read
            </a>
        </div>

        <?php if (empty($notifications)): ?>
            <div class="card">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                    <p>No notifications yet.</p>
                </div>
            </div>
        <?php else: ?>
        <div class="card shadow rounded-4">
            <div class="list-group list-group-flush">
                <?php foreach ($notifications as $n): ?>
                <div class="list-group-item py-3 <?= $n['is_read'] ? '' : 'bg-gov-light' ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px;background:<?= $n['is_read'] ? '#e2e8f0' : 'var(--gov-accent)' ?>;color:<?= $n['is_read'] ? '#718096' : '#fff' ?>;flex-shrink:0">
                                <?php
                                $icons = ['status_change'=>'bi-arrow-repeat','admin_response'=>'bi-chat-dots','resolved'=>'bi-check-circle','info'=>'bi-info-circle'];
                                ?>
                                <i class="bi <?= $icons[$n['type']] ?? 'bi-bell' ?>"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-semibold <?= $n['is_read'] ? '' : 'text-gov-primary' ?>"><?= clean($n['title']) ?></h6>
                                <p class="mb-0 small text-muted"><?= clean($n['message']) ?></p>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <small class="text-muted d-block"><?= timeAgo($n['created_at']) ?></small>
                            <?php if (!$n['is_read']): ?>
                            <a href="?mark=<?= $n['id'] ?>" class="small text-gov-primary">Mark read</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
