<?php
session_start();
require_once("connect.php"); // Include database connection

try {
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Prepare the SQL statement to prevent SQL injection
        $sql = "SELECT * FROM userinfo WHERE email = :email AND password = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email, 'password' => $password]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // Store user information in the session
            $_SESSION['user'] = [
                'uid' => $result['uid'], // Store user ID
                'username' => $result['username'], // Store username
                'email' => $result['email'], // Store email
                'type' => $result['type'], // Store user type (Admin/User)
                'address' => $result['address'] // Store address (if needed)
            ];

            // Check the user's role and redirect accordingly
            if ($result['type'] == 'Admin') {
                header("Location: index.php");
                exit();
            } elseif ($result['type'] == 'User') {
                header("Location: ../customer/index.php");
                exit();
            } else {
                echo "<script>alert('Unknown user role!!');</script>";
            }
        } else {
            echo "<script>alert('Incorrect email or password !!');</script>";
        }
    }
} catch (Exception $e) {
    die("Fail to connect: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- CSS -->
    <link rel="stylesheet" href="css/login.css">
    <title>Login form</title>
</head>
<body>
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                <div class="title-login">Login</div>
                <div class="title-register">Register</div>
            </div>
        </div>
        <!-- LOGIN FORM -->
        <form action="" method="post" class="login-form">
            <div class="input-box">
                <input type="email" name="email" class="input-field" id="log-email" required>
                <label for="log-email" class="label">Email</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" class="input-field" id="log-pass" required>
                <label for="log-pass" class="label">Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="form-cols">
                <div class="col-1"></div>
                <div class="col-2">
                    <a href="#">Forgot password?</a>
                </div>
            </div>
            <div class="input-box">
                <input type="submit" class="btn-submit" name="submit" value="Login" id="SignInBtn">
            </div>
            <div class="switch-form">
                <span>Don't have an account? <a href="signup.php">Register</a></span>
            </div>
        </form>
    </div>
</body>
</html>