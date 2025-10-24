<?php
// Layout template for consistent structure across all pages
function renderLayout($title, $content, $activePage = '')
{
    $sidebarItems = [
        'dashboard' => ['icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'url' => 'dashboard.php'],
        'products' => ['icon' => 'bi-box', 'label' => 'Products', 'url' => 'products.php'],
        'categories' => ['icon' => 'bi-tags', 'label' => 'Categories', 'url' => 'categories.php'],
        'suppliers' => ['icon' => 'bi-truck', 'label' => 'Suppliers', 'url' => 'suppliers.php'],
        'stock' => ['icon' => 'bi-arrow-left-right', 'label' => 'Stock In/Out', 'url' => 'stock.php'],
        'reports' => ['icon' => 'bi-graph-up', 'label' => 'Reports', 'url' => 'reports.php']
    ];
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title) ?> - Inventory System</title>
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
                    <?php foreach ($sidebarItems as $key => $item): ?>
                        <div class="nav-item">
                            <a href="<?= $item['url'] ?>" class="nav-link <?= $activePage === $key ? 'active' : '' ?>">
                                <i class="<?= $item['icon'] ?> nav-icon"></i>
                                <?= $item['label'] ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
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
                <?= $content ?>
            </main>
        </div>

        <script src="includes/assets/js/script.js"></script>
    </body>

    </html>
    <?php
}

function renderAuthLayout($title, $content)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title) ?> - Inventory System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="includes/assets/css/style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    </head>

    <body>
        <div class="auth-container">
            <?= $content ?>
        </div>
        <script src="includes/assets/js/script.js"></script>
    </body>

    </html>
    <?php
}
?>