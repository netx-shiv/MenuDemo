<?php
session_start();
include 'conn.php';

$error = "";

if (isset($_POST['login'])) {

    $number   = $_POST['mnumber'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($number !== '' && $password !== '') {

        $stmt = $conn->prepare("SELECT * FROM admin1 WHERE mnumber = ?");
        if (!$stmt) {
            $error = "Database error";
        } else {

            $stmt->bind_param("s", $number);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $admin = $result->fetch_assoc();
                if ($admin['password'] === $password) {

                    $_SESSION['admin_id']    = $admin['aid'];
                    $_SESSION['admin_name']  = $admin['name'];
                    $_SESSION['admin_email'] = $admin['email'];
                    echo("Login successful");
                    header("Location: dashboard.php");
                    exit();

                } else {
                    $error = "Invalid password";
                }

            } else {
                $error = "Admin not found";
            }
        }
    } else {
        $error = "All fields are required";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="background:#f8f9fa">

<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width:400px">
        <div class="card-body">
            <h3 class="text-center mb-4">Admin Login</h3>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel"name="mnumber"class="form-control"pattern="[0-9]{10}"required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password"name="password"class="form-control"required>
                </div>
                <button name="login" class="btn btn-danger btn-block">
                    Login
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
