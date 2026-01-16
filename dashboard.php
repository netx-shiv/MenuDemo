<?php
session_start();
include 'conn.php';

/* 🔐 Protect dashboard */
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminLogin.php");
    exit();
}

/* Get admin info */
$adminName = $_SESSION['admin_name'];

/* Optional: counts */
$menuCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu"))['total'];
$categoryCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM catagories"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        header {
            background: #d32f2f;
            color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header a {
            color: #fff;
            text-decoration: none;
            background: #b71c1c;
            padding: 8px 14px;
            border-radius: 4px;
        }
        .container {
            padding: 20px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h2 {
            margin: 0;
            color: #d32f2f;
            font-size: 36px;
        }
        .card p {
            margin: 10px 0 0;
            font-size: 16px;
            color: #555;
        }
        .actions {
            margin-top: 30px;
        }
        .actions a {
            display: inline-block;
            margin: 8px;
            padding: 12px 20px;
            background: #d32f2f;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .actions a:hover {
            background: #b71c1c;
        }
    </style>
</head>

<body>

<header>
    <h2>Welcome, <?php echo htmlspecialchars($adminName); ?></h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <!-- STAT CARDS -->
    <div class="cards">
        <div class="card">
            <h2><?php echo $categoryCount; ?></h2>
            <p>Total Categories</p>
        </div>

        <div class="card">
            <h2><?php echo $menuCount; ?></h2>
            <p>Total Menu Items</p>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="actions">
        <a href="addCategory.php">➕ Add Category</a>
        <a href="addMenu.php">➕ Add Menu Item</a>
        <a href="viewMenu.php">📋 View Menu</a>
        <a href="viewCategories.php">📂 View Categories</a>
    </div>

</div>

</body>
</html>
