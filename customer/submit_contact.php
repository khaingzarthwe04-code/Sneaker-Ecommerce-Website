<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $username = filter_var(trim($_POST['username']), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $contact_message = filter_var(trim($_POST['contact_message']), FILTER_SANITIZE_STRING);

    // Validate inputs
    if (empty($username) || empty($email) || empty($contact_message)) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.history.back();</script>";
        exit();
    }

    try {
        // Prepare and execute the SQL query
        $stmt = $pdo->prepare("INSERT INTO contact_us (username, email, contact_message) VALUES (:username, :email, :contact_message)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':contact_message', $contact_message);
        $stmt->execute();

        // Success message
        echo "<script>alert('Your message has been sent successfully!'); window.location.href='contactus.php';</script>";
    } catch (PDOException $e) {
        // Error handling
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.history.back();</script>";
    }
} else {
    // Redirect if accessed directly
    header("Location: contactus.php");
    exit();
}
?>