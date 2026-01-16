<?php
session_start();
include 'conn.php';

/* 🔐 Protect page */
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminLogin.php");
    exit();
}

$error = $success = "";

/* Handle form submission */
if (isset($_POST['addMenu'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $cid = $_POST['category'];

    if ($name === "" || $price === "" || $cid === "") {
        $error = "All fields are required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Price must be a positive number.";
    } else {
        $stmt = $conn->prepare("INSERT INTO menu (name, price, cid) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $name, $price, $cid);

        if ($stmt->execute()) {
            $success = "Menu item added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

/* Fetch categories for dropdown */
$categoryQuery = mysqli_query($conn, "SELECT cid, cname FROM catagories");
$categories = [];
while ($row = mysqli_fetch_assoc($categoryQuery)) {
    $categories[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="background:#f4f6f8;">

<div class="container mt-5">
    <div class="card mx-auto" style="max-width:500px">
        <div class="card-body">
            <h3 class="text-center mb-4">Add Menu Item</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Menu Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['cid'] ?>"><?= htmlspecialchars($cat['cname']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button name="addMenu" class="btn btn-danger btn-block">Add Menu Item</button>
            </form>

            <a href="dashboard.php" class="btn btn-secondary btn-block mt-3">Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
