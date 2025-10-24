<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Check if supplier has products
    $checkProducts = $conn->query("SELECT COUNT(*) as count FROM products WHERE supplier_id = $id");
    $productCount = $checkProducts->fetch_assoc()['count'];

    if ($productCount > 0) {
        // Set supplier_id to NULL for products instead of deleting
        $conn->query("UPDATE products SET supplier_id = NULL WHERE supplier_id = $id");
    }

    // Delete the supplier
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: suppliers.php?deleted=1");
    } else {
        header("Location: suppliers.php?error=1");
    }
} else {
    header("Location: suppliers.php");
}
exit();
?>