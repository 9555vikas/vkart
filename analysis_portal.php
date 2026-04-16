<?php
// =====================================================
// Analysis Portal (Locked Stage)
// This page is only accessible after submitting a valid flag
// =====================================================

require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$is_unlocked = false;

// Check if user has found any Medium or Hard flags
$check_query = "SELECT COUNT(*) as count FROM submissions s 
                JOIN flags f ON s.flag_id = f.id 
                WHERE s.user_id = $user_id AND f.difficulty IN ('medium', 'hard')";
$check_result = mysqli_query($conn, $check_query);
$check_data = mysqli_fetch_assoc($check_result);

if ($check_data['count'] > 0) {
    $is_unlocked = true;
}

$page_title = 'Analysis Portal';
require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="section-header">
        <h2><i class="bi bi-cpu-fill me-2"></i>Analysis Portal</h2>
        <p>Advanced security diagnostics and system insights</p>
    </div>

    <?php if ($is_unlocked): ?>
        <div class="row g-4">
            <!-- Sidebar / Stats -->
            <div class="col-lg-4">
                <div class="profile-card mb-4 fade-in-up">
                    <h5 class="fw-bold mb-3"><i class="bi bi-shield-check me-2 text-success"></i>Stage 1 Status</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Authentication Bypass</span>
                        <span class="text-success"><i class="bi bi-check-circle"></i></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Data Extraction</span>
                        <span class="text-success"><i class="bi bi-check-circle"></i></span>
                    </div>
                    <div class="divider"></div>
                    <p class="small text-muted mb-0">You have successfully breached Phase 1. Access to deeper system logs is now granted.</p>
                </div>

                <div class="stat-card fade-in-up delay-1">
                    <div class="stat-number text-gradient">2.0</div>
                    <div class="stat-label">Security Protocol Version</div>
                </div>
            </div>

            <!-- Main Log Content -->
            <div class="col-lg-8">
                <div class="profile-card mb-4 fade-in-up delay-1">
                    <h5 class="fw-bold mb-4"><i class="bi bi-terminal me-2"></i>Decrypted System Logs</h5>
                    
                    <div class="log-container p-3 rounded" style="background: rgba(0,0,0,0.3); border: 1px solid var(--card-border); font-family: 'Courier New', monospace; font-size: 0.85rem;">
                        <div class="text-success mb-1">[INFO] System kernel initialized...</div>
                        <div class="text-success mb-1">[INFO] Database connection established.</div>
                        <div class="text-warning mb-1">[WARN] Unauthorized access attempt detected on /admin/command.php</div>
                        <div class="text-success mb-1">[INFO] Encryption layer: AES-256 enabled.</div>
                        <div class="text-danger mb-1">[ALERT] Root user password found in plaintext in /includes/config.php</div>
                        <div class="text-info mb-1">[HINT] Check the robots.txt file for hidden upload directories.</div>
                        <div class="text-success mt-3">> Waiting for next command...</div>
                    </div>
                </div>

                <div class="profile-card fade-in-up delay-2" style="border-left: 4px solid var(--accent);">
                    <h5 class="fw-bold mb-3">Your Next Challenge</h5>
                    <p>The administrator has left a backdoor in the system diagnostics tool. Find the administrative credentials and escalate your privileges to gain full server control.</p>
                    <div class="alert alert-info py-2">
                        <i class="bi bi-lightbulb me-2"></i><strong>Mission:</strong> Navigate to the hidden admin panel and execute a reverse shell or read the <code>/etc/shadow</code> (simulated) equivalent.
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-lock-fill" style="font-size: 5rem; color: var(--danger); opacity: 0.5;"></i>
            </div>
            <h3 class="fw-bold">Portal Locked</h3>
            <p class="text-muted mx-auto" style="max-width: 500px;">
                The Analysis Portal is only accessible to teams who have successfully completed the <strong>Identification & Exploitation</strong> phase by finding at least one <strong>Medium</strong> or <strong>Hard</strong> difficulty flag.
            </p>
            <div class="mt-4">
                <a href="submit_flag.php" class="btn btn-primary-custom" style="width: auto;">
                    <i class="bi bi-flag me-2"></i>Go Submit Flags
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
