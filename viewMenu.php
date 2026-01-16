<?php
session_start();
include 'conn.php';

/* 🔐 Protect page */
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminLogin.php");
    exit();
}

/* Handle deletion */
if (isset($_GET['delete'])) {
    $mid = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM menu WHERE mid = ?");
    $stmt->bind_param("i", $mid);
    $stmt->execute();
    header("Location: viewMenu.php");
    exit();
}

/* Fetch categories */
$categories = mysqli_query($conn, "SELECT * FROM catagories ORDER BY cname");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Menu Items</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="background:#f4f6f8;">

<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h3 class="mb-4">Menu Items (Category Wise)</h3>

            <a href="addMenu.php" class="btn btn-success mb-3">➕ Add Menu Item</a>
            <a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

            <?php if(mysqli_num_rows($categories) > 0): ?>
                <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                    <h4 class="mt-4"><?= htmlspecialchars($cat['cname']) ?></h4>
                    <?php
                    $menus = mysqli_query($conn, "SELECT * FROM menu WHERE cid = ".$cat['cid']." ORDER BY name");
                    if(mysqli_num_rows($menus) > 0):
                    ?>
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Menu Name</th>
                                    <th>Price (₹)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; while($row = mysqli_fetch_assoc($menus)): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= number_format($row['price'], 2) ?></td>
                                        <td>
                                            <a href="editMenu.php?mid=<?= $row['mid'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="viewMenu.php?delete=<?= $row['mid'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted">No menu items in this category.</p>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No categories found.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
