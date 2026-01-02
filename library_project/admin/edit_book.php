<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$error = $success = "";

// Get book ID
if (!isset($_GET['id'])) {
    header("Location: view_books.php");
    exit();
}
$id = intval($_GET['id']);

// Fetch book details
$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows != 1) {
    header("Location: view_books.php");
    exit();
}
$book = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_name = trim($_POST['book_name']);
    $pdf_new_name = $book['file_path'];
    $cover_new_name = $book['cover_path'];

    // Handle PDF file
    if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] == 0) {
        $pdf_name = $_FILES['book_file']['name'];
        $pdf_tmp = $_FILES['book_file']['tmp_name'];
        $pdf_size = $_FILES['book_file']['size'];
        $pdf_ext = strtolower(pathinfo($pdf_name, PATHINFO_EXTENSION));

        if ($pdf_ext != "pdf") {
            $error = "Only PDF files are allowed for the book file!";
        } elseif ($pdf_size > 10 * 1024 * 1024) {
            $error = "PDF file size must be less than 10MB";
        } else {
            $pdf_dir = "../uploads/book_pdfs/";
            $pdf_new_name = time() . "_pdf_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $pdf_name);
            if (move_uploaded_file($pdf_tmp, $pdf_dir . $pdf_new_name)) {
                // Delete old PDF
                if(file_exists($pdf_dir . $book['file_path'])) unlink($pdf_dir . $book['file_path']);
            } else {
                $error = "Failed to upload new PDF.";
            }
        }
    }

    // Handle cover image
    if (isset($_FILES['cover_file']) && $_FILES['cover_file']['error'] == 0) {
        $cover_name = $_FILES['cover_file']['name'];
        $cover_tmp = $_FILES['cover_file']['tmp_name'];
        $cover_size = $_FILES['cover_file']['size'];
        $cover_ext = strtolower(pathinfo($cover_name, PATHINFO_EXTENSION));

        if ($cover_ext != "jpg" && $cover_ext != "jpeg") {
            $error = "Only JPG files are allowed for the cover image!";
        } elseif ($cover_size > 5 * 1024 * 1024) {
            $error = "Cover image must be less than 5MB";
        } else {
            $cover_dir = "../uploads/book_covers/";
            $cover_new_name = time() . "_cover_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $cover_name);
            if (move_uploaded_file($cover_tmp, $cover_dir . $cover_new_name)) {
                // Delete old cover
                if(file_exists($cover_dir . $book['cover_path'])) unlink($cover_dir . $book['cover_path']);
            } else {
                $error = "Failed to upload new cover image.";
            }
        }
    }

    // Update database if no error
    if (!$error) {
        $stmt = $conn->prepare("UPDATE books SET book_name=?, file_path=?, cover_path=? WHERE id=?");
        $stmt->bind_param("sssi", $book_name, $pdf_new_name, $cover_new_name, $id);
        if ($stmt->execute()) {
            $success = "Book updated successfully!";
            // Refresh book data
            $book['book_name'] = $book_name;
            $book['file_path'] = $pdf_new_name;
            $book['cover_path'] = $cover_new_name;
        } else {
            $error = "Database error: Could not update book.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #121212;
    color: #fff;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 50px;
}
.upload-container {
    width: 100%;
    max-width: 600px;
    background-color: #1e1e1e;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}
.upload-container h2 {
    color: #00ffd5;
    margin-bottom: 30px;
    text-align: center;
    text-shadow: 0 0 10px #00ffd5;
}
</style>
</head>
<body>

<div class="upload-container">
    <h2><i class="bi bi-pencil-square"></i> Edit Book</h2>

    <?php if($success) echo '<div class="alert alert-success">'.$success.'</div>'; ?>
    <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Book Name</label>
            <input type="text" name="book_name" class="form-control" value="<?= htmlspecialchars($book['book_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Replace PDF (Optional)</label>
            <input type="file" name="book_file" class="form-control" accept=".pdf">
            <small>Current: <?= $book['file_path'] ?></small>
        </div>
        <div class="mb-3">
            <label class="form-label">Replace Cover Image (Optional)</label>
            <input type="file" name="cover_file" class="form-control" accept=".jpg,.jpeg">
            <small>Current:</small><br>
            <img src="../uploads/book_covers/<?= $book['cover_path'] ?>" width="100" alt="cover">
        </div>
        <button type="submit" class="btn btn-primary w-100 mb-3"><i class="bi bi-pencil-square"></i> Update Book</button>
    </form>

    <div class="text-center mt-3">
        <a href="view_books.php" class="btn btn-secondary w-50"><i class="bi bi-arrow-left-circle"></i> Back to Books List</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
