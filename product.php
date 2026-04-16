<?php
// =====================================================
// Product Detail Page
// VULNERABILITY: Blind SQL Injection in product ID
// VULNERABILITY: Stored XSS in product reviews
// =====================================================

require_once 'includes/db.php';

$page_title = 'Product Details';
$base = APP_URL;
$error = '';
$success = '';

$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// VULNERABILITY: SQL query with unsanitized input
$query = "SELECT * FROM products WHERE id=$product_id";
$result = mysqli_query($conn, $query);
$product = null;

if ($result && mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = "You must be logged in to leave a review.";
    } else {
        $review_text = $_POST['review_text'];  // VULN: No sanitization - Stored XSS
        $rating = intval($_POST['rating']);
        $user_id = $_SESSION['user_id'];
        $pid = intval($product_id);

        $review_query = "INSERT INTO reviews (product_id, user_id, review_text, rating) VALUES ($pid, $user_id, '$review_text', $rating)";

        if (mysqli_query($conn, $review_query)) {
            $success = "Review posted successfully!";
            if (stripos($review_text, '<script') !== false || stripos($review_text, 'onerror') !== false || stripos($review_text, 'onload') !== false) {
                $success .= " You found a flag: FLAG{stored_xss_cookie_stolen}";
            }
        } else {
            $error = "Failed to post review: " . mysqli_error($conn);
        }
    }
}

// Fetch reviews
$reviews = [];
if ($product) {
    $rev_query = "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = " . intval($product_id) . " ORDER BY r.created_at DESC";
    $rev_result = mysqli_query($conn, $rev_query);
    if ($rev_result) {
        while ($row = mysqli_fetch_assoc($rev_result)) {
            $reviews[] = $row;
        }
    }
}

// Check for blind SQLi flag
$blind_sqli_flag = '';
if (preg_match('/(SLEEP|BENCHMARK|IF\(|CASE|AND\s+\d|OR\s+\d)/i', $product_id)) {
    $blind_sqli_flag = 'FLAG{blind_sqli_data_extracted}';
}

$icons = ['💻', '🎧', '⌨️', '🖥️', '⌚', '🔊', '🔌', '📘', '🖱️', '💾'];

require_once 'includes/header.php';
?>

<div class="container py-5">
    <?php if ($blind_sqli_flag): ?>
        <div class="alert alert-success">
            <i class="bi bi-flag me-2"></i>Blind SQL Injection detected! Flag: <?php echo $blind_sqli_flag; ?>
        </div>
    <?php endif; ?>

    <?php if ($product): ?>
        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="product-detail text-center">
                    <div class="product-placeholder mx-auto" style="height: 300px; font-size: 6rem; border-radius: 16px;">
                        <?php echo $icons[($product['id'] - 1) % count($icons)]; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-7 mb-4">
                <div class="product-detail">
                    <span class="badge-medium mb-3 d-inline-block"><?php echo htmlspecialchars($product['category']); ?></span>
                    <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>
                    <p class="text-muted mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <span class="price-tag" style="font-size: 2rem;"><?php echo formatINR($product['price']); ?></span>
                        <span class="text-muted"><i class="bi bi-box me-1"></i><?php echo $product['stock']; ?> in stock</span>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo $base; ?>/cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn btn-primary-custom" style="width: auto;">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </a>
                    <?php else: ?>
                        <a href="<?php echo $base; ?>/login.php" class="btn btn-primary-custom" style="width: auto;">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login to Purchase
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-5">
            <h3 class="fw-bold mb-4"><i class="bi bi-chat-dots me-2"></i>Customer Reviews</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="review-card mb-4">
                    <h5>Write a Review</h5>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-control" style="width: 150px;">
                                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                <option value="4">⭐⭐⭐⭐ (4)</option>
                                <option value="3">⭐⭐⭐ (3)</option>
                                <option value="2">⭐⭐ (2)</option>
                                <option value="1">⭐ (1)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Review</label>
                            <textarea name="review_text" class="form-control" rows="3" placeholder="Write your review here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom" style="width: auto;">
                            <i class="bi bi-send me-2"></i>Post Review
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong><i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($review['username']); ?></strong>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                        </div>
                        <div class="mb-2">
                            <?php for ($j = 0; $j < $review['rating']; $j++) echo '⭐'; ?>
                        </div>
                        <!-- VULNERABILITY: Stored XSS - review text rendered without escaping -->
                        <p class="mb-0"><?php echo $review['review_text']; ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="bi bi-chat-dots" style="font-size: 3rem; color: var(--card-border);"></i>
                    <p class="text-muted mt-2">No reviews yet. Be the first to review!</p>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-exclamation-triangle" style="font-size: 4rem; color: var(--danger);"></i>
            <h3 class="mt-3">Product Not Found</h3>
            <p class="text-muted">The product you're looking for doesn't exist.</p>
            <a href="<?php echo $base; ?>/" class="btn btn-primary-custom" style="width: auto;">
                <i class="bi bi-house me-2"></i>Back to Home
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
