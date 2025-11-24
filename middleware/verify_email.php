<?php
session_start();
include '../app/config/connect.php';
include '../app/controllers/AuthController.php';

// Debug OTP display (for development)
if (isset($_SESSION['debug_otp'])) {
    echo "<script>console.log('Debug OTP: " . $_SESSION['debug_otp'] . "');</script>";
}

// Check if verification session exists
if (!isset($_SESSION['verify_admission']) || !isset($_SESSION['verify_email'])) {
    header("Location: signup_view.php");
    exit();
}

$admissionNo = $_SESSION['verify_admission'];
$email = $_SESSION['verify_email'];

// ========== VERIFY OTP REQUEST HANDLER ==========
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle OTP array from form
    $otpDigits = $_POST['otp'] ?? [];
    
    // Combine array digits into single string
    if (is_array($otpDigits)) {
        $otp = implode('', $otpDigits);  // ['1','2','3','4','5','6'] → '123456'
    } else {
        $otp = trim($_POST['otp']);
    }
    
    if (empty($otp) || strlen($otp) !== 6) {
        echo "<script>alert('Please enter all 6 digits of the OTP code.'); window.history.back();</script>";
        exit();
    }
    
    // Verify OTP using database
    if (verifyEmailOTP($conn, $admissionNo, $otp)) {
        // Mark user email as verified
        if (markEmailAsVerified($conn, $admissionNo)) {
            // Clear verification sessions
            clearVerificationSession();
            
            echo "<script>
                alert('✅ Email verified successfully! You can now login.');
                window.location='../views/login_view.php';
            </script>";
        } else {
            echo "<script>
                alert('❌ Verification successful but failed to update account. Please contact support.');
                window.history.back();
            </script>";
        }
    } else {
        echo "<script>
            alert('❌ Invalid or expired OTP! Please check the code or request a new one.');
            window.history.back();
        </script>";
    }
    
    exit();
}

// ========== RESEND OTP REQUEST HANDLER ==========
if (isset($_GET['resend'])) {
    // Get user details for email
    $user = findUserForLogin($conn, $admissionNo);
    $fullname = $user ? $user['fullname'] : 'Student';
    
    // Delete old OTPs
    deleteOldVerificationOTPs($conn, $admissionNo);
    
    // Generate new OTP
    $newOTP = generateVerificationOTP();
    
    // Store new OTP in database
    if (storeVerificationOTP($conn, $admissionNo, $email, $newOTP)) {
        // Send email
        if (sendVerificationEmail($email, $fullname, $newOTP)) {
            // For development, store debug OTP
            $_SESSION['debug_otp'] = $newOTP;
            
            echo "<script>
                alert('✅ New OTP sent to your email! Check your inbox.');
                window.location='../views/verify_email_view.php';
            </script>";
        } else {
            echo "<script>
                alert('⚠️ OTP generated but email failed to send. Check console for OTP.');
                window.location='../views/verify_email_view.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('❌ Failed to generate new OTP. Please try again.');
            window.history.back();
        </script>";
    }
    
    exit();

// Close connection
$conn->close();
}


include '../views/verify_email_view.php';

