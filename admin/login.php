<?php
/**
 * Admin Login
 */
$pageTitle = 'Admin Login - Citizen Voice System';
require_once __DIR__ . '/../includes/config.php';

if (isAdmin()) { redirect('index.php'); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'All fields are required.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' AND is_active = 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_id']   = $admin['id'];
            $_SESSION['user_name'] = $admin['full_name'];
            $_SESSION['user_email']= $admin['email'];
            $_SESSION['user_role'] = 'admin';
            session_regenerate_id(true);
            redirect('index.php');
        } else {
            $errors[] = 'Invalid admin credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body class="bg-gov-primary d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="col-lg-4 col-md-6 col-10">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="auth-icon mb-3"><i class="bi bi-shield-lock-fill"></i></div>
                    <h3 class="fw-bold text-gov-primary">Admin Login</h3>
                    <p class="text-muted small">Government Officer Portal</p>
                </div>
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger small">
                    <?php foreach ($errors as $e): ?><p class="mb-0"><?= $e ?></p><?php endforeach; ?>
                </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Admin Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gov-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-shield-check"></i> Sign In as Admin
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="../login.php" class="small text-muted">← Back to Citizen Login</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
