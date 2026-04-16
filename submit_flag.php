<?php
// =====================================================
// Flag Submission Page
// =====================================================

require_once 'includes/db.php';

$page_title = 'Submit Flag';
$base = APP_URL;

if (!isset($_SESSION['user_id'])) {
    header("Location: $base/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flag'])) {
    $submitted_flag = trim($_POST['flag']);

    $flag_query = "SELECT * FROM flags WHERE flag = '" . mysqli_real_escape_string($conn, $submitted_flag) . "'";
    $flag_result = mysqli_query($conn, $flag_query);

    if ($flag_result && mysqli_num_rows($flag_result) > 0) {
        $flag_data = mysqli_fetch_assoc($flag_result);

        $dup_query = "SELECT * FROM submissions WHERE user_id = $user_id AND flag_id = " . $flag_data['id'];
        $dup_result = mysqli_query($conn, $dup_query);

        if (mysqli_num_rows($dup_result) > 0) {
            $error = "You've already submitted this flag!";
        } else {
            $sub_query = "INSERT INTO submissions (user_id, flag_id, points) VALUES ($user_id, " . $flag_data['id'] . ", " . $flag_data['points'] . ")";
            if (mysqli_query($conn, $sub_query)) {
                $success = "🎉 Correct! You earned <strong>" . $flag_data['points'] . " points</strong> for: <strong>" . htmlspecialchars($flag_data['vulnerability']) . "</strong>";
                if ($flag_data['difficulty'] !== 'easy') {
                    $success .= "<br><br><a href='analysis_portal.php' class='btn btn-accent btn-sm mt-2'><i class='bi bi-cpu me-2'></i>Enter Analysis Portal</a>";
                }
            } else {
                $error = "Failed to record submission.";
            }
        }
    } else {
        $error = "Invalid flag. Try again!";
    }
}

$my_submissions = [];
$my_query = "SELECT s.*, f.flag, f.vulnerability, f.difficulty FROM submissions s JOIN flags f ON s.flag_id = f.id WHERE s.user_id = $user_id ORDER BY s.submitted_at DESC";
$my_result = mysqli_query($conn, $my_query);
while ($row = mysqli_fetch_assoc($my_result)) {
    $my_submissions[] = $row;
}

$total_user_points = 0;
foreach ($my_submissions as $s) $total_user_points += $s['points'];

$r = mysqli_query($conn, "SELECT SUM(points) as p FROM flags");
$total_possible = mysqli_fetch_assoc($r)['p'];

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="section-header">
        <h2><i class="bi bi-flag me-2"></i>Submit Flag</h2>
        <p>Found a vulnerability? Submit the flag to earn points!</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="stat-card mb-4 text-center">
                <div class="row">
                    <div class="col-4"><div class="stat-number"><?php echo count($my_submissions); ?></div><div class="stat-label">Flags Found</div></div>
                    <div class="col-4"><div class="stat-number"><?php echo $total_user_points; ?></div><div class="stat-label">Your Points</div></div>
                    <div class="col-4"><div class="stat-number"><?php echo $total_possible; ?></div><div class="stat-label">Total Possible</div></div>
                </div>
            </div>

            <div class="profile-card mb-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Enter Flag</label>
                        <input type="text" name="flag" class="form-control flag-input" placeholder="FLAG{...}" required autocomplete="off">
                        <small class="text-muted">Format: FLAG{flag_text_here}</small>
                    </div>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-send me-2"></i>Submit Flag
                    </button>
                </form>
            </div>

            <?php if (count($my_submissions) > 0): ?>
                <div class="profile-card">
                    <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2"></i>Your Submissions</h5>
                    <div class="scoreboard-table">
                        <table class="table">
                            <thead><tr><th>Vulnerability</th><th>Difficulty</th><th>Points</th><th>Time</th></tr></thead>
                            <tbody>
                                <?php foreach ($my_submissions as $sub): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sub['vulnerability']); ?></td>
                                    <td><span class="badge-<?php echo $sub['difficulty']; ?>"><?php echo ucfirst($sub['difficulty']); ?></span></td>
                                    <td><strong style="color: var(--accent);">+<?php echo $sub['points']; ?></strong></td>
                                    <td class="text-muted small"><?php echo date('M d, H:i', strtotime($sub['submitted_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
