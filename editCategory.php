<?php
session_start();
include 'conn.php';

/* 🔐 Protect page */
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminLogin.php");
    exit();
}

$error = "";
$success = "";

if (!isset($_GET['cid'])) {
    header("Location: viewCategories.php");
    exit();
}

$cid = intval($_GET['cid']);

/* Fetch existing category */
$result = mysqli_query($conn, "SELECT * FROM catagories WHERE cid = $cid");
if (mysqli_num_rows($result) == 0) {
    header("Location: viewCategories.php");
    exit();
}
$category = mysqli_fetch_assoc($result);

/* Handle form submission */
if (isset($_POST['update'])) {
    $cname = trim($_POST['cname']);

    if (!empty($cname)) {
        // Check for duplicate name
        $check = mysqli_query($conn, "SELECT * FROM catagories WHERE cname = '".mysqli_real_escape_string($conn, $cname)."' AND cid != $cid");
        if (mysqli_num_rows($check) > 0) {
            $error = "Category name already exists.";
        } else {
            $stmt = $conn->prepare("UPDATE catagories SET cname = ? WHERE cid = ?");
            $stmt->bind_param("si", $cname, $cid);
            if ($stmt->execute()) {
                $success = "Category updated successfully!";
                $category['cname'] = $cname;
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
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="background:#f4f6f8;">
<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h3 class="mb-4">Edit Category</h3>

            <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
            <?php if (!empty($success)) echo '<div class="alert alert-success">'.$success.'</div>'; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Category Name:</label>
                    <input type="text" name="cname" class="form-control" value="<?= htmlspecialchars($category['cname']) ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-primary">Update Category</button>
                <a href="viewCategories.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
