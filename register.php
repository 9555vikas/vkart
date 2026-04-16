<?php
// =====================================================
// Registration Page
// VULNERABILITY: Weak password storage (plain text)
// =====================================================

require_once 'includes/db.php';

$page_title = 'Register';
$base = APP_URL;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // VULNERABILITY: Plain text password storage
    $check_query = "SELECT * FROM users WHERE username='$username'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Username already exists!";
    } else {
        $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'user')";
        if (mysqli_query($conn, $query)) {
            $success = "Registration successful! You can now <a href='$base/login.php'>login</a>.";
            $success .= "<br><small class='text-muted'>Your password has been stored securely... or has it?</small>";
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <div class="auth-container fade-in-up">
        <div class="text-center mb-4">
            <i class="bi bi-person-plus" style="font-size: 3rem; color: var(--accent);"></i>
        </div>
        <h2>Create Account</h2>
        <p class="auth-subtitle">Join Vkart and start shopping</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Choose a password" required>
            </div>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="text-muted small">Already have an account? <a href="<?php echo $base; ?>/login.php">Sign in</a></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
