<?php
require_once "../config.php";

if (!isset($_GET['id'])) {
    header("Location: manageUsers.php");
    exit;
}

$user_id = (int) $_GET['id'];

// User info
$userQuery = mysqli_query($conn, "
    SELECT name, email, status 
    FROM users 
    WHERE id = $user_id
");
$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    die("User not found.");
}

// Borrowed books
$booksQuery = mysqli_query($conn, "
    SELECT b.title, bb.borrowed_at, bb.returned_at, bb.status
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.user_id = $user_id
    ORDER BY bb.borrowed_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="adminStyle.css">
</head>
<body>

<div class="main-content">
    <h2><?= htmlspecialchars($user['name']) ?> — Borrow History</h2>
    <p>Email: <?= htmlspecialchars($user['email']) ?></p>
    <p>Status: 
        <?= $user['status'] === 'blocked'
            ? "<span class='status-unavailable'>Blocked</span>"
            : "<span class='status-available'>Active</span>" ?>
    </p>

    <table class="borrow-table">
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Borrowed At</th>
                <th>Returned At</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($booksQuery) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($booksQuery)): ?>
                <tr>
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
                <td colspan="4">No records found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="manageUser.php">← Back</a>
</div>

</body>
</html>
