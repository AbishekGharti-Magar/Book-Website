<?php
include "config/db.php"; // connect to your database
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #121212;
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
}
.navbar {
    background-color: #0d1117;
}
.navbar a {
    color: #fff;
    margin-right: 20px;
}
.navbar a:hover {
    color: #00bfff;
}
.hero {
    background: url('assets/images/library.jpg') no-repeat center center/cover;
    height: 60vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
    text-shadow: 0 0 10px #000;
}
.books-section {
    padding: 60px 0;
}
.book-card {
    background-color: #1e1e1e;
    border-radius: 12px;
    text-align: center;
    overflow: hidden;
    transition: transform 0.3s;
}
.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 191, 255, 0.5);
}
.book-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}
.book-card h5 {
    margin: 10px 0;
    color: #00ffd5;
}
.book-card a {
    margin-bottom: 10px;
}
footer {
    background-color: #0d1117;
    color: #aaa;
    padding: 20px 0;
    text-align: center;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">My Library</a>
    <div class="navbar-nav ms-auto">
      <a href="#" class="nav-link">Home</a>
      <a href="#books" class="nav-link">Books</a>
      <a href="about.php" class="nav-link">About</a>
      <a href="admin/login.php" class="nav-link">Admin Login</a>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="text-center">
        <h1>Welcome to My Library</h1>
        <p>Explore and Download Your Favorite Books</p>
    </div>
</section>

<!-- Books Section -->
<section class="books-section" id="books">
    <div class="container">
        <h2 class="text-center mb-5" style="color:#00ffd5;">Available Books</h2>
        <div class="row g-4">

            <?php
            // Fetch all books from database
            $query = "SELECT * FROM books ORDER BY uploaded_at DESC";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $book_name = htmlspecialchars($row['book_name']);
                    $cover_path = "uploads/book_covers/" . $row['cover_path'];
                    $pdf_path = "uploads/book_pdfs/" . $row['file_path'];
                    echo '
                    <div class="col-md-3">
                        <div class="book-card">
                            <img src="'.$cover_path.'" alt="'.$book_name.'">
                            <h5>'.$book_name.'</h5>
                            <a href="'.$pdf_path.'" class="btn btn-primary btn-sm" download>
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<p class="text-center text-muted">No books available yet.</p>';
            }
            ?>

        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2025 My Library. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
