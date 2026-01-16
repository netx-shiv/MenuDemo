<?php
session_start();
include 'conn.php';

/* 🔐 Protect page: Only logged-in admin can access */
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminLogin.php");
    exit();
}

$error = "";
$success = "";

if (isset($_POST['add'])) {
    $cname = trim($_POST['cname']);

    if (!empty($cname)) {
        // Check if category already exists
        $check = mysqli_query($conn, "SELECT * FROM catagories WHERE cname = '".mysqli_real_escape_string($conn, $cname)."'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Category already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO catagories (cname) VALUES (?)");
            $stmt->bind_param("s", $cname);
            if ($stmt->execute()) {
                $success = "Category added successfully!";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f8; }
        .container { max-width: 500px; margin-top: 50px; }
        .card { box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-body">
            <h3 class="mb-4 text-center">Add New Category</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="cname">Category Name:</label>
                    <input type="text" name="cname" id="cname" class="form-control" placeholder="Enter category name" required>
                </div>
                <button type="submit" name="add" class="btn btn-success btn-block">Add Category</button>
                <a href="viewCategories.php" class="btn btn-secondary btn-block">Back to Categories</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
