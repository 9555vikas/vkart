<?php
// =====================================================
// Checkout Page
// =====================================================

require_once 'includes/db.php';

$page_title = 'Checkout';
$base = APP_URL;

if (!isset($_SESSION['user_id'])) {
    header("Location: $base/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_placed = false;

$query = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $query);
$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && count($cart_items) > 0) {
    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
    $order_placed = true;
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <?php if ($order_placed): ?>
        <div class="text-center py-5 fade-in-up">
            <i class="bi bi-check-circle" style="font-size: 5rem; color: var(--success);"></i>
            <h2 class="mt-3 fw-bold">Order Placed!</h2>
            <p class="text-muted">Thank you for your purchase. Your order has been confirmed.</p>
            <p class="text-muted small">Order ID: #<?php echo rand(10000, 99999); ?></p>
            <a href="<?php echo $base; ?>/" class="btn btn-primary-custom mt-3" style="width: auto;">
                <i class="bi bi-house me-2"></i>Continue Shopping
            </a>
        </div>
    <?php elseif (count($cart_items) > 0): ?>
        <div class="section-header">
            <h2><i class="bi bi-credit-card me-2"></i>Checkout</h2>
            <p>Complete your order</p>
        </div>
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="profile-card">
                    <h5 class="fw-bold mb-3">Shipping Information</h5>
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" placeholder="John" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" placeholder="Doe" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" placeholder="123 Main Street" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" placeholder="City" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" placeholder="ST" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">ZIP</label>
                                <input type="text" class="form-control" placeholder="12345" required>
                            </div>
                        </div>
                        <div class="divider"></div>
                        <h5 class="fw-bold mb-3">Payment (Demo)</h5>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>This is a demo checkout. No real payment is processed.
                        </div>
                        <button type="submit" class="btn btn-primary-custom mt-3">
                            <i class="bi bi-lock me-2"></i>Place Order - <?php echo formatINR($total); ?>
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="cart-summary">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small"><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span class="small"><?php echo formatINR($item['subtotal']); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="divider"></div>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <span class="price-tag"><?php echo formatINR($total); ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: var(--card-border);"></i>
            <h4 class="mt-3 text-muted">Your cart is empty</h4>
            <a href="<?php echo $base; ?>/" class="btn btn-primary-custom mt-3" style="width: auto;">
                <i class="bi bi-shop me-2"></i>Start Shopping
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
