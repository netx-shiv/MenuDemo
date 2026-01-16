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
    $cid = intval($_GET['delete']);
    // Optional: prevent deletion if category has menu items
    $check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu WHERE cid = $cid");
    $count = mysqli_fetch_assoc($check)['total'];

    if ($count > 0) {
        $error = "Cannot delete category. There are menu items linked to it.";
    } else {
        $stmt = $conn->prepare("DELETE FROM catagories WHERE cid = ?");
        $stmt->bind_param("i", $cid);
        $stmt->execute();
        header("Location: viewCategories.php");
        exit();
    }
}

/* Fetch all categories */
$result = mysqli_query($conn, "SELECT * FROM catagories ORDER BY cname");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Categories</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="background:#f4f6f8;">

<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h3 class="mb-4">Categories</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <a href="addCategory.php" class="btn btn-success mb-3">➕ Add Category</a>
            <a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>

            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['cname']) ?></td>
                                <td>
                                    <a href="editCategory.php?cid=<?= $row['cid'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="viewCategories.php?delete=<?= $row['cid'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>

