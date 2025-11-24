<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include '../app/config/connect.php';
include '../app/controllers/AuthController.php';

// If not POST, show the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    include '../views/forgot_password_view.php';
    exit();
}

// Handle form submission
$admissionNo = trim($_POST['admissionNo']);

// Validate input
if (empty($admissionNo)) {
    echo "<script>alert('❌ Please enter an admission number.'); window.history.back();</script>";
    exit();
}

// Find user by admission number
$user = findUserByAdmissionNo($conn, $admissionNo);

if (!$user) {
    echo "<script>alert('❌ No account found with admission number: " . htmlspecialchars($admissionNo) . "'); window.history.back();</script>";
    exit();
}

// Check if email is verified
if ($user['email_verified'] != 1) {
    echo "<script>
        alert('❌ Your email is not verified. Please verify your email first.');
        window.location.href='../views/login_view.php';
    </script>";
    exit();
}

$email = $user['email'];
$fullname = $user['fullname'];

// Generate OTP
$otp = generatePasswordResetOTP();

// Store OTP in database
if (storePasswordResetOTP($conn, $admissionNo, $email, $otp)) {
    
    // Set session data for OTP verification
    $_SESSION['reset_admissionNo'] = $admissionNo;
    $_SESSION['reset_email'] = $email;
    $_SESSION['test_otp'] = $otp; // For testing
    
    // Send OTP via email (optional)
    sendPasswordResetEmail($email, $fullname, $otp);
    
    echo "<script>
        alert('✅ OTP sent to your email: $email\\n\\nTest OTP: $otp');
        window.location.href='../middleware/verify_password_reset.php';
    </script>";
} else {
    echo "<script>alert('❌ Error generating OTP. Please try again.'); window.history.back();</script>";
}

$conn->close();
?>