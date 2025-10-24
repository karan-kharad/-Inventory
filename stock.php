<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Get user ID for transactions
$userResult = $conn->query("SELECT id FROM users WHERE username = '" . $_SESSION['user'] . "'");
$userId = null;
if ($userResult && $userResult->num_rows > 0) {
    $userId = $userResult->fetch_assoc()['id'];
}

// Handle stock transaction
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $productId = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $transactionType = $_POST['transaction_type'];
    $reason = trim($_POST['reason']);
    $referenceNumber = trim($_POST['reference_number']);
    $notes = trim($_POST['notes']);

    // Get current product quantity
    $productResult = $conn->query("SELECT quantity FROM products WHERE id = $productId");
    $currentQuantity = $productResult->fetch_assoc()['quantity'];

    if ($transactionType === 'in') {
        $newQuantity = $currentQuantity + $quantity;
    } else {
        $newQuantity = $currentQuantity - $quantity;
        if ($newQuantity < 0) {
            $newQuantity = 0;
        }
    }

    // Update product quantity
    $stmt = $conn->prepare("UPDATE products SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $newQuantity, $productId);
    $stmt->execute();

    // Record transaction
    $stmt = $conn->prepare("INSERT INTO stock_transactions (product_id, transaction_type, quantity, reason, reference_number, notes, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isisssi", $productId, $transactionType, $quantity, $reason, $referenceNumber, $notes, $userId);
    $stmt->execute();

    header("Location: stock.php?success=1");
    exit();
}

// Fetch products for dropdown
$productsResult = $conn->query("SELECT id, name, quantity FROM products ORDER BY name");

// Fetch recent transactions
$transactionsQuery = "SELECT st.*, p.name as product_name, u.username 
                      FROM stock_transactions st 
                      JOIN products p ON st.product_id = p.id 
                      LEFT JOIN users u ON st.user_id = u.id 
                      ORDER BY st.created_at DESC LIMIT 20";
$transactionsResult = $conn->query($transactionsQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In/Out - Inventory System</title>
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
                    <a href="products.php" class="nav-link">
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
                    <a href="stock.php" class="nav-link active">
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
                <h1 class="content-title">Stock Management</h1>
                <p class="text-muted">Track stock movements and inventory transactions</p>
            </div>

            <div class="content-body">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success animate-slide-in">
                        <i class="bi bi-check-circle me-2"></i>
                        Stock transaction recorded successfully!
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Stock Transaction Form -->
                    <div class="col-lg-6">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-arrow-left-right me-2"></i>
                                    Stock Transaction
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="action" value="stock_transaction">

                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-box me-2"></i>
                                                    Product *
                                                </label>
                                                <select name="product_id" class="form-control" required>
                                                    <option value="">-- Select Product --</option>
                                                    <?php while ($product = $productsResult->fetch_assoc()): ?>
                                                        <option value="<?= $product['id'] ?>"
                                                            data-quantity="<?= $product['quantity'] ?>">
                                                            <?= htmlspecialchars($product['name']) ?> (Current:
                                                            <?= $product['quantity'] ?>)
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a product.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-arrow-up me-2"></i>
                                                    Transaction Type *
                                                </label>
                                                <select name="transaction_type" class="form-control" required>
                                                    <option value="">-- Select Type --</option>
                                                    <option value="in">Stock In (+)</option>
                                                    <option value="out">Stock Out (-)</option>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select transaction type.
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-123 me-2"></i>
                                                    Quantity *
                                                </label>
                                                <input type="number" name="quantity" class="form-control"
                                                    placeholder="Enter quantity" min="1" required>
                                                <div class="invalid-feedback">
                                                    Please provide a valid quantity.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-info-circle me-2"></i>
                                                    Reason
                                                </label>
                                                <input type="text" name="reason" class="form-control"
                                                    placeholder="e.g., Purchase, Sale, Return, Adjustment">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-hash me-2"></i>
                                                    Reference Number
                                                </label>
                                                <input type="text" name="reference_number" class="form-control"
                                                    placeholder="e.g., PO-12345, SO-67890">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-chat-text me-2"></i>
                                                    Notes
                                                </label>
                                                <textarea name="notes" class="form-control" rows="2"
                                                    placeholder="Additional notes"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3 mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-check-circle me-2"></i>
                                            Record Transaction
                                        </button>
                                        <button type="reset" class="btn btn-secondary btn-lg">
                                            <i class="bi bi-arrow-clockwise me-2"></i>
                                            Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    <div class="col-lg-6">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-clock-history me-2"></i>
                                    Recent Transactions
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php if ($transactionsResult->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Type</th>
                                                    <th>Qty</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($transaction = $transactionsResult->fetch_assoc()): ?>
                                                    <tr>
                                                        <td>
                                                            <small><?= htmlspecialchars($transaction['product_name']) ?></small>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge <?= $transaction['transaction_type'] === 'in' ? 'bg-success' : 'bg-warning' ?>">
                                                                <?= $transaction['transaction_type'] === 'in' ? '+' : '-' ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <strong><?= $transaction['quantity'] ?></strong>
                                                        </td>
                                                        <td>
                                                            <small class="text-muted">
                                                                <?= date('M j', strtotime($transaction['created_at'])) ?>
                                                            </small>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.3;"></i>
                                        <p class="mt-2 mb-0">No transactions yet</p>
                                    </div>
                                <?php endif; ?>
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

        // Auto-hide alerts
        setTimeout(function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>