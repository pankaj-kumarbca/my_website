<?php
/**
 * Admin - Ideas Management
 */
$pageTitle = 'Manage Ideas - Admin';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ideaId = (int)$_POST['idea_id'];
    $status = $_POST['status'] ?? '';
    $valid = ['submitted','under_review','approved','implemented'];
    if (in_array($status, $valid)) {
        $db->prepare('UPDATE ideas SET status = ? WHERE id = ?')->execute([$status, $ideaId]);
        setFlash('success', 'Idea status updated.');
    }
    redirect('ideas.php');
}

$ideas = $db->query(
    "SELECT i.*, u.full_name AS author,
            COALESCE(SUM(CASE WHEN v.vote_type='like' THEN 1 ELSE 0 END), 0) AS likes,
            COALESCE(SUM(CASE WHEN v.vote_type='dislike' THEN 1 ELSE 0 END), 0) AS dislikes
     FROM ideas i
     JOIN users u ON i.user_id = u.id
     LEFT JOIN votes v ON v.idea_id = i.id
     GROUP BY i.id
     ORDER BY i.created_at DESC"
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
    <h4 class="fw-bold text-gov-primary mb-4"><i class="bi bi-lightbulb"></i> Ideas Management</h4>

    <?php $flash = getFlash(); if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show"><?= $flash['msg'] ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card shadow rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Votes</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($ideas as $idea): ?>
                        <tr>
                            <td class="fw-semibold"><?= clean($idea['title']) ?></td>
                            <td><?= clean($idea['author']) ?></td>
                            <td><?= clean($idea['category'] ?: 'General') ?></td>
                            <td>
                                <span class="text-success"><i class="bi bi-hand-thumbs-up-fill"></i> <?= $idea['likes'] ?></span>
                                <span class="text-danger ms-2"><i class="bi bi-hand-thumbs-down-fill"></i> <?= $idea['dislikes'] ?></span>
                            </td>
                            <td><span class="badge badge-<?= $idea['status'] === 'approved' ? 'resolved' : 'pending' ?>"><?= ucfirst($idea['status']) ?></span></td>
                            <td class="small text-muted"><?= date('M j, Y', strtotime($idea['created_at'])) ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="idea_id" value="<?= $idea['id'] ?>">
                                    <select name="status" class="form-select form-select-sm" style="width:130px">
                                        <?php foreach (['submitted','under_review','approved','implemented'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $idea['status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-gov-primary">Save</button>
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
