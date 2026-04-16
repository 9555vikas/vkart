<?php
// =====================================================
// Admin - File Upload
// VULNERABILITY: No file type validation
// Allows uploading PHP shells (and any other file type)
// =====================================================

require_once '../includes/db.php';

// VULNERABILITY: Weak role check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'admin') {
        header("Location: /admin/");
        exit;
    }
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload_file'])) {
    $file = $_FILES['upload_file'];

    // VULNERABILITY: No file type validation!
    // The application does NOT check file extensions or MIME types
    // An attacker can upload a PHP web shell (e.g., shell.php)
    // and then access it via /uploads/shell.php to execute commands

    $upload_dir = __DIR__ . '/../uploads/';

    // Create uploads directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $filename = $file['name'];  // VULN: Original filename used, no sanitization
    $target = $upload_dir . $filename;

    // VULNERABILITY: No checks performed:
    // - No file extension check
    // - No MIME type check
    // - No file content validation
    // - No filename sanitization
    if (move_uploaded_file($file['tmp_name'], $target)) {
        $success = "File uploaded successfully: <a href='/uploads/$filename' target='_blank'>$filename</a>";

        // Check if PHP file was uploaded (for flag purposes)
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($ext === 'php' || $ext === 'phtml' || $ext === 'php5') {
            $success .= "<br><br><div class='alert alert-success'><i class='bi bi-flag me-2'></i>PHP file uploaded! Flag: <code>FLAG{file_upload_shell_uploaded}</code></div>";
        }
    } else {
        $error = "Upload failed. Please try again.";
    }
}

// List uploaded files
$uploaded_files = [];
$upload_dir = __DIR__ . '/../uploads/';
if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    foreach ($files as $f) {
        if ($f !== '.' && $f !== '..' && $f !== '.htaccess') {
            $uploaded_files[] = $f;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo APP_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark" style="background: rgba(15,15,26,0.98); border-bottom: 1px solid var(--card-border);">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>/admin/"><i class="bi bi-gear me-2"></i>Vkart Admin</a>
            <a href="<?php echo APP_URL; ?>/admin/" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
    </nav>

    <div class="container py-4">
        <h3 class="fw-bold mb-4"><i class="bi bi-cloud-upload me-2"></i>File Upload</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="profile-card">
                    <h5 class="fw-bold mb-3">Upload File</h5>
                    <p class="text-muted small">Upload product images or other files.</p>
                    <!-- VULNERABILITY: No file type restriction in form or backend -->
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Select File</label>
                            <input type="file" name="upload_file" class="form-control" required>
                            <!-- VULN: No accept attribute to restrict file types -->
                        </div>
                        <button type="submit" class="btn btn-primary-custom" style="width: auto;">
                            <i class="bi bi-upload me-2"></i>Upload File
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="profile-card">
                    <h5 class="fw-bold mb-3">Uploaded Files</h5>
                    <?php if (count($uploaded_files) > 0): ?>
                        <div class="list-group">
                            <?php foreach ($uploaded_files as $f): ?>
                                <a href="/uploads/<?php echo $f; ?>" target="_blank"
                                   class="list-group-item list-group-item-action"
                                   style="background: transparent; border-color: var(--card-border); color: var(--text-primary);">
                                    <i class="bi bi-file-earmark me-2"></i><?php echo htmlspecialchars($f); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No files uploaded yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
