<?php
// =====================================================
// Admin Dashboard
// VULNERABILITY: Hidden admin page - not linked from main navigation
// VULNERABILITY: Privilege escalation - weak role check
// =====================================================

require_once '../includes/db.php';

$page_title = 'Admin Panel';

// VULNERABILITY: Weak authentication check
// Only checks session role, which can be manipulated via privilege escalation
// Also accepts a 'role' cookie as fallback (insecure)
$is_admin = false;
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $is_admin = true;
} elseif (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin') {
    // VULNERABILITY: Cookie-based role check can be spoofed
    $is_admin = true;
}

// Count stats
$total_users = 0;
$total_products = 0;
$total_submissions = 0;
$total_reviews = 0;

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
if ($r) $total_users = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
if ($r) $total_products = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM submissions");
if ($r) $total_submissions = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM reviews");
if ($r) $total_reviews = mysqli_fetch_assoc($r)['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Vkart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo APP_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- VULNERABILITY: Admin page flag hidden in HTML comment -->
    <!-- Admin Panel Access Granted - FLAG{hidden_admin_panel_found} -->
    <!-- Internal Note: Default admin credentials are admin/admin123 -->

    <nav class="navbar navbar-dark" style="background: rgba(15,15,26,0.98); border-bottom: 1px solid var(--card-border);">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>/admin/">
                <i class="bi bi-gear me-2"></i>Vkart Admin
            </a>
            <div>
                <a href="<?php echo APP_URL; ?>/" class="btn btn-outline-light btn-sm me-2">
                    <i class="bi bi-house me-1"></i>Main Site
                </a>
                <a href="<?php echo APP_URL; ?>/logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 admin-sidebar">
                <nav class="nav flex-column mt-3">
                    <a class="nav-link active" href="<?php echo APP_URL; ?>/admin/">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/products.php">
                        <i class="bi bi-box-seam me-2"></i>Products
                    </a>
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/users.php">
                        <i class="bi bi-people me-2"></i>Users
                    </a>
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/upload.php">
                        <i class="bi bi-cloud-upload me-2"></i>File Upload
                    </a>
                    <a class="nav-link" href="<?php echo APP_URL; ?>/admin/command.php">
                        <i class="bi bi-terminal me-2"></i>Diagnostics
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 py-4 px-4">
                <?php if (!$is_admin): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-shield-exclamation me-2"></i>
                        <strong>Access Denied!</strong> You need admin privileges to access this panel.
                        <br><small class="text-muted">Hint: Can you find a way to become an admin? Check the profile page...</small>
                    </div>
                <?php else: ?>
                    <h3 class="fw-bold mb-4">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard Overview
                    </h3>

                    <!-- Stats -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $total_users; ?></div>
                                <div class="stat-label"><i class="bi bi-people me-1"></i>Total Users</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $total_products; ?></div>
                                <div class="stat-label"><i class="bi bi-box-seam me-1"></i>Products</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $total_submissions; ?></div>
                                <div class="stat-label"><i class="bi bi-flag me-1"></i>Flag Submissions</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $total_reviews; ?></div>
                                <div class="stat-label"><i class="bi bi-chat-dots me-1"></i>Reviews</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <h5 class="fw-bold mb-3">Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="<?php echo APP_URL; ?>/admin/products.php" class="text-decoration-none">
                                <div class="stat-card text-center">
                                    <i class="bi bi-plus-circle" style="font-size: 2rem; color: var(--success);"></i>
                                    <p class="mt-2 mb-0">Manage Products</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?php echo APP_URL; ?>/admin/users.php" class="text-decoration-none">
                                <div class="stat-card text-center">
                                    <i class="bi bi-people-fill" style="font-size: 2rem; color: var(--accent);"></i>
                                    <p class="mt-2 mb-0">View Users</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?php echo APP_URL; ?>/admin/command.php" class="text-decoration-none">
                                <div class="stat-card text-center">
                                    <i class="bi bi-terminal" style="font-size: 2rem; color: var(--warning);"></i>
                                    <p class="mt-2 mb-0">Server Diagnostics</p>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
