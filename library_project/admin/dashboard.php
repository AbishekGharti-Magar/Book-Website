<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #121212;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 50px;
}
header {
    margin-bottom: 30px;
}
header h1 {
    color: #00ffd5;
    text-shadow: 0 0 10px #00ffd5;
    font-size: 28px;
    text-align: center;
}
.dashboard-container {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    justify-content: center;
}
.card {
    background-color: #1e1e1e;
    border-radius: 12px;
    text-align: center;
    padding: 25px 20px; /* smaller padding */
    width: 180px; /* compact width */
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0, 255, 255, 0.5);
}
.card i {
    font-size: 30px; /* smaller icon */
    margin-bottom: 8px;
    color: #00bfff;
}
.card h3 {
    margin-top: 5px;
    font-weight: 500;
    font-size: 16px;
    color: #fff;
}
.logout-btn {
    position: fixed;
    top: 20px;
    right: 40px;
    padding: 10px 18px;
    font-size: 14px;
    border-radius: 8px;
}
</style>
</head>
<body>

<header>
    <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
</header>

<a href="logout.php" class="btn btn-danger logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>

<div class="dashboard-container">
    <a href="add_book.php" class="card text-decoration-none">
        <i class="bi bi-book-fill"></i>
        <h3>Add Book</h3>
    </a>
    <a href="view_books.php" class="card text-decoration-none">
        <i class="bi bi-journal-text"></i>
        <h3>View Books</h3>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
