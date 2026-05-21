<?php
/**
 * Citizen Voice System - User Registration
 */
$pageTitle = 'Register - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) { redirect('dashboard.php'); }

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;

    $full_name = clean($_POST['full_name'] ?? '');
    $email     = clean($_POST['email'] ?? '');
    $phone     = clean($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $address   = clean($_POST['address'] ?? '');
    $state     = clean($_POST['state'] ?? '');
    $city      = clean($_POST['city'] ?? '');

    // Validation
    if (empty($full_name))                       $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6)                   $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                   $errors[] = 'Passwords do not match.';
    if (empty($phone))                           $errors[] = 'Phone number is required.';

    // Duplicate email check
    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email is already registered.';
        }
    }

    // Create user
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare(
            'INSERT INTO users (full_name, email, phone, password, address, state, city)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$full_name, $email, $phone, $hashed, $address, $state, $city]);

        setFlash('success', 'Registration successful! Please login.');
        redirect('login.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="auth-icon mb-3">
                                <i class="bi bi-person-plus-fill"></i>
                            </div>
                            <h3 class="fw-bold text-gov-primary">Create Account</h3>
                            <p class="text-muted">Join the Citizen Voice platform</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?= $e ?></li>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <form method="POST" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" name="full_name" class="form-control"
                                               value="<?= clean($old['full_name'] ?? '') ?>" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" class="form-control"
                                               value="<?= clean($old['email'] ?? '') ?>" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                        <input type="tel" name="phone" class="form-control"
                                               value="<?= clean($old['phone'] ?? '') ?>" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="password" class="form-control"
                                               minlength="6" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Address</label>
                                    <textarea name="address" class="form-control" rows="2"><?= clean($old['address'] ?? '') ?></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">State</label>
                                    <input type="text" name="state" class="form-control"
                                           value="<?= clean($old['state'] ?? '') ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">City</label>
                                    <input type="text" name="city" class="form-control"
                                           value="<?= clean($old['city'] ?? '') ?>">
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-gov-primary w-100 py-2 fw-semibold">
                                        <i class="bi bi-person-plus"></i> Create Account
                                    </button>
                                </div>

                                <div class="col-12 text-center">
                                    <p class="mb-0 text-muted">
                                        Already have an account?
                                        <a href="login.php" class="text-gov-primary fw-semibold">Login here</a>
                                    </p>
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
