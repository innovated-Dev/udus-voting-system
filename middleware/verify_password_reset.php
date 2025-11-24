<?php
session_start();

// Check if reset session exists
if (!isset($_SESSION['reset_admissionNo']) || !isset($_SESSION['reset_email'])) {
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


// Handle OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
     // Handle OTP array from form
    $otpDigits = $_POST['otp'] ?? [];
    
    // Combine array digits into single string
    if (is_array($otpDigits)) {
        $otp = implode('', $otpDigits);  // ['1','2','3','4','5','6'] → '123456'
    } else {
        $otp = trim($_POST['otp']);
    }
    $admissionNo = $_SESSION['reset_admissionNo'];

    
    // Verify OTP
    if (verifyPasswordResetOTP($conn, $admissionNo, $otp)) {
        // Mark OTP as used
        markPasswordResetOTPUsed($conn, $admissionNo, $otp);
        
        // Set session flag for password reset
        $_SESSION['otp_verified'] = true;
        
        $success = "OTP verified! Redirecting to password reset...";
        header("refresh:2;url=../middleware/reset_password.php");
    } else {
        $error = "Invalid or expired OTP. Please try again.";
    }
}

// Resend OTP
if (isset($_GET['resend']) && $_GET['resend'] === '1') {
    $admissionNo = $_SESSION['reset_admissionNo'];
    $email = $_SESSION['reset_email'];
    
    $user = findUserByAdmissionNo($conn, $admissionNo);
    
    if ($user) {
        $otp = generatePasswordResetOTP();
        
        if (storePasswordResetOTP($conn, $admissionNo, $email, $otp)) {
            sendPasswordResetEmail($email, $user['fullname'], $otp);
            $_SESSION['test_otp'] = $otp; // For testing
            $success = "New OTP sent to your email!";
        }
    }
}

$conn->close();

// Include the view
include '../views/verify_password_reset_view.php';
?>






