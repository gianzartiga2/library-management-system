<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['login_user_id'])) {
    header("Location: ../index.php");
    exit;
}
$user_id = (int) $_SESSION['login_user_id'];

$userQuery = mysqli_query($conn, "SELECT name, role FROM users WHERE id = $user_id");

if (!$userQuery) {
    die("User query failed: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    die("User not found.");
}

$userName = $user['name'];
$userRole = $user['role'];

$books = mysqli_query($conn, "
    SELECT b.*, c.name AS category
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    WHERE b.available > 0
    ORDER BY b.id DESC
");

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "
    SELECT books.*, categories.name AS category_name
    FROM books
    LEFT JOIN categories ON books.category_id = categories.id
";

if (!empty($search)) {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $sql .= "
        WHERE books.title LIKE '%$searchEscaped%'
        OR books.author LIKE '%$searchEscaped%'
        OR categories.name LIKE '%$searchEscaped%'
    ";
}

$sql .= " ORDER BY books.id DESC";

$booksQuery = mysqli_query($conn, $sql);

if (isset($_POST['borrow_book_id'])) {

    if (!isset($_SESSION['login_user_id'])) {
        header("Location: ../index.php");
        exit;
    }

    $user_id = (int) $_SESSION['login_user_id'];
    $book_id = (int) $_POST['borrow_book_id'];

    // Check book availability
    $bookCheck = mysqli_query($conn, "
        SELECT quantity 
        FROM books 
        WHERE id = $book_id
        LIMIT 1
    ");

    $book = mysqli_fetch_assoc($bookCheck);

    if (!$book || $book['quantity'] <= 0) {
        $_SESSION['error'] = "This book is no longer available.";
        header("Location: browse-book.php");
        exit;
    }

    // Prevent duplicate borrowing
    $alreadyBorrowed = mysqli_query($conn, "
        SELECT id 
        FROM borrowed_books 
        WHERE user_id = $user_id 
          AND book_id = $book_id 
          AND status = 'borrowed'
        LIMIT 1
    ");

    if (mysqli_num_rows($alreadyBorrowed) > 0) {
        $_SESSION['error'] = "You already borrowed this book.";
        header("Location: browse-book.php");
        exit;
    }

    // Insert borrow record
    mysqli_query($conn, "
        INSERT INTO borrowed_books (user_id, book_id)
        VALUES ($user_id, $book_id)
    ");

    // Decrease book quantity
    mysqli_query($conn, "
        UPDATE books 
        SET quantity = quantity - 1 
        WHERE id = $book_id
    ");

    $_SESSION['success'] = "Book borrowed successfully!";
    header("Location: browse-book.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="book.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- SIDEBAR NAVIGATION -->
        <aside class="sidebar">
            <div class="user-info">
                <h3>Welcome, <?php echo $userName; ?></h3>
                <p class="user-role"><?php echo $userRole; ?></p>
            </div>

            <nav class="main-nav">
                <ul>
                    <li><a href="userDashboard.php">Dashboard</a></li>
                    <li><a href="browse-book.php" class="active">Browse Books</a></li>
                    <li><a href="returnBooks.php">Return Books</a></li>
                    <li><a href="profile.php">Profile</a></li>
                </ul>
            </nav>

            <div class="logout-section">
                <a href="../index.php" class="logout-btn">Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <h1>Browse Books</h1>

            <?php if (isset($_SESSION['success'])) { ?>
                <p style="color: green; margin-bottom: 15px;">
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </p>
            <?php } ?>

            <?php if (isset($_SESSION['error'])) { ?>
                <p style="color: red; margin-bottom: 15px;">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </p>
            <?php } ?>

            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search by title, author, or category..."
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">Search</button>
            </form>

            <div class="books-grid">
                <?php while ($book = mysqli_fetch_assoc($booksQuery)) { ?>
                    <div class="book-card">
                        <img src="../uploads/book_covers/<?php echo htmlspecialchars($book['cover']); ?>" alt="Book Cover">

                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p>Author: <?php echo htmlspecialchars($book['author']); ?></p>
                        <p>Category: <?php echo htmlspecialchars($book['category_name']); ?></p>
                        <p class="available">Available: <?php echo $book['quantity']; ?></p>

                        <?php if ($book['quantity'] > 0) { ?>
                            <form method="POST">
                                <input type="hidden" name="borrow_book_id" value="<?php echo $book['id']; ?>">
                                <button type="submit" class="borrow-btn">Borrow</button>
                            </form>
                        <?php } else { ?>
                            <span class="out">Out of Stock</span>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </main>
    </div>
</body>

</html>