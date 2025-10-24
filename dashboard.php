<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Fetch summary data
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$lowStock = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity < 5")->fetch_assoc()['total'];
$totalCategories = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$totalSuppliers = $conn->query("SELECT COUNT(*) AS total FROM suppliers")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory System</title>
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
                    <a href="dashboard.php" class="nav-link active">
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
                <h1 class="content-title">Welcome back, <?= $_SESSION['user'] ?>! 👋</h1>
                <p class="text-muted">Here's what's happening with your inventory today.</p>
            </div>

            <div class="content-body">
                <div class="stats-grid">
                    <div class="stat-card primary animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-box" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $totalProducts ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>

                    <div class="stat-card warning animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-triangle" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $lowStock ?></div>
                        <div class="stat-label">Low Stock Items</div>
                    </div>

                    <div class="stat-card success animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-tags" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $totalCategories ?></div>
                        <div class="stat-label">Categories</div>
                    </div>

                    <div class="stat-card info animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-truck" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $totalSuppliers ?></div>
                        <div class="stat-label">Suppliers</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card animate-fade-in">
                    <div class="card-header">
                        <h3 class="card-title">Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="add_product.php" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Add Product
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="add_category.php" class="btn btn-success btn-lg w-100">
                                    <i class="bi bi-tag me-2"></i>
                                    Add Category
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="products.php" class="btn btn-info btn-lg w-100">
                                    <i class="bi bi-eye me-2"></i>
                                    View Products
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="reports.php" class="btn btn-secondary btn-lg w-100">
                                    <i class="bi bi-graph-up me-2"></i>
                                    View Reports
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="includes/assets/js/script.js"></script>
</body>

</html>