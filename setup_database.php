<?php
// Database setup script to ensure all tables exist
require_once 'includes/db.php';

echo "<h2>Database Setup</h2>";

// Check if tables exist and create them if they don't
$tables = [
    'users' => "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    'categories' => "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    'suppliers' => "CREATE TABLE IF NOT EXISTS suppliers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        contact_person VARCHAR(100),
        email VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    'products' => "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category_id INT,
        supplier_id INT,
        quantity INT DEFAULT 0,
        price DECIMAL(10, 2),
        description TEXT,
        sku VARCHAR(50) UNIQUE,
        min_stock_level INT DEFAULT 5,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
        FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
    )",

    'stock_transactions' => "CREATE TABLE IF NOT EXISTS stock_transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        transaction_type ENUM('in', 'out') NOT NULL,
        quantity INT NOT NULL,
        reason VARCHAR(255),
        reference_number VARCHAR(100),
        notes TEXT,
        user_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )",

    'inventory_reports' => "CREATE TABLE IF NOT EXISTS inventory_reports (
        id INT AUTO_INCREMENT PRIMARY KEY,
        report_type VARCHAR(50) NOT NULL,
        report_data JSON,
        generated_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL
    )"
];

foreach ($tables as $tableName => $createSQL) {
    if ($conn->query($createSQL)) {
        echo "<p style='color: green;'>✓ Table '$tableName' created/verified successfully</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating table '$tableName': " . $conn->error . "</p>";
    }
}

// Insert sample data if tables are empty
$sampleData = [
    'categories' => [
        "INSERT IGNORE INTO categories (name, description) VALUES 
        ('Electronics', 'Electronic devices and components'),
        ('Clothing', 'Apparel and fashion items'),
        ('Books', 'Books and educational materials'),
        ('Home & Garden', 'Home improvement and garden supplies')"
    ],

    'suppliers' => [
        "INSERT IGNORE INTO suppliers (name, contact_person, email, phone, address) VALUES 
        ('Tech Solutions Ltd', 'John Smith', 'john@techsolutions.com', '+1-555-0123', '123 Tech Street, City, State'),
        ('Fashion Forward Inc', 'Sarah Johnson', 'sarah@fashionforward.com', '+1-555-0456', '456 Fashion Ave, City, State'),
        ('Book World Corp', 'Mike Wilson', 'mike@bookworld.com', '+1-555-0789', '789 Book Lane, City, State'),
        ('Home Depot', 'Lisa Brown', 'lisa@homedepot.com', '+1-555-0321', '321 Home Street, City, State')"
    ]
];

foreach ($sampleData as $tableName => $queries) {
    foreach ($queries as $query) {
        if ($conn->query($query)) {
            echo "<p style='color: green;'>✓ Sample data inserted into '$tableName'</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Sample data for '$tableName' may already exist: " . $conn->error . "</p>";
        }
    }
}

echo "<h3>Database setup complete!</h3>";
echo "<p><a href='index.php'>Go to Login</a></p>";
?>