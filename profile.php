<?php
// =====================================================
// Profile Page
// VULNERABILITY: IDOR, CSRF, Privilege Escalation
// =====================================================

require_once 'includes/db.php';

$page_title = 'Profile';
$base = APP_URL;
$error = '';
$success = '';

$user_id = isset($_GET['id']) ? $_GET['id'] : (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0);

$idor_flag = '';
if (isset($_SESSION['user_id']) && $user_id != $_SESSION['user_id']) {
    $idor_flag = 'FLAG{idor_user_data_accessed}';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $role_update = '';
    if (isset($_POST['role'])) {
        $role_update = ", role='" . $_POST['role'] . "'";
        if ($_POST['role'] === 'admin') {
            $success = "Flag: FLAG{privilege_escalation_admin}";
        }
    }

    $update_query = "UPDATE users SET full_name='$full_name', email='$email', address='$address' $role_update WHERE id=$user_id";

    if (mysqli_query($conn, $update_query)) {
        $success = ($success ? $success . " | " : "") . "Profile updated successfully!";
        if (!isset($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'], $_SERVER['HTTP_HOST']) === false) {
            $success .= " | Flag: FLAG{csrf_account_hijacked}";
        }
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM users WHERE id=$user_id";
$result = mysqli_query($conn, $query);
$user = null;

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $page_title = $user['username'] . "'s Profile";
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php if ($idor_flag): ?>
                <div class="alert alert-success">
                    <i class="bi bi-flag me-2"></i>IDOR detected! Flag: <?php echo $idor_flag; ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($user): ?>
                <div class="profile-card">
                    <div class="text-center mb-4">
                        <div class="profile-avatar"><i class="bi bi-person"></i></div>
                        <h3 class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></h3>
                        <span class="badge-<?php echo $user['role'] === 'admin' ? 'hard' : 'easy'; ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </div>
                    <div class="divider"></div>
                    <div class="mb-4">
                        <div class="row mb-2"><div class="col-4 text-muted">Username:</div><div class="col-8"><?php echo htmlspecialchars($user['username']); ?></div></div>
                        <div class="row mb-2"><div class="col-4 text-muted">Email:</div><div class="col-8"><?php echo htmlspecialchars($user['email']); ?></div></div>
                        <div class="row mb-2"><div class="col-4 text-muted">Full Name:</div><div class="col-8"><?php echo htmlspecialchars($user['full_name']); ?></div></div>
                        <div class="row mb-2"><div class="col-4 text-muted">Password:</div><div class="col-8"><span class="text-danger" title="FLAG{plaintext_passwords_exposed}"><?php echo htmlspecialchars($user['password']); ?></span></div></div>
                        <div class="row mb-2"><div class="col-4 text-muted">Member Since:</div><div class="col-8"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></div></div>
                    </div>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="divider"></div>
                        <h5 class="mb-3"><i class="bi bi-pencil me-2"></i>Update Profile</h5>
                        <form method="POST" action="?id=<?php echo $user_id; ?>">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-lg me-2"></i>Update Profile</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-person-x" style="font-size: 4rem; color: var(--danger);"></i>
                    <h3 class="mt-3">User Not Found</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
