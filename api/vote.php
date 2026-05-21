<?php
/**
 * API: Handle idea voting (JSON)
 */
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Login required']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$ideaId  = (int)($input['idea_id'] ?? 0);
$voteType = $input['vote_type'] ?? '';

if ($ideaId < 1 || !in_array($voteType, ['like', 'dislike'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

$db  = getDB();
$uid = $_SESSION['user_id'];

// Check existing vote
$stmt = $db->prepare('SELECT id, vote_type FROM votes WHERE idea_id = ? AND user_id = ?');
$stmt->execute([$ideaId, $uid]);
$existing = $stmt->fetch();

$userVote = null;

if ($existing) {
    if ($existing['vote_type'] === $voteType) {
        // Remove vote (toggle)
        $db->prepare('DELETE FROM votes WHERE id = ?')->execute([$existing['id']]);
        $userVote = null;
    } else {
        // Change vote
        $db->prepare('UPDATE votes SET vote_type = ? WHERE id = ?')->execute([$voteType, $existing['id']]);
        $userVote = $voteType;
    }
} else {
    // New vote
    $db->prepare('INSERT INTO votes (idea_id, user_id, vote_type) VALUES (?, ?, ?)')->execute([$ideaId, $uid, $voteType]);
    $userVote = $voteType;
}

// Get updated counts
$likes = $db->prepare("SELECT COUNT(*) FROM votes WHERE idea_id = ? AND vote_type = 'like'");
$likes->execute([$ideaId]);
$dislikes = $db->prepare("SELECT COUNT(*) FROM votes WHERE idea_id = ? AND vote_type = 'dislike'");
$dislikes->execute([$ideaId]);

echo json_encode([
    'success'   => true,
    'likes'     => (int)$likes->fetchColumn(),
    'dislikes'  => (int)$dislikes->fetchColumn(),
    'user_vote' => $userVote
]);
