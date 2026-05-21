<?php
/**
 * Citizen Voice System - Development Ideas
 */
$pageTitle = 'Development Ideas - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';

$db = getDB();

// Handle new idea submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $title       = clean($_POST['idea_title'] ?? '');
    $description = clean($_POST['idea_description'] ?? '');
    $category    = clean($_POST['idea_category'] ?? '');

    if (empty($title))       $errors[] = 'Title is required.';
    if (empty($description)) $errors[] = 'Description is required.';

    if (empty($errors)) {
        $stmt = $db->prepare('INSERT INTO ideas (user_id, title, description, category) VALUES (?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $title, $description, $category]);
        setFlash('success', 'Your idea has been submitted!');
        redirect('ideas.php');
    }
}

// Fetch ideas with vote counts
$ideas = $db->query(
    "SELECT i.*, u.full_name AS author,
            COALESCE(SUM(CASE WHEN v.vote_type='like' THEN 1 ELSE 0 END), 0) AS likes,
            COALESCE(SUM(CASE WHEN v.vote_type='dislike' THEN 1 ELSE 0 END), 0) AS dislikes
     FROM ideas i
     JOIN users u ON i.user_id = u.id
     LEFT JOIN votes v ON v.idea_id = i.id
     GROUP BY i.id
     ORDER BY likes DESC, i.created_at DESC"
)->fetchAll();

// Current user votes
$userVotes = [];
if (isLoggedIn()) {
    $vStmt = $db->prepare('SELECT idea_id, vote_type FROM votes WHERE user_id = ?');
    $vStmt->execute([$_SESSION['user_id']]);
    foreach ($vStmt->fetchAll() as $v) $userVotes[$v['idea_id']] = $v['vote_type'];
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-gov-primary"><i class="bi bi-lightbulb"></i> Development Ideas</h2>
            <p class="text-muted">Share your ideas for community development and vote on others</p>
        </div>

        <div class="row">
            <!-- Submit Idea -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow border-0 rounded-4 sticky-top" style="top:80px">
                    <div class="card-header bg-gov-primary text-white rounded-top-4">
                        <h6 class="mb-0"><i class="bi bi-plus-circle"></i> Submit an Idea</h6>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!isLoggedIn()): ?>
                            <p class="text-muted">Please <a href="login.php">login</a> to submit an idea.</p>
                        <?php else: ?>
                            <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger small">
                                <?php foreach ($errors as $e): ?><p class="mb-0"><?= $e ?></p><?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Idea Title *</label>
                                    <input type="text" name="idea_title" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Category</label>
                                    <select name="idea_category" class="form-select">
                                        <option value="">General</option>
                                        <option value="Infrastructure">Infrastructure</option>
                                        <option value="Education">Education</option>
                                        <option value="Healthcare">Healthcare</option>
                                        <option value="Technology">Technology</option>
                                        <option value="Environment">Environment</option>
                                        <option value="Transport">Transport</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Description *</label>
                                    <textarea name="idea_description" class="form-control" rows="4" maxlength="1000" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-gov-primary w-100">
                                    <i class="bi bi-send"></i> Submit Idea
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Ideas List -->
            <div class="col-lg-8">
                <?php if (empty($ideas)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-lightbulb fs-1 d-block mb-2"></i>
                        <p>No ideas submitted yet. Be the first!</p>
                    </div>
                <?php endif; ?>

                <?php foreach ($ideas as $idea): ?>
                <div class="card idea-card mb-3 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="fw-bold mb-1"><?= clean($idea['title']) ?></h5>
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> <?= clean($idea['author']) ?>
                                    · <?= timeAgo($idea['created_at']) ?>
                                    <?php if ($idea['category']): ?>
                                    · <span class="badge bg-light text-dark"><?= clean($idea['category']) ?></span>
                                    <?php endif; ?>
                                </small>
                            </div>
                            <span class="badge badge-<?= $idea['status'] === 'approved' ? 'resolved' : ($idea['status'] === 'implemented' ? 'in_progress' : 'pending') ?>">
                                <?= ucfirst($idea['status']) ?>
                            </span>
                        </div>
                        <p class="mt-3 mb-3"><?= nl2br(clean($idea['description'])) ?></p>
                        <div class="d-flex gap-2">
                            <button class="vote-btn <?= ($userVotes[$idea['id']] ?? '') === 'like' ? 'active-like' : '' ?>"
                                    data-idea="<?= $idea['id'] ?>" data-vote="like">
                                <i class="bi bi-hand-thumbs-up"></i> <span class="like-count"><?= $idea['likes'] ?></span>
                            </button>
                            <button class="vote-btn <?= ($userVotes[$idea['id']] ?? '') === 'dislike' ? 'active-dislike' : '' ?>"
                                    data-idea="<?= $idea['id'] ?>" data-vote="dislike">
                                <i class="bi bi-hand-thumbs-down"></i> <span class="dislike-count"><?= $idea['dislikes'] ?></span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
