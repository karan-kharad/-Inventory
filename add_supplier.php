<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Default values
$supplier = [
    'id' => '',
    'name' => '',
    'contact_person' => '',
    'email' => '',
    'phone' => '',
    'address' => ''
];

// Edit mode
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM suppliers WHERE id = $id");
    if ($res->num_rows > 0) {
        $supplier = $res->fetch_assoc();
    }
}

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $contact_person = trim($_POST['contact_person']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($id) {
        // Update
        $stmt = $conn->prepare("UPDATE suppliers SET name=?, contact_person=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $contact_person, $email, $phone, $address, $id);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO suppliers (name, contact_person, email, phone, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $contact_person, $email, $phone, $address);
    }

    if ($stmt->execute()) {
        header("Location: suppliers.php");
        exit();
    } else {
        echo "Error saving supplier.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $supplier['id'] ? 'Edit' : 'Add' ?> Supplier - Inventory System</title>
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
                        <h1 class="content-title">
                            <i class="bi bi-<?= $supplier['id'] ? 'pencil' : 'plus-circle' ?> me-2"></i>
                            <?= $supplier['id'] ? 'Edit Supplier' : 'Add New Supplier' ?>
                        </h1>
                        <p class="text-muted">
                            <?= $supplier['id'] ? 'Update supplier information' : 'Add a new supplier to your system' ?>
                        </p>
                    </div>
                    <a href="suppliers.php" class="btn btn-secondary btn-lg">
                        <i class="bi bi-arrow-left me-2"></i>
                        Back to Suppliers
                    </a>
                </div>
            </div>

            <div class="content-body">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card animate-fade-in">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-truck me-2"></i>
                                    Supplier Information
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="id" value="<?= $supplier['id'] ?>">

                                    <div class="row">
                                        <div class="col-md-12 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-building me-2"></i>
                                                    Supplier Name *
                                                </label>
                                                <input type="text" name="name" class="form-control"
                                                    placeholder="Enter supplier name" required
                                                    value="<?= htmlspecialchars($supplier['name']) ?>">
                                                <div class="invalid-feedback">
                                                    Please provide a valid supplier name.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-person me-2"></i>
                                                    Contact Person
                                                </label>
                                                <input type="text" name="contact_person" class="form-control"
                                                    placeholder="Enter contact person name"
                                                    value="<?= htmlspecialchars($supplier['contact_person']) ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-envelope me-2"></i>
                                                    Email
                                                </label>
                                                <input type="email" name="email" class="form-control"
                                                    placeholder="Enter email address"
                                                    value="<?= htmlspecialchars($supplier['email']) ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-phone me-2"></i>
                                                    Phone
                                                </label>
                                                <input type="tel" name="phone" class="form-control"
                                                    placeholder="Enter phone number"
                                                    value="<?= htmlspecialchars($supplier['phone']) ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <div class="form-group">
                                                <label class="form-label">
                                                    <i class="bi bi-geo-alt me-2"></i>
                                                    Address
                                                </label>
                                                <textarea name="address" class="form-control" rows="3"
                                                    placeholder="Enter supplier address"><?= htmlspecialchars($supplier['address']) ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3 mt-4">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i
                                                class="bi bi-<?= $supplier['id'] ? 'check-circle' : 'plus-circle' ?> me-2"></i>
                                            <?= $supplier['id'] ? 'Update Supplier' : 'Add Supplier' ?>
                                        </button>
                                        <a href="suppliers.php" class="btn btn-secondary btn-lg">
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