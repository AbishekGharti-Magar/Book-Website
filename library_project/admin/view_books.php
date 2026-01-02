<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Get file paths to delete files from server
    $stmt = $conn->prepare("SELECT file_path, cover_path FROM books WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($file_path, $cover_path);
    $stmt->fetch();
    $stmt->close();

    // Delete files
    if(file_exists("../uploads/book_pdfs/$file_path")) unlink("../uploads/book_pdfs/$file_path");
    if(file_exists("../uploads/book_covers/$cover_path")) unlink("../uploads/book_covers/$cover_path");

    // Delete from DB
    $stmt = $conn->prepare("DELETE FROM books WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_books.php");
    exit();
}

// Fetch all books
$result = $conn->query("SELECT * FROM books ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #121212; color: #fff; min-height:100vh; }
.container { margin-top: 50px; }
.table { color: #fff; }
.table th, .table td { vertical-align: middle; }
.btn i { margin-right: 5px; }
</style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">All Books</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left-circle"></i> Back to Dashboard</a>
    <table class="table table-dark table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cover</th>
                <th>Book Name</th>
                <th>PDF</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><img src="../uploads/book_covers/<?= $row['cover_path'] ?>" width="60" alt="cover"></td>
                <td><?= htmlspecialchars($row['book_name']) ?></td>
                <td><a href="../uploads/book_pdfs/<?= $row['file_path'] ?>" class="btn btn-info btn-sm" target="_blank"><i class="bi bi-file-earmark-pdf"></i> View PDF</a></td>
                <td><?= $row['uploaded_at'] ?></td>
                <td>
                    <a href="edit_book.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                    <a href="view_books.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i> Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
