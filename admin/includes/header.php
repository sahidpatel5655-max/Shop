<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sports Shop</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .admin-nav {
            background: #343a40;
            color: #fff;
            padding: 1rem;
        }

        .admin-nav .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
        }

        .admin-nav ul {
            display: flex;
            list-style: none;
        }

        .admin-nav li {
            margin-left: 20px;
        }

        .admin-nav a {
            color: #ccc;
            text-decoration: none;
        }

        .admin-nav a:hover {
            color: #fff;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #343a40;
            color: #fff;
            padding: 20px;
            min-height: 100vh;
        }

        .sidebar a {
            display: block;
            padding: 10px;
            color: #ccc;
            border-bottom: 1px solid #4b545c;
        }

        .sidebar a:hover {
            background: #495057;
            color: #fff;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .card h3 {
            font-size: 2rem;
            margin: 10px 0;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h3>Admin Panel</h3>
            <a href="index.php">Dashboard</a>
            <a href="categories.php">Categories</a>
            <a href="subcategories.php">Subcategories</a>
            <a href="products.php">Products</a>
            <a href="orders.php">Orders</a>
            <a href="users.php">Users</a>
            <a href="logout.php" style="color: #ff6b6b;">Logout</a>
        </div>
        <div class="main-content">
            <header
                style="background:none; color:#333; padding: 0 0 20px 0; border-bottom: 1px solid #ddd; margin-bottom: 20px;">
                <h2>Welcome, Admin</h2>
            </header>