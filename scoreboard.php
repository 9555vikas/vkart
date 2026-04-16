<?php
// =====================================================
// Scoreboard / Leaderboard
// =====================================================

require_once 'includes/db.php';

$page_title = 'Scoreboard';
$base = APP_URL;

$query = "SELECT u.username, SUM(s.points) as total_points, COUNT(s.id) as flags_found
          FROM submissions s JOIN users u ON s.user_id = u.id
          GROUP BY s.user_id ORDER BY total_points DESC, flags_found DESC";
$result = mysqli_query($conn, $query);

$leaderboard = [];
while ($row = mysqli_fetch_assoc($result)) {
    $leaderboard[] = $row;
}

$total_flags = 0; $total_points = 0;
$r = mysqli_query($conn, "SELECT COUNT(*) as c, SUM(points) as p FROM flags");
if ($r) { $finfo = mysqli_fetch_assoc($r); $total_flags = $finfo['c']; $total_points = $finfo['p']; }

$easy_count = $medium_count = $hard_count = 0;
$r = mysqli_query($conn, "SELECT difficulty, COUNT(*) as c FROM flags GROUP BY difficulty");
if ($r) {
    while ($row = mysqli_fetch_assoc($r)) {
        switch ($row['difficulty']) {
            case 'easy': $easy_count = $row['c']; break;
            case 'medium': $medium_count = $row['c']; break;
            case 'hard': $hard_count = $row['c']; break;
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="section-header">
        <h2><i class="bi bi-trophy me-2"></i>CTF Scoreboard</h2>
        <p>Can you reach the top of the leaderboard?</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3"><div class="stat-card text-center"><div class="stat-number"><?php echo $total_flags; ?></div><div class="stat-label">Total Flags</div></div></div>
        <div class="col-md-3"><div class="stat-card text-center"><div class="stat-number"><?php echo $total_points; ?></div><div class="stat-label">Max Points</div></div></div>
        <div class="col-md-2"><div class="stat-card text-center"><span class="badge-easy"><?php echo $easy_count; ?> Easy</span><div class="stat-label mt-2">50 pts</div></div></div>
        <div class="col-md-2"><div class="stat-card text-center"><span class="badge-medium"><?php echo $medium_count; ?> Medium</span><div class="stat-label mt-2">100 pts</div></div></div>
        <div class="col-md-2"><div class="stat-card text-center"><span class="badge-hard"><?php echo $hard_count; ?> Hard</span><div class="stat-label mt-2">200 pts</div></div></div>
    </div>

    <?php if (count($leaderboard) > 0): ?>
        <div class="scoreboard-table fade-in-up">
            <table class="table">
                <thead><tr><th style="width:80px;">Rank</th><th>Player</th><th>Flags Found</th><th>Total Points</th></tr></thead>
                <tbody>
                    <?php foreach ($leaderboard as $i => $player): ?>
                    <tr>
                        <td>
                            <?php $rank = $i + 1; $rank_class = $rank <= 3 ? "rank-$rank" : 'rank-default'; ?>
                            <span class="rank-badge <?php echo $rank_class; ?>">
                                <?php if ($rank === 1) echo '🥇'; elseif ($rank === 2) echo '🥈'; elseif ($rank === 3) echo '🥉'; else echo $rank; ?>
                            </span>
                        </td>
                        <td><strong><i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($player['username']); ?></strong></td>
                        <td><span class="badge-easy"><?php echo $player['flags_found']; ?> / <?php echo $total_flags; ?></span></td>
                        <td><strong style="color: var(--accent);"><?php echo $player['total_points']; ?></strong> <small class="text-muted">/ <?php echo $total_points; ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-trophy" style="font-size: 4rem; color: var(--card-border);"></i>
            <h4 class="mt-3 text-muted">No submissions yet</h4>
            <p class="text-muted">Be the first to find a flag!</p>
            <a href="<?php echo $base; ?>/submit_flag.php" class="btn btn-primary-custom" style="width: auto;">
                <i class="bi bi-flag me-2"></i>Submit a Flag
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
