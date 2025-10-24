<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Get the product ID from URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete product
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: products.php");
        exit();
    } else {
        echo "Error deleting product.";
    }
} else {
    echo "Invalid request.";
}
?>
