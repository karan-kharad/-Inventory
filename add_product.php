<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Load categories and suppliers
$categories = $conn->query("SELECT * FROM categories");
$suppliers = $conn->query("SELECT * FROM suppliers");

// Default values
$product = [
    'id' => '',
    'name' => '',
    'category_id' => '',
    'supplier_id' => '',
    'quantity' => '',
    'price' => ''
];

// Edit mode
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM products WHERE id = $id");
    if ($res->num_rows > 0) {
        $product = $res->fetch_assoc();
    }
}

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    if ($id) {
        // Update
        $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, supplier_id=?, quantity=?, price=? WHERE id=?");
        $stmt->bind_param("siiiid", $name, $category_id, $supplier_id, $quantity, $price, $id);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, supplier_id, quantity, price) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("siiid", $name, $category_id, $supplier_id, $quantity, $price);
    }

    if ($stmt->execute()) {
        header("Location: products.php");
        exit();
    } else {
        echo "Error saving product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['id'] ? 'Edit' : 'Add' ?> Product - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="includes/assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="app-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">📦 Inventory</h2>
            </div>
            <div class="sidebar-nav">
                <div class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="bi bi-speedometer2 nav-icon"></i>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="products.php" class="nav-link active">
                        <i class="bi bi-box nav-icon"></i>
                        Products
                    </a>
                </div>
                <div class="nav-item">
                    <a href="categories.php" class="nav-link">
                        <i class="bi bi-tags nav-icon"></i>
                        Categories
                    </a>
                </div>
                <div class="nav-item">
                    <a href="suppliers.php" class="nav-link">
                        <i class="bi bi-truck nav-icon"></i>
                        Suppliers
                    </a>
                </div>
                <div class="nav-item">
                    <a href="stock.php" class="nav-link">
                        <i class="bi bi-arrow-left-right nav-icon"></i>
                        Stock In/Out
                    </a>
                </div>
                <div class="nav-item">
                    <a href="reports.php" class="nav-link">
                        <i class="bi bi-graph-up nav-icon"></i>
                        Reports
                    </a>
                </div>
                <div class="nav-item mt-auto">
                    <a href="logout.php" class="nav-link">
                        <i class="bi bi-box-arrow-right nav-icon"></i>
                        Logout
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="content-title">
                            <i class="bi bi-<?= $product['id'] ? 'pencil' : 'plus-circle' ?> me-2"></i>
                            <?= $product['id'] ? 'Edit Product' : 'Add New Product' ?>
                        </h1>
                        <p class="text-muted">
                            <?= $product['id'] ? 'Update product information' : 'Add a new product to your inventory' ?>
                        </p>
                    </div>
                    <a href="products.php" class="btn btn-secondary btn-lg">
                        <i class="bi bi-arrow-left me-2"></i>
                        Back to Products
                    </a>
                </div>
            </div>

            <div class="content-body">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-box me-2"></i>
                                    Product Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="id" value="<?= $product['id'] ?>">

                                    <div class="row">
                                        <div class="col-md-12 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-tag me-2"></i>
                                                    Product Name
                                                </label>
                                                <input type="text" name="name" class="form-control"
                                                    placeholder="Enter product name" required
                                                    value="<?= htmlspecialchars($product['name']) ?>">
                                                <div class="invalid-feedback">
                                                    Please provide a valid product name.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-tags me-2"></i>
                                                    Category
                                                </label>
                                                <select name="category_id" class="form-control" required>
                                                    <option value="">-- Select Category --</option>
                                                    <?php while ($cat = $categories->fetch_assoc()): ?>
                                                        <option value="<?= $cat['id'] ?>"
                                                            <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($cat['name']) ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a category.
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-truck me-2"></i>
                                                    Supplier
                                                </label>
                                                <select name="supplier_id" class="form-control" required>
                                                    <option value="">-- Select Supplier --</option>
                                                    <?php while ($sup = $suppliers->fetch_assoc()): ?>
                                                        <option value="<?= $sup['id'] ?>"
                                                            <?= $sup['id'] == $product['supplier_id'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($sup['name']) ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a supplier.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-box me-2"></i>
                                                    Quantity
                                                </label>
                                                <input type="number" name="quantity" class="form-control"
                                                    placeholder="Enter quantity" min="0" required
                                                    value="<?= $product['quantity'] ?>">
                                                <div class="invalid-feedback">
                                                    Please provide a valid quantity.
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-currency-rupee me-2"></i>
                                                    Price (₹)
                                                </label>
                                                <input type="number" step="0.01" name="price" class="form-control"
                                                    placeholder="Enter price" min="0" required
                                                    value="<?= $product['price'] ?>">
                                                <div class="invalid-feedback">
                                                    Please provide a valid price.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3 mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i
                                                class="bi bi-<?= $product['id'] ? 'check-circle' : 'plus-circle' ?> me-2"></i>
                                            <?= $product['id'] ? 'Update Product' : 'Add Product' ?>
                                        </button>
                                        <a href="products.php" class="btn btn-secondary btn-lg">
                                            <i class="bi bi-x-circle me-2"></i>
                                            Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="includes/assets/js/script.js"></script>
    <script>
        // Form validation
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>

</html>