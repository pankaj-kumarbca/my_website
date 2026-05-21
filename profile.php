<?php
/**
 * Citizen Voice System - User Profile
 */
$pageTitle = 'My Profile - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';
requireLogin();

$db   = getDB();
$stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean($_POST['full_name'] ?? '');
    $phone     = clean($_POST['phone'] ?? '');
    $address   = clean($_POST['address'] ?? '');
    $state     = clean($_POST['state'] ?? '');
    $city      = clean($_POST['city'] ?? '');

    if (empty($full_name)) $errors[] = 'Full name is required.';

    // Update password if provided
    $new_password = $_POST['new_password'] ?? '';
    if (!empty($new_password)) {
        if (strlen($new_password) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        } elseif ($new_password !== ($_POST['confirm_password'] ?? '')) {
            $errors[] = 'Passwords do not match.';
        }
    }

    if (empty($errors)) {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $db->prepare(
                'UPDATE users SET full_name=?, phone=?, address=?, state=?, city=?, password=? WHERE id=?'
            );
            $stmt->execute([$full_name, $phone, $address, $state, $city, $hashed, $_SESSION['user_id']]);
        } else {
            $stmt = $db->prepare(
                'UPDATE users SET full_name=?, phone=?, address=?, state=?, city=? WHERE id=?'
            );
            $stmt->execute([$full_name, $phone, $address, $state, $city, $_SESSION['user_id']]);
        }

        $_SESSION['user_name'] = $full_name;
        setFlash('success', 'Profile updated successfully.');
        redirect('profile.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-gov-primary text-white rounded-top-4">
                        <h5 class="mb-0"><i class="bi bi-person-gear"></i> My Profile</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control"
                                           value="<?= clean($user['full_name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" value="<?= clean($user['email']) ?>" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="tel" name="phone" class="form-control"
                                           value="<?= clean($user['phone'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">State</label>
                                    <input type="text" name="state" class="form-control"
                                           value="<?= clean($user['state'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">City</label>
                                    <input type="text" name="city" class="form-control"
                                           value="<?= clean($user['city'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Address</label>
                                    <textarea name="address" class="form-control" rows="2"><?= clean($user['address'] ?? '') ?></textarea>
                                </div>
                                <hr>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">New Password <small class="text-muted">(leave blank to keep current)</small></label>
                                    <input type="password" name="new_password" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-gov-primary">
                                        <i class="bi bi-check-lg"></i> Update Profile
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
