<?php
/**
 * Citizen Voice System - Submit Complaint
 */
$pageTitle = 'File a Complaint - Citizen Voice System';
require_once __DIR__ . '/includes/config.php';
requireLogin();

$db = getDB();
$departments = $db->query('SELECT * FROM departments ORDER BY name')->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = clean($_POST['title'] ?? '');
    $department_id = (int)($_POST['department_id'] ?? 0);
    $description   = clean($_POST['description'] ?? '');
    $location      = clean($_POST['location'] ?? '');
    $priority      = $_POST['priority'] ?? 'medium';
    $is_anonymous  = isset($_POST['is_anonymous']) ? 1 : 0;

    // Validation
    if (empty($title))       $errors[] = 'Complaint title is required.';
    if ($department_id < 1)  $errors[] = 'Please select a department.';
    if (empty($description)) $errors[] = 'Description is required.';
    if (!in_array($priority, ['low','medium','high','critical'])) $priority = 'medium';

    // File upload validation
    $uploadedFiles = [];
    if (!empty($_FILES['evidence']['name'][0])) {
        $allowed = ['jpg','jpeg','png','gif','mp4','webm','pdf'];
        foreach ($_FILES['evidence']['name'] as $i => $name) {
            if ($_FILES['evidence']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors[] = "File '$name' has an unsupported format.";
                continue;
            }
            if ($_FILES['evidence']['size'][$i] > MAX_FILE_SIZE) {
                $errors[] = "File '$name' exceeds 10 MB limit.";
                continue;
            }
            $uploadedFiles[] = $i;
        }
    }

    if (empty($errors)) {
        $complaintId = generateComplaintId();

        $stmt = $db->prepare(
            'INSERT INTO complaints (complaint_id, user_id, department_id, title, description, location, priority, is_anonymous)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $complaintId, $_SESSION['user_id'], $department_id,
            $title, $description, $location, $priority, $is_anonymous
        ]);
        $newId = $db->lastInsertId();

        // Handle file uploads
        if (!empty($uploadedFiles)) {
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
            $fileStmt = $db->prepare(
                'INSERT INTO complaint_files (complaint_id, file_name, file_path, file_type, file_size) VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($uploadedFiles as $i) {
                $originalName = $_FILES['evidence']['name'][$i];
                $ext  = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $safe = uniqid('ev_') . '.' . $ext;
                $dest = UPLOAD_DIR . $safe;
                if (move_uploaded_file($_FILES['evidence']['tmp_name'][$i], $dest)) {
                    $fileStmt->execute([
                        $newId, $originalName, 'assets/uploads/' . $safe,
                        $_FILES['evidence']['type'][$i],
                        $_FILES['evidence']['size'][$i]
                    ]);
                }
            }
        }

        // Create notification
        $notifStmt = $db->prepare(
            'INSERT INTO notifications (user_id, title, message, type, reference_id) VALUES (?, ?, ?, ?, ?)'
        );
        $notifStmt->execute([
            $_SESSION['user_id'],
            'Complaint Submitted',
            "Your complaint '{$title}' has been submitted with ID: {$complaintId}",
            'info',
            $newId
        ]);

        setFlash('success', "Complaint submitted successfully! Your tracking ID: <strong>{$complaintId}</strong>");
        redirect('my-complaints.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-gov-primary text-white rounded-top-4">
                        <h5 class="mb-0"><i class="bi bi-pencil-square"></i> File a New Complaint</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
                        </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row g-3">
                                <!-- Title -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Complaint Title *</label>
                                    <input type="text" name="title" class="form-control" placeholder="Brief title of your complaint" required>
                                </div>

                                <!-- Department -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Department *</label>
                                    <select name="department_id" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $d): ?>
                                        <option value="<?= $d['id'] ?>"><?= clean($d['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Priority -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Priority Level</label>
                                    <select name="priority" class="form-select">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                    </select>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Detailed Description *</label>
                                    <textarea name="description" class="form-control" rows="5" maxlength="2000"
                                              placeholder="Describe the issue in detail..." required></textarea>
                                </div>

                                <!-- Location -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Location</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" name="location" class="form-control"
                                               placeholder="Area, Street, City">
                                    </div>
                                </div>

                                <!-- File Upload -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Upload Evidence (Images/Videos)</label>
                                    <div class="file-upload-area" onclick="document.getElementById('complaintFiles').click()">
                                        <i class="bi bi-cloud-arrow-up fs-1 text-muted"></i>
                                        <p class="text-muted mb-0">Click to upload or drag files here</p>
                                        <small class="text-muted">Supported: JPG, PNG, GIF, MP4, PDF (Max 10 MB each)</small>
                                    </div>
                                    <input type="file" name="evidence[]" id="complaintFiles"
                                           class="d-none" multiple accept=".jpg,.jpeg,.png,.gif,.mp4,.webm,.pdf">
                                    <div id="filePreview" class="mt-2"></div>
                                </div>

                                <!-- Anonymous -->
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_anonymous" id="anonCheck">
                                        <label class="form-check-label" for="anonCheck">
                                            Submit anonymously <small class="text-muted">(your identity will be hidden from public view)</small>
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-gov-primary px-5">
                                        <i class="bi bi-send"></i> Submit Complaint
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
