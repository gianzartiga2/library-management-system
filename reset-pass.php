<?php
session_start();
require 'config.php';


if (!isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
    header("Location: forgot-pass.php");
    exit();
}

if (isset($_POST['reset'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_SESSION['email'];

    $stmt = $conn->prepare("UPDATE users SET password = ?, otp_code = NULL, otp_expire = NULL WHERE email = ?");
    $stmt->bind_param("ss", $password, $email);
    $stmt->execute();

    unset($_SESSION['email'], $_SESSION['otp_verified']);
    $_SESSION['msg'] = "Password reset successful. You can login now.";
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="forgot-page">

    <div class="forgot-container">
        <form method="POST">
            <h2>Reset Password</h2>

            <input type="password" name="password" placeholder="Enter new password" required>

            <button type="submit" name="reset">Reset Password</button>

            <p><a href="index.php">← Back to Login</a></p>
        </form>
    </div>

</body>
</html>
