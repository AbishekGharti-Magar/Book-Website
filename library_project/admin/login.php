<?php
session_start();
include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if ($row['password'] === $password) {
            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong password";
        }

    } else {
        $error = "Admin not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    height: 100vh;
    background: linear-gradient(135deg, #0d1117, #161b22);
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.login-card {
    background-color: #1e1e1e;
    padding: 40px 30px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 255, 255, 0.2);
    width: 100%;
    max-width: 400px;
    color: #fff;
}
.login-card h3 {
    text-align: center;
    margin-bottom: 30px;
    color: #00ffd5;
    text-shadow: 0 0 10px #00ffd5;
}
.form-control {
    background-color: #2c2c2c;
    border: 1px solid #00bfff;
    color: #fff;
    border-radius: 12px;
}
.form-control:focus {
    background-color: #2c2c2c;
    color: #fff;
    border-color: #00ffd5;
    box-shadow: 0 0 10px #00ffd5;
}
.btn-login {
    background: linear-gradient(90deg, #00bfff, #00ffd5);
    color: #000;
    font-weight: 600;
    border-radius: 12px;
    transition: 0.3s;
}
.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 255, 255, 0.5);
}
.alert-danger {
    background-color: #ff4c4c;
    border: none;
    color: #fff;
    text-align: center;
    font-weight: 500;
}
.login-footer {
    text-align: center;
    color: #aaa;
    margin-top: 20px;
    font-size: 14px;
}
.login-footer i {
    color: #00bfff;
}
</style>
</head>
<body>

<div class="login-card">
    <h3><i class="bi bi-shield-lock-fill"></i> Admin Login</h3>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-login btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </div>
    </form>

    <div class="login-footer">
        <p>Library Management System <i class="bi bi-book"></i></p>
    </div>
</div>

</body>
</html>
