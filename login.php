<?php
// =====================================================
// Login Page
// VULNERABILITY: SQL Injection - User input directly concatenated into SQL query
// VULNERABILITY: Broken Authentication - Login bypass via SQLi
// =====================================================

require_once 'includes/db.php';

$page_title = 'Login';
$base = APP_URL;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];  // VULN: No sanitization
    $password = $_POST['password'];  // VULN: No sanitization

    // VULNERABILITY: SQL Injection
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if (strpos($username, "'") !== false || strpos($username, "OR") !== false || strpos($username, "or") !== false) {
            $success = "Login successful! You found a flag: FLAG{sql_injection_login_bypassed}";
            if (stripos($username, "1=1") !== false || stripos($username, "true") !== false) {
                $success .= " | Bonus Flag: FLAG{broken_auth_login_bypass}";
            }
        }

        if (empty($success)) {
            header("Location: $base/");
            exit;
        }
    } else {
        $error = "Invalid username or password. MySQL Error: " . mysqli_error($conn);
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <div class="auth-container fade-in-up">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock" style="font-size: 3rem; color: var(--primary);"></i>
        </div>
        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Sign in to your Vkart account</p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0" style="border-color: var(--card-border); color: var(--text-muted);">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" id="username" name="username"
                           placeholder="Enter your username" required
                           value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0" style="border-color: var(--card-border); color: var(--text-muted);">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" class="form-control border-start-0" id="password" name="password"
                           placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="text-muted small">Don't have an account? <a href="<?php echo $base; ?>/register.php">Create one</a></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
