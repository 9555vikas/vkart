<?php
// =====================================================
// Admin - Manage Products
// =====================================================

require_once '../includes/db.php';

$page_title = 'Manage Products';
$error = '';
$success = '';

// VULNERABILITY: Weak role check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'admin') {
        header("Location: /admin/");
        exit;
    }
}

// Handle add product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = intval($_POST['stock']);

    $query = "INSERT INTO products (name, description, price, category, stock) VALUES ('$name', '$description', '$price', '$category', $stock)";

    if (mysqli_query($conn, $query)) {
        $success = "Product added successfully!";
    } else {
        $error = "Failed: " . mysqli_error($conn);
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$del_id");
    header("Location: /admin/products.php?msg=deleted");
    exit;
}

// Fetch products
$products = [];
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo APP_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark" style="background: rgba(15,15,26,0.98); border-bottom: 1px solid var(--card-border);">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>/admin/"><i class="bi bi-gear me-2"></i>Vkart Admin</a>
            <a href="<?php echo APP_URL; ?>/admin/" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
    </nav>

    <div class="container py-4">
        <h3 class="fw-bold mb-4"><i class="bi bi-box-seam me-2"></i>Manage Products</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success || isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?php echo $success ?: 'Product deleted!'; ?></div>
        <?php endif; ?>

        <!-- Add Product Form -->
        <div class="profile-card mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2"></i>Add New Product</h5>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" value="100">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="general">
                </div>
                <button type="submit" class="btn btn-primary-custom" style="width: auto;">
                    <i class="bi bi-plus-lg me-2"></i>Add Product
                </button>
            </form>
        </div>

        <!-- Products Table -->
        <div class="scoreboard-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo formatINR($p['price']); ?></td>
                        <td><?php echo htmlspecialchars($p['category']); ?></td>
                        <td><?php echo $p['stock']; ?></td>
                        <td>
                            <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Delete this product?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
