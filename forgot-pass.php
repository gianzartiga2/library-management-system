<?php
session_start();
require 'config.php';

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $otp = rand(100000, 999999);
        $expires = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $stmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expire = ? WHERE email = ?");
        $stmt->bind_param("sss", $otp, $expires, $email);
        $stmt->execute();

        // Send OTP via Gmail SMTP
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'lawinagitraz@gmail.com';
            $mail->Password   = 'sukm nylx yknl bhfc';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('lawinagitraz@gmail.com', 'Library System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = "Your OTP code is <b>$otp</b>. It expires in 10 minutes.";

            $mail->send();
            $_SESSION['email'] = $email;
            header("Location: verify-otp.php");
            exit();
        } catch (Exception $e) {
            $_SESSION['msg'] = "OTP could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $_SESSION['msg'] = "Email not registered.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="forgot-page">
    <div class="forgot-container">
        <form method="POST">
            <h2>Forgot Password</h2>
            <p><?= $_SESSION['msg'] ?? "" ?></p>
            <input type="email" name="email" placeholder="Enter your registered email" required>
            <button type="submit" name="submit">Send OTP</button>
            <p><a href="index.php">← Back to Login</a></p>
        </form>
    </div>
</body>
</html>
