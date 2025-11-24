<?php
session_start();

// Check if OTP was verified
if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['reset_admissionNo'])) {
    header('Location: ../middleware/forgot_password.php');
    exit();
}

include '../app/config/connect.php';
include '../app/controllers/AuthController.php';

$error = '';
$success = '';

// GET USER DATA FROM SESSION
$admissionNo = $_SESSION['reset_admissionNo'];
$email = $_SESSION['reset_email'];

// Get full user details
$user = findUserByAdmissionNo($conn, $admissionNo);
$fullname = $user ? $user['fullname'] : 'User';

// Handle password reset
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    $admissionNo = $_SESSION['reset_admissionNo'];
    
    // Validate passwords
    if (strlen($newPassword) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // Update password
        if (updateUserPassword($conn, $admissionNo, $newPassword)) {
            // Clear reset session
            unset($_SESSION['reset_admissionNo']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['otp_verified']);
            unset($_SESSION['test_otp']);
            
            $success = "Password reset successful! Redirecting to login...";
            header("refresh:2;url=../views/login_view.php");
        } else {
            $error = "Failed to reset password. Please try again.";
        }
    }
}

$conn->close();

// Include the view (variables are now available)
include '../views/reset_password_view.php';
?>