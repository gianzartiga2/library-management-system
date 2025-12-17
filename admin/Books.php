<?php
require_once "../config.php";

/* ADD BOOK */
if (isset($_POST['add_book'])) {

    /* BASIC DATA */
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $author   = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = (int) $_POST['quantity'];

    /* COVER VALIDATION */
    if (!isset($_FILES['cover']) || $_FILES['cover']['error'] !== 0) {
        die("Cover upload failed.");
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Invalid file type.");
    }

    /* SAVE COVER */
    $newCoverName = time() . "_" . uniqid() . "." . $ext;
    $uploadPath = "../uploads/book_covers/" . $newCoverName;

    if (!move_uploaded_file($_FILES['cover']['tmp_name'], $uploadPath)) {
        die("Failed to save cover.");
    }

    /* AUTHOR */
    mysqli_query($conn, "INSERT IGNORE INTO authors (name) VALUES ('$author')");

    /* CATEGORY */
    mysqli_query($conn, "INSERT IGNORE INTO categories (name) VALUES ('$category')");
    $catRes = mysqli_query($conn, "SELECT id FROM categories WHERE name='$category'");
    $cat = mysqli_fetch_assoc($catRes);

    /* BOOK INSERT */
    mysqli_query($conn, "
        INSERT INTO books (title, author, category_id, quantity, available, cover)
        VALUES ('$title', '$author', '{$cat['id']}', '$quantity', '$quantity', '$newCoverName')
    ");

    header("Location: books.php?success=1");
    exit;
}

// Delete books
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $res = mysqli_query($conn, "SELECT cover FROM books WHERE id=$id");
    $book = mysqli_fetch_assoc($res);

    if ($book && file_exists("../uploads/book_covers/" . $book['cover'])) {
        unlink("../uploads/book_covers/" . $book['cover']);
    }

    mysqli_query($conn, "DELETE FROM books WHERE id=$id");
    header("Location: Books.php");
    exit;
}


$books = mysqli_query($conn,"
    SELECT b.*, c.name AS category
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="adminStyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">Library Management System</div>
    <nav>
        <ul>
            <li><a href="adminDash.php">DASHBOARD</a></li>
            <li class="active"><a href="books.php">BOOK LISTED</a></li>
            <li><a href="manageUser.php">MANAGE USERS</a></li>
            <li><a href="../index.php?logout=true">LOG ME OUT</a></li>
        </ul>
    </nav>
</div>


<div class="main-content">
    <h2 style="text-align: center;">Books</h2>
    <button class="add-btn" onclick="openModal()">+ Add Book</button>

    <table class="borrow-table">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Available</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

        <?php while($b = mysqli_fetch_assoc($books)): ?>
            <tr>
                <td>
                    <img src="../uploads/book_covers/<?= htmlspecialchars($b['cover']) ?>" class="book-cover" width="140px" style="border-radius: 10px;">
                </td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><?= htmlspecialchars($b['category']) ?></td>
                <td><?= $b['available'] ?></td>
                <td>
                    <?= $b['available'] > 0
                        ? "<span class='status-available'>Available</span>"
                        : "<span class='status-unavailable'>Not Available</span>" ?>
                </td>
                <td>
                    <a href="Books.php?delete=<?= $b['id'] ?>" class="delete-btn" onclick="return confirm('Delete this book?')"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<div id="bookModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Add Book</h3>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="text" name="category" placeholder="Category" required>
            <input type="number" name="quantity" placeholder="Quantity" min="1" required>

            <input type="file" name="cover" accept="image/*" required>
            <button type="submit" name="add_book">Add Book</button>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById("bookModal").style.display = "block";
    }
    function closeModal() {
    document.getElementById("bookModal").style.display = "none";
}
</script>

</body>
</html>
