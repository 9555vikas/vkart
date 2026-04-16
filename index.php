<?php
// =====================================================
// Homepage - Product Listing
// =====================================================

require_once 'includes/db.php';

$page_title = 'Home';
$base = APP_URL;

// Fetch all products
$query = "SELECT * FROM products ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container position-relative" style="z-index: 1;">
        <h1 class="hero-title fade-in-up">
            Welcome to <span class="text-gradient">Vkart</span>
        </h1>
        <p class="hero-subtitle fade-in-up delay-1">
            Your one-stop shop for tech gadgets. Browse our collection and find what you need.
            <em>Can you find all the hidden flags?</em>
        </p>
        <div class="fade-in-up delay-2">
            <a href="<?php echo $base; ?>/search.php" class="btn btn-primary-custom me-2">
                <i class="bi bi-search me-2"></i>Browse Products
            </a>
            <a href="<?php echo $base; ?>/scoreboard.php" class="btn btn-accent">
                <i class="bi bi-trophy me-2"></i>View Scoreboard
            </a>
        </div>

        <!-- CTF Stats -->
        <div class="row mt-5 fade-in-up delay-3">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">16</div>
                    <div class="stat-label">Hidden Flags</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">1,550</div>
                    <div class="stat-label">Total Points</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="stat-label">Difficulty Levels</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="container py-5">
    <div class="section-header">
        <h2>Featured Products</h2>
        <p>Check out our latest collection of tech gadgets</p>
    </div>

    <div class="row g-4">
        <?php
        $icons = ['💻', '🎧', '⌨️', '🖥️', '⌚', '🔊', '🔌', '📘', '🖱️', '💾'];
        $i = 0;
        while ($product = mysqli_fetch_assoc($result)):
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 fade-in-up delay-<?php echo ($i % 4) + 1; ?>">
            <div class="product-card">
                <div class="product-placeholder">
                    <?php echo $icons[$i % count($icons)]; ?>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="price-tag"><?php echo formatINR($product['price']); ?></span>
                        <div>
                            <a href="<?php echo $base; ?>/product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-light me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?php echo $base; ?>/cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn btn-add-cart btn-sm">
                                <i class="bi bi-cart-plus"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $i++; endwhile; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
