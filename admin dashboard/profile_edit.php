<?php
session_start();
require_once("connect.php");
require_once("header.php");
require_once("sidebar.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user']['uid'];

// Fetch user data from database
try {
    $stmt = $pdo->prepare("SELECT * FROM userinfo WHERE uid = :uid");
    $stmt->execute(['uid' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found");
    }

    // Handle profile image (stored as longblob)
    $profile_image = "images/user.png"; // Fallback image
    if (!empty($user['p_image'])) {
        $profile_image = "data:image/jpeg;base64," . base64_encode($user['p_image']);
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    // Handle profile image upload
    $p_image = $user['p_image']; // Default to existing image
    if (isset($_FILES['p_image']) && $_FILES['p_image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp = file_get_contents($_FILES['p_image']['tmp_name']);
        if ($image_tmp !== false) {
            $p_image = $image_tmp; // Store the binary data directly
        } else {
            echo "Failed to read image file.";
        }
    }

    // Update user data in the database
    try {
        $update_stmt = $pdo->prepare("UPDATE userinfo SET username = :username, email = :email, password = :password, address = :address, p_image = :p_image WHERE uid = :uid");
        $update_stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'address' => $address,
            'p_image' => $p_image,
            'uid' => $user_id
        ]);

        // Update session data
        $_SESSION['user'] = [
            'uid' => $user_id,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'address' => $address,
            'type' => $user['type']
        ];

        // Redirect back to profile.php after successful update
        header("Location: profile.php");
        exit();
    } catch (PDOException $e) {
        die("Update failed: " . $e->getMessage());
    }
}
?>

<main>
    <h1>Admin Profile</h1>
    <div class="profile-form">
        <form method="POST" enctype="multipart/form-data">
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
                        <input type="file" name="p_image" class="imgform" accept="image/*" />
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
                        <div class="label">Password</div>
                        <input type="text" name="password" value="<?php echo htmlspecialchars($user['password']); ?>" required />
                    </div>
                </div>
                <div class="detail">
                    <div>
                        <div class="label">Address</div>
                        <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>" />
                    </div>
                </div>
                <div class="detail">
                    <div>
                        <div class="label">Account Type</div>
                        <div class="value"><?php echo htmlspecialchars($user['type']); ?></div>
                    </div>
                </div>
            </div>

            <div class="edit-action-btns">
                <input type="submit" value="Save Change" class="save-profile-btn">
                <a href="profile.php" class="cancel-profile-btn">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php 
include("right-section.php");
?>

<script src="js/orders.js"></script>
<script src="js/index.js"></script>