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

/* DASHBOARD COUNTS */

// Total books
$totalBooksQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
$totalBooks = mysqli_fetch_assoc($totalBooksQuery)['total'];

// Available books
$availableBooksQuery = mysqli_query($conn, "SELECT COUNT(*) AS available FROM books WHERE quantity > 0");
$availableBooks = mysqli_fetch_assoc($availableBooksQuery)['available'];

// Borrowed books (by this user)
$borrowedBooksQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS borrowed 
    FROM borrowed_books 
    WHERE user_id = $user_id AND status = 'borrowed'
");

if (!$borrowedBooksQuery) {
    die("Borrowed books query failed: " . mysqli_error($conn));
}

$borrowedBooksRow = mysqli_fetch_assoc($borrowedBooksQuery);
$borrowedBooks = $borrowedBooksRow ? $borrowedBooksRow['borrowed'] : 0;

if (!$borrowedBooksQuery) {
    die("Borrowed books query failed: " . mysqli_error($conn));
}
$borrowedBooksRow = mysqli_fetch_assoc($borrowedBooksQuery);
$borrowedBooks = $borrowedBooksRow ? $borrowedBooksRow['borrowed'] : 0;

/* GET ALL BOOKS (ADDED BY ADMIN) */
$booksQuery = mysqli_query($conn, "
    SELECT books.*, categories.name AS category_name
    FROM books
    LEFT JOIN categories ON books.category_id = categories.id
");

/* BORROW HISTORY */

// If admin → show all users
if ($userRole === 'admin') {
    $historyQuery = mysqli_query($conn, "
        SELECT 
            u.name AS user_name,
            b.title,
            bb.borrowed_at,
            bb.returned_at,
            bb.status
        FROM borrowed_books bb
        JOIN users u ON bb.user_id = u.id
        JOIN books b ON bb.book_id = b.id
        ORDER BY bb.borrowed_at DESC
    ");
} 
// If normal user → show only their history
else {
    $historyQuery = mysqli_query($conn, "
        SELECT 
            b.title,
            bb.borrowed_at,
            bb.returned_at,
            bb.status
        FROM borrowed_books bb
        JOIN books b ON bb.book_id = b.id
        WHERE bb.user_id = $user_id
        ORDER BY bb.borrowed_at DESC
    ");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="user-info">
                <h3>Welcome, <?php echo $userName; ?></h3>
                <p class="user-role"><?php echo $userRole; ?></p>
            </div>

            <nav class="main-nav">
                <ul>
                    <li><a href="userDashboard.php" class="active">Dashboard</a></li>
                    <li><a href="browse-book.php">Browse Books</a></li>
                    <li><a href="returnBooks.php">Return Books</a></li>
                    <li><a href="profile.php">Profile</a></li>
                </ul>
            </nav>

            <div class="logout-section">
                <a href="../index.php" class="logout-btn">Logout</a>
            </div>
        </aside>

        <main class="content">
            <h1>Dashboard Overview</h1>
            <p>Welcome to your personal library dashboard.</p>

            <div class="card-grid">
                <div class="card">
                    <p>Books Borrowed</p>
                    <span class="stat-number"><?php echo $borrowedBooks; ?></span>
                </div>

                <div class="card">
                    <p>Available Books</p>
                    <span class="stat-number"><?php echo $availableBooks; ?></span>
                </div>

                <div class="card">
                    <p>Total Titles</p>
                    <span class="stat-number"><?php echo $totalBooks; ?></span>
                </div>
            </div>

            <h2 style="margin-top:30px;">Borrow History</h2>

            <table class="borrow-table">
                <thead>
                    <tr>
                        <?php if ($userRole === 'admin'): ?>
                            <th>User</th>
                        <?php endif; ?>
                        <th>Book Title</th>
                        <th>Borrowed At</th>
                        <th>Returned At</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($historyQuery) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($historyQuery)): ?>
                            <tr>
                                <?php if ($userRole === 'admin'): ?>
                                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <?php endif; ?>

                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= date("M d, Y h:i A", strtotime($row['borrowed_at'])) ?></td>
                                <td>
                                    <?= $row['returned_at']
                                        ? date("M d, Y h:i A", strtotime($row['returned_at']))
                                        : "-" ?>
                                </td>
                                <td>
                                    <?= $row['status'] === 'borrowed'
                                        ? "<span class='status-unavailable'>Borrowed</span>"
                                        : "<span class='status-available'>Returned</span>" ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $userRole === 'admin' ? 5 : 4 ?>">
                                No borrow history found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

    </div>

    </main>

    </div>
</body>

</html>