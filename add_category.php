<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$category = ['id' => '', 'name' => ''];

// Edit mode
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM categories WHERE id = $id");
    if ($res->num_rows > 0) {
        $category = $res->fetch_assoc();
    }
}

// Handle form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = trim($_POST['name']);

    if ($id) {
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
    }

    if ($stmt->execute()) {
        header("Location: categories.php");
        exit();
    } else {
        echo "Error saving category.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $category['id'] ? 'Edit' : 'Add' ?> Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2><?= $category['id'] ? 'Edit' : 'Add New' ?> Category</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $category['id'] ?>">
        <div class="mb-3">
            <label>Category Name:</label>
            <input type="text" name="name" class="form-control" required value="<?= $category['name'] ?>">
        </div>
        <button type="submit" class="btn btn-primary"><?= $category['id'] ? 'Update' : 'Add' ?> Category</button>
        <a href="categories.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
