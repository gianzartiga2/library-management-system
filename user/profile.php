<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['login_user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = (int) $_SESSION['login_user_id'];

/* GET USER DATA */
$query = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

$message = "";

/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);

    $update = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $update->bind_param("ssi", $name, $email, $user_id);

    if ($update->execute()) {
        $message = "Profile updated successfully!";
        $user['name'] = $name;
        $user['email'] = $email;
    } else {
        $message = "Failed to update profile.";
    }
}

/* CHANGE PASSWORD */
if (isset($_POST['change_password'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $passUpdate = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $passUpdate->bind_param("si", $new_password, $user_id);

    if ($passUpdate->execute()) {
        $message = "Password changed successfully!";
    } else {
        $message = "Failed to change password.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">
    <aside class="sidebar">
        <div class="user-info">
            <h3><?php echo htmlspecialchars($user['name']); ?></h3>
            <p class="user-role"><?php echo htmlspecialchars($user['role']); ?></p>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="userDashboard.php">Dashboard</a></li>
                <li><a href="browse-book.php">Browse Books</a></li>
                <li><a href="returnBooks.php">Return Books</a></li>
                <li><a href="profile.php" class="active">Profile</a></li>
            </ul>
        </nav>

        <div class="logout-section">
            <a href="../index.php" class="logout-btn">Logout</a>
        </div>
    </aside>

    <main class="content">
        <h1>My Profile</h1>

        <?php if ($message): ?>
            <p class="success-msg"><?php echo $message; ?></p>
        <?php endif; ?>

        <!-- PROFILE INFO -->
        <form method="POST" class="profile-form">
            <h3>Account Information</h3>

            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <button type="submit" name="update_profile">Update Profile</button>
        </form>

        <!-- CHANGE PASSWORD -->
        <form method="POST" class="profile-form" style="margin-top:30px;">
            <h3>Change Password</h3>

            <label>New Password</label>
            <input type="password" name="new_password" required>

            <button type="submit" name="change_password">Change Password</button>
        </form>

    </main>
</div>

</body>
</html>
