<?php
// =====================================================
// Search Page
// VULNERABILITY: SQL Injection in search query
// VULNERABILITY: Reflected XSS - search term echoed without escaping
// =====================================================

require_once 'includes/db.php';

$page_title = 'Search';
$base = APP_URL;
$search_term = '';
$results = [];

if (isset($_GET['q'])) {
    $search_term = $_GET['q'];

    // VULNERABILITY: SQL Injection
    $query = "SELECT * FROM products WHERE name LIKE '%$search_term%' OR description LIKE '%$search_term%'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $results[] = $row;
        }
    }

    if (stripos($search_term, 'UNION') !== false || stripos($search_term, 'SELECT') !== false) {
        $_SESSION['search_flag'] = 'FLAG{search_sqli_data_leaked}';
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="section-header">
        <h2><i class="bi bi-search me-2"></i>Search Products</h2>
        <p>Find what you're looking for</p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <form action="" method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control form-control-lg"
                       placeholder="Search for products..."
                       value="<?php echo $search_term; // VULN: Reflected XSS ?>">
                <button type="submit" class="btn btn-primary-custom" style="width: auto; padding: 0.5rem 2rem;">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    <?php if ($search_term): ?>
        <!-- VULNERABILITY: Reflected XSS -->
        <div class="mb-4">
            <p class="text-muted">
                Search results for: <strong><?php echo $search_term; // VULN: Reflected XSS ?></strong>
                (<?php echo count($results); ?> found)
            </p>
        </div>

        <?php if (isset($_SESSION['search_flag'])): ?>
            <div class="alert alert-success">
                <i class="bi bi-flag me-2"></i>SQL Injection detected! Flag: <?php echo $_SESSION['search_flag']; ?>
            </div>
            <?php unset($_SESSION['search_flag']); ?>
        <?php endif; ?>

        <?php if (count($results) > 0): ?>
            <div class="row g-4">
                <?php
                $icons = ['💻', '🎧', '⌨️', '🖥️', '⌚', '🔊', '🔌', '📘', '🖱️', '💾'];
                foreach ($results as $i => $product):
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card">
                        <div class="product-placeholder">
                            <?php echo isset($product['image']) ? $icons[$i % count($icons)] : '📦'; ?>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo isset($product['name']) ? $product['name'] : 'Unknown'; ?></h5>
                            <p class="card-text"><?php echo isset($product['description']) ? $product['description'] : ''; ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="price-tag"><?php echo isset($product['price']) ? formatINR($product['price']) : '₹0'; ?></span>
                                <?php if (isset($product['id'])): ?>
                                <a href="<?php echo $base; ?>/product.php?id=<?php echo $product['id']; ?>" class="btn btn-add-cart btn-sm">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-search" style="font-size: 4rem; color: var(--card-border);"></i>
                <h4 class="mt-3 text-muted">No products found</h4>
                <p class="text-muted">Try a different search term</p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-bag-heart" style="font-size: 4rem; color: var(--primary);"></i>
            <h4 class="mt-3">Start Searching</h4>
            <p class="text-muted">Enter a keyword to find products</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
