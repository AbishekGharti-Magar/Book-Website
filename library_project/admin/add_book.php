<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_name = trim($_POST['book_name']);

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
        }
    } else {
        $error = "Please select a PDF file to upload.";
    }

    // Handle JPG cover
    if (isset($_FILES['cover_file']) && $_FILES['cover_file']['error'] == 0) {
        $cover_name = $_FILES['cover_file']['name'];
        $cover_tmp = $_FILES['cover_file']['tmp_name'];
        $cover_size = $_FILES['cover_file']['size'];
        $cover_ext = strtolower(pathinfo($cover_name, PATHINFO_EXTENSION));

        if ($cover_ext != "jpg" && $cover_ext != "jpeg") {
            $error = "Only JPG files are allowed for the cover image!";
        } elseif ($cover_size > 5 * 1024 * 1024) {
            $error = "Cover image must be less than 5MB";
        }
    } else {
        $error = "Please select a cover image (JPG).";
    }

    // If no errors, move files and save in DB
    if (!$error) {
        $pdf_dir = "../uploads/book_pdfs/";
        $cover_dir = "../uploads/book_covers/";

        if (!is_dir($pdf_dir)) mkdir($pdf_dir, 0777, true);
        if (!is_dir($cover_dir)) mkdir($cover_dir, 0777, true);

        $pdf_new_name = time() . "_pdf_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $pdf_name);
        $cover_new_name = time() . "_cover_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $cover_name);

        if (move_uploaded_file($pdf_tmp, $pdf_dir . $pdf_new_name) &&
            move_uploaded_file($cover_tmp, $cover_dir . $cover_new_name)) {

            $stmt = $conn->prepare("INSERT INTO books (book_name, file_path, cover_path, uploaded_at) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("sss", $book_name, $pdf_new_name, $cover_new_name);

            if ($stmt->execute()) {
                $success = "Book uploaded successfully!";
            } else {
                $error = "Database error: Could not save book.";
            }
            $stmt->close();
        } else {
            $error = "Failed to upload files.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Book</title>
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
    <h2><i class="bi bi-book"></i> Add Book</h2>

    <?php if($success) echo '<div class="alert alert-success">'.$success.'</div>'; ?>
    <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Book Name</label>
            <input type="text" name="book_name" class="form-control" placeholder="Enter Book Name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload PDF</label>
            <input type="file" name="book_file" class="form-control" accept=".pdf" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload Cover Image (JPG)</label>
            <input type="file" name="cover_file" class="form-control" accept=".jpg,.jpeg" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 mb-3"><i class="bi bi-upload"></i> Upload Book</button>
    </form>

    <!-- Show Back button only if upload is successful -->
    <?php if($success): ?>
        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-secondary w-50">
                <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
            </a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
