<?php
session_start();
include '../app/config/connect.php';
include '../app/controllers/AuthController.php';

// Handle form request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/signup.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admissionSuffix = trim($_POST['admissionNo']);
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    
    // Format admission number
    $admissionNo = formatAdmissionNumber($admissionSuffix);
    
    // Validate admission number format
    if (!validateAdmissionFormat($admissionNo)) {
        echo "<script>alert('Invalid admission number format! It must be 25/310/ followed by 3 digits'); window.history.back();</script>";
        exit();
    }
    
    // Validate email format
    if (!validateEmail($email)) {
        echo "<script>alert('Please enter a valid email address!'); window.history.back();</script>";
        exit();
    }
    
    // Check password match
    if (!validatePasswordMatch($password, $confirmPassword)) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }
    
    // Check password length
    if (!validatePasswordLength($password, 6)) {
        echo "<script>alert('Password must be at least 6 characters long!'); window.history.back();</script>";
        exit();
    }
    
    // Check if admission number already exists
    if (checkAdmissionExists($conn, $admissionNo)) {
        echo "<script>alert('This admission number is already registered!'); window.history.back();</script>";
        exit();
    }
    
    // Check if email already exists
    if (checkEmailExists($conn, $email)) {
        echo "<script>alert('This email is already registered!'); window.history.back();</script>";
        exit();
    }
    
    // Generate OTP
    $otp = generateVerificationOTP();
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create user account
        if (!createUser($conn, $admissionNo, $fullname, $email, $password)) {
            throw new Exception("Failed to create account: " . $conn->error);
        }
        
        // Store OTP for verification
        if (!storeVerificationOTP($conn, $admissionNo, $email, $otp)) {
            throw new Exception("Failed to generate OTP: " . $conn->error);
        }
        
        // Send OTP email
        if (sendVerificationEmail($email, $fullname, $otp)) {
            $conn->commit();
            setVerificationSession($admissionNo, $email);
            echo "<script>
                alert('✅ Registration successful! Please check your email for verification OTP.');
                window.location.href='../middleware/verify_email.php';
            </script>";
        } else {
            // Even if email fails, continue for testing
            $conn->commit();
            setVerificationSession($admissionNo, $email, $otp);
            echo "<script>
                alert('⚠️ Registration successful! OTP: $otp (Check email or use this code)');
                window.location.href='../middleware/verify_email.php';
            </script>";
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>
            alert('❌ Registration failed: " . $e->getMessage() . "');
            window.history.back();
        </script>";
    }
}

// Close connection
$conn->close();
?>

