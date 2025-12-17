<!-- Error handling -->
<?php
session_start();

$errors  = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>
    <div class="logo"> 
        <i class="fa-solid fa-book-open"></i> 
        <h1>
            <span class="word-bounce">Library</span>
            <span class="word-bounce title-word">Management</span>
            <span class="word-bounce title-word">System</span>
        </h1>
    </div> 
</header>

<!--Login form-->
    <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm)?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="email" placeholder="Email" value="<?= $_COOKIE['email'] ?? ''?>"required>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <label style="font-size:13px;">
                <button type="submit" name="login">Login</button>
                <p><a href="forgot-pass.php">Forgot Password?</a></p>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>
    </div>

<!--Registration form-->
    <div class="container">
        <div class="form-box <?= isActiveForm('register', $activeForm)?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                <input type="first" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <label style="font-size:13px;">
                <select name="role" required style="color: black;">
                    <option value="">--Select Role--</option>
                    <option value="user" <?= (isset($_COOKIE['role']) && $_COOKIE['role'] == 'user') ? 'selected' : ''?>>User</option>
                    <option value="admin" <?= (isset($_COOKIE['role']) && $_COOKIE['role'] == 'user') ? 'selected' : ''?>>Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
</div>

<script src="script.js"></script>

<footer>
    <p>&copy; 2025 Library Management System</p>
    <p>Designed by: Transplant</p>
    <p>Secure Login Access</p>
</footer>

</body>
</html>