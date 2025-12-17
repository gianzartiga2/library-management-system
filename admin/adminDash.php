<?php
require_once "../config.php";

$current_user_id = isset($_SESSION['login_user_id']) ? $_SESSION['login_user_id'] : 1;

//books count
$bookCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
$bookCountRow = mysqli_fetch_assoc($bookCountQuery);
$totalBooks = $bookCountRow['total'];

//users registered user
$standardUserCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS total_standard_users FROM users WHERE role = 'user'");
if ($standardUserCountQuery) {
    $standardUserCountRow = mysqli_fetch_assoc($standardUserCountQuery);
    $totalStandardUsers = $standardUserCountRow['total_standard_users'];
} else {
    $totalStandardUsers = 0;
}

//book listed
$borrowedBooksQuery = mysqli_query($conn, "
    SELECT 
        b.title AS book_title,
        b.author AS author,
        u.name AS user_name,
        br.borrowed_at,
        br.returned_at,
        br.status
    FROM borrowed_books br
    JOIN books b ON br.book_id = b.id
    JOIN users u ON br.user_id = u.id
    WHERE br.status = 'returned'
    ORDER BY br.returned_at DESC
");

if (!$borrowedBooksQuery) {
    die('Query Failed: ' . mysqli_error($conn));
}

//Listed Categories Count
$categoryCountQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT category_id) AS total_categories FROM books WHERE category_id IS NOT NULL");
if ($categoryCountQuery) {
    $categoryCountRow = mysqli_fetch_assoc($categoryCountQuery);
    $totalCategories = $categoryCountRow['total_categories'];
} else {
    $totalCategories = 0;
}

//Time books Issued Count
$issuedCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS total_issued FROM borrowed_books WHERE status = 'borrowed'");
if ($issuedCountQuery) {
    $issuedCountRow = mysqli_fetch_assoc($issuedCountQuery);
    $totalIssued = $issuedCountRow['total_issued'];
} else {
    $totalIssued = 0;
}

//Time Books returned count
$returnedCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS total_returned FROM borrowed_books WHERE status = 'returned'");
if ($returnedCountQuery) {
    $returnedCountRow = mysqli_fetch_assoc($returnedCountQuery);
    $totalReturned = $returnedCountRow['total_returned'];
} else {
    $totalReturned = 0;
}

//authors count
$authorCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS total_authors FROM authors");
if ($authorCountQuery) {
    $authorCountRow = mysqli_fetch_assoc($authorCountQuery);
    $totalAuthors = $authorCountRow['total_authors'];
} else {
    $totalAuthors = 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="adminStyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <div class="sidebar">
        <div class="logo">Library Management System</div>
        <nav>
            <ul>
                <li class="active"><a href="adminDash.php">DASHBOARD</a></li>
                <li><a href="Books.php">BOOK LISTED</a></li>
                <li><a href="manageUser.php">MANAGE USERS</a></li>
                <li><a href="../index.php?logout=true">LOG ME OUT</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>ADMIN DASHBOARD</h1>
        </div>

        <div class="dashboard-container">

            <div class="card-row">
                <div class="card">
                    <div class="count"><?= $totalBooks ?></div>
                    <div class="label">Books Listed</div>
                </div>

                <div class="card">
                    <div class="count"><?= $totalIssued ?></div>
                    <div class="label">Times Book Issued</div>
                </div>

                <div class="card">
                    <div class="count"><?= $totalReturned ?></div>
                    <div class="label">Times Books Returned</div>
                </div>
            </div>

            <div class="card-row">
                <div class="card">
                    <div class="count"><?= $totalStandardUsers ?></div>
                    <div class="label">Registered Users</div>
                </div>

                <div class="card">
                    <div class="count"><?= $totalAuthors ?></div>
                    <div class="label">Author</div>
                </div>

                <div class="card">
                    <div class="count"><?= $totalCategories ?></div>
                    <div class="label">Listed Categories</div>
                </div>
            </div>

            <div class="borrowed-books-section">
                <h2>Returned Books</h2>
                <table class="borrow-table">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Borrowed By</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($borrowedBooksQuery) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($borrowedBooksQuery)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['book_title']) ?></td>
                                    <td><?= htmlspecialchars($row['author'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                                    <td><?= date('Y-m-d', strtotime($row['borrowed_at'])) ?></td>
                                    <td><?= date('Y-m-d', strtotime($row['returned_at'])) ?></td>
                                    <td>
                                        <span class="status-returned">Returned</span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">
                                    No returned books yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

</body>

</html>