<?php
session_start();
require_once("connect.php");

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

// Function to mask sensitive data
function maskData($data, $visibleChars = 0) {
    if (empty($data)) {
        return "Not provided";
    }
    $length = strlen($data);
    return str_repeat('*', max($length - $visibleChars, 4));
}

include 'header.php';
include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
</head>
<body>
    <main>
        <h1>Admin Profile</h1>
        <div class="form">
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
                        <div class="label">Username</div>
                        <div class="value"><?php echo htmlspecialchars($user['username']); ?></div>
                    </div>
                </div>
                <div class="detail">
                    <div>
                        <div class="label">Email</div>
                        <div class="value" data-original="<?php echo htmlspecialchars($user['email']);?>" data-masked="<?php echo maskData($user['email']); ?>">
                            <?php echo maskData($user['email']); ?> 
                            <span class="reveal-btn">Reveal</span>
                        </div>
                    </div>
                </div>
                <div class="detail">
                    <div>
                        <div class="label">Password</div>
                        <div class="value" data-original="<?php echo htmlspecialchars($user['password']); ?>" data-masked="<?php echo maskData($user['password']); ?>">
                            <?php echo maskData($user['password']); ?> 
                            <span class="reveal-btn">Reveal</span>
                        </div>
                    </div>
                </div>
                <div class="detail">
                    <div>
                        <div class="label">Address</div>
                        <div class="value"><?php echo htmlspecialchars($user['address']); ?></div>
                    </div>
                </div>
                <div class="detail">
                    <div>
                        <div class="label">Account Type</div>
                        <div class="value"><?php echo htmlspecialchars($user['type']); ?></div>
                    </div>
                </div>
            </div>
            
            <a href="profile_edit.php" class="edit-profile-btn">Edit Profile</a>
        </div>
    </main>

    <?php include("right-section.php"); ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Reveal functionality for sensitive data
        document.querySelectorAll('.reveal-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const valueElement = this.parentElement;
                const isRevealed = this.textContent === 'Hide';
                
                if (isRevealed) {
                    // Hide the data - show masked version
                    valueElement.textContent = valueElement.dataset.masked;
                    this.textContent = 'Reveal';
                } else {
                    // Reveal the data - show original value
                    valueElement.textContent = valueElement.dataset.original;
                    this.textContent = 'Hide';
                }
                
                // Add space before the button
                valueElement.appendChild(document.createTextNode(' '));
                valueElement.appendChild(this);
            });
        });
    });
    </script>
    <script src="js/orders.js"></script>
    <script src="js/index.js"></script>