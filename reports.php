<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Get date range for filtering
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Dashboard statistics
$totalProductsResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$totalProducts = $totalProductsResult ? $totalProductsResult->fetch_assoc()['total'] : 0;

$totalCategoriesResult = $conn->query("SELECT COUNT(*) AS total FROM categories");
$totalCategories = $totalCategoriesResult ? $totalCategoriesResult->fetch_assoc()['total'] : 0;

$totalSuppliersResult = $conn->query("SELECT COUNT(*) AS total FROM suppliers");
$totalSuppliers = $totalSuppliersResult ? $totalSuppliersResult->fetch_assoc()['total'] : 0;

$lowStockResult = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity < 5");
$lowStockProducts = $lowStockResult ? $lowStockResult->fetch_assoc()['total'] : 0;

// Stock movements - Check if stock_transactions table exists
$stockIn = 0;
$stockOut = 0;

// Check if stock_transactions table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'stock_transactions'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $stockInResult = $conn->query("SELECT SUM(quantity) AS total FROM stock_transactions WHERE transaction_type = 'in' AND DATE(created_at) BETWEEN '$startDate' AND '$endDate'");
    if ($stockInResult) {
        $stockInData = $stockInResult->fetch_assoc();
        $stockIn = $stockInData['total'] ?? 0;
    }

    $stockOutResult = $conn->query("SELECT SUM(quantity) AS total FROM stock_transactions WHERE transaction_type = 'out' AND DATE(created_at) BETWEEN '$startDate' AND '$endDate'");
    if ($stockOutResult) {
        $stockOutData = $stockOutResult->fetch_assoc();
        $stockOut = $stockOutData['total'] ?? 0;
    }
}

// Top products by stock movement
$topProducts = null;
if ($tableCheck && $tableCheck->num_rows > 0) {
    $topProductsQuery = "SELECT p.name, SUM(CASE WHEN st.transaction_type = 'in' THEN st.quantity ELSE 0 END) as stock_in,
                               SUM(CASE WHEN st.transaction_type = 'out' THEN st.quantity ELSE 0 END) as stock_out
                        FROM products p
                        LEFT JOIN stock_transactions st ON p.id = st.product_id AND DATE(st.created_at) BETWEEN '$startDate' AND '$endDate'
                        GROUP BY p.id, p.name
                        ORDER BY (stock_in + stock_out) DESC
                        LIMIT 10";
    $topProducts = $conn->query($topProductsQuery);
}

// Low stock products
$lowStockQuery = "SELECT name, quantity, min_stock_level FROM products WHERE quantity <= min_stock_level ORDER BY quantity ASC";
$lowStockProducts = $conn->query($lowStockQuery);

// Recent transactions
$recentTransactions = null;
if ($tableCheck && $tableCheck->num_rows > 0) {
    $recentTransactionsQuery = "SELECT st.*, p.name as product_name, u.username 
                               FROM stock_transactions st 
                               JOIN products p ON st.product_id = p.id 
                               LEFT JOIN users u ON st.user_id = u.id 
                               WHERE DATE(st.created_at) BETWEEN '$startDate' AND '$endDate'
                               ORDER BY st.created_at DESC LIMIT 20";
    $recentTransactions = $conn->query($recentTransactionsQuery);
}

// Category distribution
$categoryDistribution = $conn->query("SELECT c.name, COUNT(p.id) as product_count 
                                    FROM categories c 
                                    LEFT JOIN products p ON c.id = p.category_id 
                                    GROUP BY c.id, c.name 
                                    ORDER BY product_count DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="includes/assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <a href="stock.php" class="nav-link">
                        <i class="bi bi-arrow-left-right nav-icon"></i>
                        Stock In/Out
                    </a>
                </div>
                <div class="nav-item">
                    <a href="reports.php" class="nav-link active">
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
                        <h1 class="content-title">Analytics & Reports</h1>
                        <p class="text-muted">Comprehensive inventory analytics and insights</p>
                    </div>
                    <div class="d-flex gap-2">
                        <form method="GET" class="d-flex gap-2">
                            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
                            <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel me-1"></i>
                                Filter
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="content-body">
                <!-- Summary Statistics -->
                <div class="stats-grid mb-4">
                    <div class="stat-card primary animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-box" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $totalProducts ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>

                    <div class="stat-card success animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-arrow-up" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $stockIn ?></div>
                        <div class="stat-label">Stock In</div>
                    </div>

                    <div class="stat-card warning animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-arrow-down" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $stockOut ?></div>
                        <div class="stat-label">Stock Out</div>
                    </div>

                    <div class="stat-card info animate-fade-in">
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-triangle" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="stat-value"><?= $lowStockProducts ?></div>
                        <div class="stat-label">Low Stock Items</div>
                    </div>
                </div>

                <div class="row">
                    <!-- Category Distribution Chart -->
                    <div class="col-lg-6 mb-4">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-pie-chart me-2"></i>
                                    Category Distribution
                                </h3>
                            </div>
                            <div class="card-body">
                                <canvas id="categoryChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Movement Chart -->
                    <div class="col-lg-6 mb-4">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-bar-chart me-2"></i>
                                    Stock Movement
                                </h3>
                            </div>
                            <div class="card-body">
                                <canvas id="stockChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Top Products -->
                    <div class="col-lg-6 mb-4">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-trophy me-2"></i>
                                    Top Products by Movement
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php if ($topProducts && $topProducts->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Stock In</th>
                                                    <th>Stock Out</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($product = $topProducts->fetch_assoc()): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success">+<?= $product['stock_in'] ?></span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-warning">-<?= $product['stock_out'] ?></span>
                                                        </td>
                                                        <td>
                                                            <strong><?= $product['stock_in'] + $product['stock_out'] ?></strong>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.3;"></i>
                                        <p class="mt-2 mb-0">No data available</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Low Stock Alert -->
                    <div class="col-lg-6 mb-4">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    Low Stock Alert
                                </h3>
                            </div>
                            <div class="card-body">
                                <?php if ($lowStockProducts->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Current</th>
                                                    <th>Min Level</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($product = $lowStockProducts->fetch_assoc()): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-warning"><?= $product['quantity'] ?></span>
                                                        </td>
                                                        <td><?= $product['min_stock_level'] ?></td>
                                                        <td>
                                                            <span class="badge bg-danger">
                                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                                Low Stock
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center text-success py-4">
                                        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0">All products are well stocked!</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="card animate-fade-in">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-clock-history me-2"></i>
                            Recent Transactions
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if ($recentTransactions && $recentTransactions->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Product</th>
                                            <th>Type</th>
                                            <th>Quantity</th>
                                            <th>Reason</th>
                                            <th>User</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($transaction = $recentTransactions->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <small><?= date('M j, Y', strtotime($transaction['created_at'])) ?></small>
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($transaction['product_name']) ?></strong>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge <?= $transaction['transaction_type'] === 'in' ? 'bg-success' : 'bg-warning' ?>">
                                                        <?= $transaction['transaction_type'] === 'in' ? 'Stock In' : 'Stock Out' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong><?= $transaction['quantity'] ?></strong>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($transaction['reason']) ?: 'N/A' ?>
                                                </td>
                                                <td>
                                                    <small
                                                        class="text-muted"><?= htmlspecialchars($transaction['username']) ?></small>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.3;"></i>
                                <p class="mt-2 mb-0">No transactions in this period</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="includes/assets/js/script.js"></script>
    <script>
        // Category Distribution Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryData = {
            labels: [
                <?php
                $categoryDistribution->data_seek(0);
                while ($cat = $categoryDistribution->fetch_assoc()):
                    ?>
                    '<?= addslashes($cat['name']) ?>',
                <?php endwhile; ?>
            ],
            datasets: [{
                data: [
                    <?php
                    $categoryDistribution->data_seek(0);
                    while ($cat = $categoryDistribution->fetch_assoc()):
                        ?>
                        <?= $cat['product_count'] ?>,
                    <?php endwhile; ?>
                ],
                backgroundColor: [
                    '#6366f1', '#8b5cf6', '#06b6d4', '#10b981', '#f59e0b', '#ef4444'
                ]
            }]
        };

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: categoryData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Stock Movement Chart
        const stockCtx = document.getElementById('stockChart').getContext('2d');
        new Chart(stockCtx, {
            type: 'bar',
            data: {
                labels: ['Stock In', 'Stock Out'],
                datasets: [{
                    label: 'Quantity',
                    data: [<?= $stockIn ?>, <?= $stockOut ?>],
                    backgroundColor: ['#10b981', '#f59e0b']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>