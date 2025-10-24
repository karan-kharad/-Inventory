<?php
session_start();
require_once 'includes/db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="includes/assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card animate-fade-in">
            <div class="text-center mb-4">
                <div class="mb-3">
                    <i class="bi bi-box" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <h1 class="auth-title">Inventory System</h1>
                <p class="text-muted">Sign in to your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger animate-slide-in">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['logout'])): ?>
                <div class="alert alert-success animate-slide-in">
                    <i class="bi bi-check-circle me-2"></i>
                    You have been successfully logged out.
                </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" novalidate>
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-person me-2"></i>
                        Username
                    </label>
                    <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                    <div class="invalid-feedback">
                        Please provide a valid username.
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock me-2"></i>
                        Password
                    </label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password"
                        required>
                    <div class="invalid-feedback">
                        Please provide a valid password.
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Sign In
                    </button>
                    <a href="register.php" class="btn btn-secondary btn-lg">
                        <i class="bi bi-person-plus me-2"></i>
                        Create Account
                    </a>
                </div>
            </form>

            <div class="text-center mt-4">
                <small class="text-muted">
                    <i class="bi bi-shield-check me-1"></i>
                    Secure login with encrypted data
                </small>
            </div>
        </div>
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