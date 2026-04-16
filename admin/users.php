<?php
// =====================================================
// Admin - View Users
// VULNERABILITY: Shows plain text passwords
// =====================================================

require_once '../includes/db.php';

// VULNERABILITY: Weak role check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'admin') {
        header("Location: /admin/");
        exit;
    }
}

// Fetch all users
$users = [];
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id");
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users | Admin</title>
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
        <h3 class="fw-bold mb-4"><i class="bi bi-people me-2"></i>Registered Users</h3>

        <!-- VULNERABILITY: Passwords displayed in plain text -->
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Security Notice:</strong> Passwords are stored and displayed in plain text.
            <br>Flag: <code>FLAG{plaintext_passwords_exposed}</code>
        </div>

        <div class="scoreboard-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td>
                            <i class="bi bi-person-circle me-1"></i>
                            <?php echo htmlspecialchars($user['username']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <!-- VULNERABILITY: Plain text password displayed -->
                        <td>
                            <code class="text-danger"><?php echo htmlspecialchars($user['password']); ?></code>
                        </td>
                        <td>
                            <span class="badge-<?php echo $user['role'] === 'admin' ? 'hard' : 'easy'; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
