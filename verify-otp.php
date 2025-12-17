<?php
session_start();
require 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: forgot-pass.php");
    exit();
}

if (isset($_POST['verify'])) {
    $otp = $_POST['otp'];
    $email = $_SESSION['email'];

    $stmt = $conn->prepare("SELECT otp_code, otp_expire FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($dbOtp, $otpExpire);
    $stmt->fetch();

    if ($otp === $dbOtp && strtotime($otpExpire) > time()) {
        $_SESSION['otp_verified'] = true;
        header("Location: reset-pass.php");
        exit();
    } else {
        $error = "Invalid or expired OTP.";
    }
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
            <h2>Enter OTP</h2>
            <p><?= $error ?? "" ?></p>
            <input type="text" name="otp" placeholder="Enter OTP" required>
            <button type="submit" name="verify">Verify OTP</button>
            <p><a href="index.php">← Back</a></p>
        </form>
    </div>
</body>
</html>