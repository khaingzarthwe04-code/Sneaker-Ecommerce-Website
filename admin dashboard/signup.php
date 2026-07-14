<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- CSS -->
    <link rel="stylesheet" href="css/signup.css">
    <title>Register Form</title>
</head>
<body>
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                <div class="title-login">Register</div>
            </div>
        </div>
        <!-- SIGN UP FORM -->
        <form action="" method="post" enctype="multipart/form-data" class="login-form">
            <div class="input-box">
                <input type="text" name="username" class="input-field" id="reg-name" required>
                <label for="reg-name" class="label">Username</label>
                <i class='bx bx-user icon'></i>
            </div>
            <div class="input-box">
                <input type="email" name="email" class="input-field" id="reg-email" required>
                <label for="reg-email" class="label">Email</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" class="input-field" id="reg-pass" required>
                <label for="reg-pass" class="label">Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="input-box">
                <input type="text" name="address" class="input-field" id="reg-address" required>
                <label for="reg-address" class="label">Address</label>
                <i class='bx bx-home icon'></i>
            </div>
            <div class="form-cols">
                <div class="col-1">
                    <input type="checkbox" id="agree" required>
                    <label for="agree"> I agree to terms & conditions</label>
                </div>
                <div class="col-2"></div>
            </div>
            <div class="input-box">
                <input type="submit" class="btn-submit" name="submit" value="Sign Up" id="SignInBtn">
            </div>
            <div class="switch-form">
                <span>Already have an account? <a href="login.php">Login</a></span>
            </div>
        </form>
    </div>

    <?php
    session_start();
    include("connect.php");

    if (isset($_POST['submit'])) {
        // Get form data
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password']; // Keeping as plain text
        $type = 'User';
        $address = $_POST['address'];

        // Handle profile image upload or use default
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
            $image_tmp = $_FILES['profile_image']['tmp_name'];
            $profile_image = file_get_contents($image_tmp);
        } else {
            // Use default image if none uploaded
            $default_image = 'images/user.png';
            $profile_image = file_get_contents($default_image);
        }

        try {
            // Insert user into database with plain text password
            $sql = "INSERT INTO userinfo (username, email, password, type, address, p_image) 
                    VALUES (:username, :email, :password, :type, :address, :p_image)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password); // Plain text password
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':p_image', $profile_image, PDO::PARAM_LOB);
            
            $stmt->execute();

            // Get the newly created user
            $sql = "SELECT * FROM userinfo WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Set session variables
            $_SESSION['user'] = [
                'uid' => $user['uid'],
                'username' => $user['username'],
                'email' => $user['email'],
                'type' => $user['type'],
                'address' => $user['address']
            ];

            // Redirect to customer index
            echo "<script>
                alert('Registration successful!');
                window.location.href = '../customer/index.php';
            </script>";
            
        } catch (PDOException $e) {
            echo "<script>alert('Error: ".$e->getMessage()."');</script>";
        }
    }
    ?>
</body>
</html>