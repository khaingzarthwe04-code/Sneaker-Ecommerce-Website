<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
include("connect.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user']['uid'];

// Handle form submission BEFORE any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Fetch existing user data
        $stmt = $pdo->prepare("SELECT * FROM userinfo WHERE uid = :uid");
        $stmt->execute(['uid' => $user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            die("User not found");
        }

        // Handle password change (if provided)
        $password = $_POST['password']; 
        // Handle profile image upload
        $p_image = $user['p_image']; // Default to current image
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $image_data = file_get_contents($_FILES['profile_image']['tmp_name']);
            if ($image_data !== false) {
                $p_image = $image_data;
            } else {
                $error = "Failed to upload image";
            }
        }

        if (!isset($error)) {
            // Update user in database
            $stmt = $pdo->prepare("UPDATE userinfo SET 
                                  username = :username, 
                                  email = :email, 
                                  password = :password, 
                                  address = :address, 
                                  p_image = :p_image 
                                  WHERE uid = :uid");
            
            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'address' => $address,
                'p_image' => $p_image,
                'uid' => $user_id
            ]);

            // Update session data
            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['email'] = $email; // Optional, for consistency

            // Redirect to profile page
            header("Location: user_profile.php");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Fetch user data for display (only if no redirect happened)
try {
    $stmt = $pdo->prepare("SELECT * FROM userinfo WHERE uid = :uid");
    $stmt->execute(['uid' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found");
    }

    // Handle profile image (consistent with user_profile.php)
    $profile_image = "images/user.png"; // Match fallback image with user_profile.php
    if (!empty($user['p_image'])) {
        $profile_image = "data:image/jpeg;base64," . base64_encode($user['p_image']);
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Now include navigation and other output files
include('nav.php');
include('head.php');
?>

<body>
<main>
    <div class="p-header"><h1>Edit Profile</h1></div>
    <div class="u-profile_container">
        <div class="form">
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="post" enctype="multipart/form-data">
                <div class="profile-container">
                    <img alt="Profile image" class="profile-image" src="<?php echo htmlspecialchars($profile_image); ?>" />
                    <div class="profile-info">
                        <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                        <div class="badge <?php echo strtolower($user['type']); ?>"><?php echo htmlspecialchars($user['type']); ?></div>
                    </div>
                </div>
                <div class="details-container">
                    <div class="detail">
                        <div>
                            <div class="label">Profile Image</div>
                            <input type="file" name="profile_image" class="imgform" accept="image/*" id="profile_image" />
                        </div>
                    </div>
                    <div class="detail">
                        <div>
                            <div class="label">Username</div>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required />
                        </div>
                    </div>
                    <div class="detail">
                        <div>
                            <div class="label">Email</div>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required />
                        </div>
                    </div>
                    <div class="detail">
                        <div>
                        <div class="label">Enter New Password</div>
                            <input type="password" name="password" value="<?php echo htmlspecialchars($user['password']); ?>" required />
                        </div>
                    </div>
                    <div class="detail">
                        <div>
                            <div class="label">Address</div>
                            <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" />
                        </div>
                    </div>
                </div>
                <div class="edit-action-btns">
                    <button type="submit" class="save-profile-btn">Save Changes</button>
                    <a href="user_profile.php" class="cancel-profile-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileImageInput = document.getElementById('profile_image');
    const profileImage = document.querySelector('.profile-image');
    
    profileImageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(event) {
                profileImage.src = event.target.result;
            };
            
            reader.readAsDataURL(e.target.files[0]);
        }
    });
});
</script>
</body>
<?php include('footer.php'); ?>