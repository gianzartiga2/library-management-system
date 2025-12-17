<?php
require_once "../config.php";


/* BLOCK / UNBLOCK USER */
if (isset($_GET['block'])) {
    $id = $_GET['block'];
    mysqli_query($conn, "UPDATE users SET status='blocked' WHERE id=$id");
}

if (isset($_GET['unblock'])) {
    $id = $_GET['unblock'];
    mysqli_query($conn, "UPDATE users SET status='active' WHERE id=$id");
}

/* DELETE USER (CHECK BORROWED BOOKS FIRST) */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Check if user still has borrowed books
    $check = mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM borrowed_books 
        WHERE user_id = $id AND status = 'borrowed'
    ");

    $row = mysqli_fetch_assoc($check);

    if ($row['total'] > 0) {
        echo "<script>
            alert('Cannot delete user. User still has borrowed books.');
            window.location.href = 'manageUsers.php';
        </script>";
        exit;
    }

    // Safe to delete
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");

    header("Location: manageUsers.php");
    exit;
}

/* FETCH USERS */
$users = mysqli_query($conn, "
    SELECT u.*,
    (SELECT COUNT(*) FROM borrowed_books b 
     WHERE b.user_id = u.id AND b.status='borrowed') AS borrowed_count
    FROM users u
    WHERE role='user'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="adminStyle.css">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">Library Management System</div>
        <nav>
            <ul>
                <li><a href="adminDash.php">DASHBOARD</a></li>
                <li><a href="Books.php">BOOK LISTED</a></li>
                <li class="active"><a href="manageUsers.php">MANAGE USERS</a></li>
                <li><a href="../index.php?logout=true">LOG ME OUT</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <h2>Manage Users</h2>

        <table class="borrow-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Borrowed Books</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= $u['borrowed_count'] ?></td>
                        <td>
                            <?= $u['status'] === 'blocked'
                                ? "<span class='status-unavailable'>Blocked</span>"
                                : "<span class='status-available'>Active</span>" ?>
                        </td>
                        <td>
                            <a href="userBorrowed.php?id=<?= $u['id'] ?>">View</a> |
                            <?php if ($u['status'] === 'active'): ?>
                                <a href="?block=<?= $u['id'] ?>" class="danger">Block</a>
                            <?php else: ?>
                                <a href="?unblock=<?= $u['id'] ?>" class="success">Unblock</a>
                            <?php endif; ?>
                            |
                            <?php if ($u['borrowed_count'] > 0): ?>
                                <span style="color: #999;">Delete</span>
                            <?php else: ?>
                                <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete user?')" class="danger">
                                    Delete
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>

</html>