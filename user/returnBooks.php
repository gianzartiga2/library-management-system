<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['login_user_id'])) {
    header("Location: ../index.php");
    exit;
}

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

$user_id = (int) $_SESSION['login_user_id'];

// Return book
if (isset($_GET['id'])) {
    $borrow_id = (int) $_GET['id'];

    // Update borrowed_books table
    $update = mysqli_query($conn, "
        UPDATE borrowed_books 
        SET status = 'returned', returned_at = NOW()
        WHERE id = $borrow_id AND user_id = $user_id AND status = 'borrowed'
    ");

    if ($update) {
        header("Location: returnBooks.php?success=1");
        exit;
    } else {
        die("Return failed: " . mysqli_error($conn));
    }
}

// Fetch books currently borrowed by this user
$booksQuery = mysqli_query($conn, "
    SELECT 
        br.id,
        b.title,
        br.borrowed_at
    FROM borrowed_books br
    JOIN books b ON br.book_id = b.id
    WHERE br.user_id = $user_id AND br.status = 'borrowed'
    ORDER BY br.borrowed_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="user-info">
                <h3>Welcome, <?php echo htmlspecialchars($userName); ?></h3>
                <p class="user-role"><?php echo htmlspecialchars($userRole); ?></p>
            </div>

            <nav class="main-nav">
                <ul>
                    <li><a href="userDashboard.php">Dashboard</a></li>
                    <li><a href="browse-book.php">Browse Books</a></li>
                    <li><a href="returnBooks.php" class="active">Return Books</a></li>
                    <li><a href="profile.php">Profile</a></li>
                </ul>
            </nav>

            <div class="logout-section">
                <a href="../index.php" class="logout-btn">Logout</a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <h1>Return Borrowed Books</h1>

            <?php if (isset($_GET['success'])): ?>
                <p class="success-msg">Book returned successfully.</p>
            <?php endif; ?>

            <table class="borrow-table">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Borrow Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($booksQuery) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($booksQuery)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= date('Y-m-d', strtotime($row['borrowed_at'])) ?></td>
                                <td>
                                    <a href="returnBooks.php?id=<?= $row['id'] ?>" onclick="return confirm('Return this book?')"
                                        class="btn-return">
                                        Return
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align:center;">You have no borrowed books.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>

    </div>

</body>

</html>