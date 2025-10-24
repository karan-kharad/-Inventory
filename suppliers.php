<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Fetch suppliers with product count
$query = "SELECT suppliers.*, COUNT(products.id) as product_count 
          FROM suppliers 
          LEFT JOIN products ON suppliers.id = products.supplier_id 
          GROUP BY suppliers.id 
          ORDER BY suppliers.name";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers - Inventory System</title>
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
                    <a href="suppliers.php" class="nav-link active">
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
                        <h1 class="content-title">Suppliers Management</h1>
                        <p class="text-muted">Manage your suppliers and vendor information</p>
                    </div>
                    <a href="add_supplier.php" class="btn btn-success btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add New Supplier
                    </a>
                </div>
            </div>

            <div class="content-body">
                <div class="table-container animate-fade-in">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Supplier Name</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Products</th>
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
                                                <i class="bi bi-truck me-2 text-primary"></i>
                                                <div>
                                                    <strong><?= htmlspecialchars($row['name']) ?></strong>
                                                    <?php if ($row['address']): ?>
                                                        <br><small
                                                            class="text-muted"><?= htmlspecialchars(substr($row['address'], 0, 50)) ?>...</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($row['contact_person']): ?>
                                                <span class="text-primary"><?= htmlspecialchars($row['contact_person']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">Not specified</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['email']): ?>
                                                <a href="mailto:<?= htmlspecialchars($row['email']) ?>"
                                                    class="text-decoration-none">
                                                    <i class="bi bi-envelope me-1"></i>
                                                    <?= htmlspecialchars($row['email']) ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Not provided</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['phone']): ?>
                                                <a href="tel:<?= htmlspecialchars($row['phone']) ?>" class="text-decoration-none">
                                                    <i class="bi bi-phone me-1"></i>
                                                    <?= htmlspecialchars($row['phone']) ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Not provided</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= $row['product_count'] ?> Products</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="add_supplier.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm"
                                                    title="Edit Supplier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete_supplier.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this supplier?')"
                                                    title="Delete Supplier">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-truck" style="font-size: 3rem; opacity: 0.3;"></i>
                                            <p class="mt-3 mb-0">No suppliers found</p>
                                            <small>Start by adding your first supplier</small>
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