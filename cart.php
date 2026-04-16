<?php
// =====================================================
// Shopping Cart Page
// =====================================================

require_once 'includes/db.php';

$page_title = 'Shopping Cart';
$base = APP_URL;

if (!isset($_SESSION['user_id'])) {
    header("Location: $base/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle cart actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'add' && isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
        $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND product_id=$product_id");
        } else {
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
        }
        header("Location: $base/cart.php?msg=added");
        exit;
    }

    if ($action === 'remove' && isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
        mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id AND product_id=$product_id");
        header("Location: $base/cart.php?msg=removed");
        exit;
    }

    if ($action === 'clear') {
        mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
        header("Location: $base/cart.php?msg=cleared");
        exit;
    }
}

// Fetch cart items
$query = "SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $query);
$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="section-header">
        <h2><i class="bi bi-cart3 me-2"></i>Shopping Cart</h2>
        <p>Review your items before checkout</p>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            <?php
            switch ($_GET['msg']) {
                case 'added': echo 'Product added to cart!'; break;
                case 'removed': echo 'Product removed from cart.'; break;
                case 'cleared': echo 'Cart cleared.'; break;
            }
            ?>
        </div>
    <?php endif; ?>

    <?php if (count($cart_items) > 0): ?>
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="cart-table">
                    <table class="table">
                        <thead>
                            <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                <td><?php echo formatINR($item['price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td class="fw-bold"><?php echo formatINR($item['subtotal']); ?></td>
                                <td>
                                    <a href="<?php echo $base; ?>/cart.php?action=remove&id=<?php echo $item['product_id']; ?>" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <a href="<?php echo $base; ?>/cart.php?action=clear" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Clear Cart
                    </a>
                    <a href="<?php echo $base; ?>/" class="btn btn-outline-light btn-sm ms-2">
                        <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Items (<?php echo count($cart_items); ?>)</span>
                        <span><?php echo formatINR($total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <div class="divider"></div>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total</strong>
                        <span class="price-tag"><?php echo formatINR($total); ?></span>
                    </div>
                    <a href="<?php echo $base; ?>/checkout.php" class="btn btn-primary-custom">
                        <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: var(--card-border);"></i>
            <h4 class="mt-3 text-muted">Your cart is empty</h4>
            <p class="text-muted">Start shopping to add items to your cart.</p>
            <a href="<?php echo $base; ?>/" class="btn btn-primary-custom" style="width: auto;">
                <i class="bi bi-shop me-2"></i>Browse Products
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
