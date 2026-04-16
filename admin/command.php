<?php
// =====================================================
// Admin - Server Diagnostics (Command Injection)
// VULNERABILITY: Command Injection - User input passed to shell_exec()
// =====================================================

require_once '../includes/db.php';

// VULNERABILITY: Weak role check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'admin') {
        header("Location: /admin/");
        exit;
    }
}

$output = '';
$cmd_flag = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['target'])) {
    $target = $_POST['target'];  // VULN: No sanitization

    // VULNERABILITY: Command Injection
    // The user input is directly passed to shell_exec()
    // An attacker can inject commands using: ; ls -la or | cat /etc/passwd
    // Example: 127.0.0.1; cat /etc/passwd
    // Example: 127.0.0.1 && whoami
    // Example: 127.0.0.1 | id

    $command = "ping -c 4 " . $target;  // Linux
    // For Windows compatibility:
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $command = "ping -n 4 " . $target;
    }

    // VULNERABILITY: Direct execution of user-controlled command
    $output = shell_exec($command);

    // Check for command injection (for flag purposes)
    if (preg_match('/[;&|`$]/', $target)) {
        $cmd_flag = 'FLAG{command_injection_executed}';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Diagnostics | Admin</title>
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
        <h3 class="fw-bold mb-4"><i class="bi bi-terminal me-2"></i>Server Diagnostics</h3>

        <div class="row">
            <div class="col-md-8">
                <div class="profile-card">
                    <h5 class="fw-bold mb-3">Network Diagnostic Tool</h5>
                    <p class="text-muted small">
                        Enter a hostname or IP address to run a ping test.
                    </p>

                    <!-- VULNERABILITY: Command injection via target field -->
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Target Host</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent" style="border-color: var(--card-border); color: var(--text-muted);">
                                    <i class="bi bi-hdd-network"></i>
                                </span>
                                <!-- VULNERABILITY: Input passed directly to shell_exec() -->
                                <input type="text" name="target" class="form-control"
                                       placeholder="e.g., 127.0.0.1 or google.com"
                                       value="<?php echo isset($_POST['target']) ? htmlspecialchars($_POST['target']) : ''; ?>"
                                       required>
                            </div>
                            <small class="text-muted">
                                <!-- Hint for attackers -->
                                The command executed: <code>ping -c 4 [your input]</code>
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary-custom" style="width: auto;">
                            <i class="bi bi-play-circle me-2"></i>Run Diagnostic
                        </button>
                    </form>

                    <?php if ($cmd_flag): ?>
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-flag me-2"></i>Command injection detected! Flag: <code><?php echo $cmd_flag; ?></code>
                        </div>
                    <?php endif; ?>

                    <?php if ($output): ?>
                        <div class="mt-4">
                            <h6 class="fw-bold">Output:</h6>
                            <pre class="p-3" style="background: var(--dark-bg); border: 1px solid var(--card-border); border-radius: 10px; color: var(--accent); max-height: 400px; overflow-y: auto; font-size: 0.85rem;"><?php echo htmlspecialchars($output); ?></pre>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="profile-card">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>System Info</h5>
                    <div class="mb-2">
                        <small class="text-muted">PHP Version:</small><br>
                        <code><?php echo phpversion(); ?></code>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Server OS:</small><br>
                        <code><?php echo php_uname(); ?></code>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Server Software:</small><br>
                        <code><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></code>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Document Root:</small><br>
                        <code><?php echo $_SERVER['DOCUMENT_ROOT']; ?></code>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
