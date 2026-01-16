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

/* Get menu ID from URL */
if (!isset($_GET['mid'])) {
    header("Location: viewMenu.php");
    exit();
}

$mid = intval($_GET['mid']);

/* Fetch menu item data */
$stmt = $conn->prepare("SELECT * FROM menu WHERE mid = ?");
$stmt->bind_param("i", $mid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Menu item not found.");
}

$menuItem = $result->fetch_assoc();

/* Fetch categories for dropdown */
$categories = mysqli_query($conn, "SELECT * FROM catagories ORDER BY cname");

/* Handle form submission */
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $cid = intval($_POST['cid']);

    if (empty($name) || empty($price)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Price must be a valid positive number.";
    } else {
        $stmt = $conn->prepare("UPDATE menu SET name = ?, price = ?, cid = ? WHERE mid = ?");
        $stmt->bind_param("sdii", $name, $price, $cid, $mid);

        if ($stmt->execute()) {
            $success = "Menu item updated successfully!";
            $menuItem['name'] = $name;
            $menuItem['price'] = $price;
            $menuItem['cid'] = $cid;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f8; }
        .container { max-width: 600px; margin-top: 50px; }
        .card { box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-body">
            <h3 class="mb-4 text-center">Edit Menu Item</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Menu Name:</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($menuItem['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control" value="<?= htmlspecialchars($menuItem['price']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="cid">Category:</label>
                    <select name="cid" id="cid" class="form-control" required>
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?= $cat['cid'] ?>" <?= $cat['cid'] == $menuItem['cid'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['cname']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" name="update" class="btn btn-primary btn-block">Update Menu Item</button>
                <a href="viewMenu.php" class="btn btn-secondary btn-block">Back to Menu</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
