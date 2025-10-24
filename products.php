<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Fetch all products
$query = "SELECT products.*, categories.name AS category_name, suppliers.name AS supplier_name 
          FROM products 
          LEFT JOIN categories ON products.category_id = categories.id 
          LEFT JOIN suppliers ON products.supplier_id = suppliers.id";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Inventory System</title>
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
                        <h1 class="content-title">Products Management</h1>
                        <p class="text-muted">Manage your inventory products</p>
                    </div>
                    <a href="add_product.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add New Product
                    </a>
                </div>
            </div>

            <div class="content-body">
                <div class="table-container animate-fade-in">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Supplier</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">#<?= $row['id'] ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-box me-2 text-primary"></i>
                                                <strong><?= htmlspecialchars($row['name']) ?></strong>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($row['category_name']): ?>
                                                <span class="badge bg-info"><?= htmlspecialchars($row['category_name']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">No Category</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['supplier_name']): ?>
                                                <span class="text-primary"><?= htmlspecialchars($row['supplier_name']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">No Supplier</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $row['quantity'] < 5 ? 'bg-warning' : 'bg-success' ?>">
                                                <?= $row['quantity'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="text-success">₹<?= number_format($row['price'], 2) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($row['quantity'] < 5): ?>
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                                    Low Stock
                                                </span>
                                            <?php elseif ($row['quantity'] == 0): ?>
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    Out of Stock
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    In Stock
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="add_product.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm"
                                                    title="Edit Product">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete_product.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this product?')"
                                                    title="Delete Product">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-box" style="font-size: 3rem; opacity: 0.3;"></i>
                                            <p class="mt-3 mb-0">No products found</p>
                                            <small>Start by adding your first product</small>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="includes/assets/js/script.js"></script>
</body>

</html>