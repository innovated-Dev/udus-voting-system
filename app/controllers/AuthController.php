<?php
// ========== PHPMAILER SETUP ==========
$__DIR__ = dirname(__FILE__, 3);

// Load Composer autoloader
require_once $__DIR__ . '\vendor\autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load email config
require_once $__DIR__ . '\app\config\email.php';

// ========== ADMIN CREDENTIALS ==========
define('ADMIN_ADMISSION_NO', 'ADMIN001');
define('ADMIN_PASSWORD', 'admin123');
define('ADMIN_FULLNAME', 'System Administrator');

// ========== LOGOUT ==========
function logoutUser() {
    session_destroy();
}

// ========== LOGIN ==========
function isAdminLogin($admissionNo, $password) {
    return $admissionNo === ADMIN_ADMISSION_NO && $password === ADMIN_PASSWORD;
}

function createAdminSession() {
    $_SESSION['admissionNo'] = ADMIN_ADMISSION_NO;
    $_SESSION['fullname'] = ADMIN_FULLNAME;
    $_SESSION['role'] = 'admin';
    $_SESSION['user'] = [
        'admissionNo' => ADMIN_ADMISSION_NO,
        'fullname' => ADMIN_FULLNAME,
        'role' => 'admin'
    ];
}

function findUserForLogin($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE admissionNo = ? LIMIT 1");
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    $stmt->close();
    return false;
}

function isEmailVerified($user) {
    return isset($user['email_verified']) && $user['email_verified'] == 1;
}

function verifyUserPassword($inputPassword, $storedPassword) {
    // Plain text comparison (TODO: update to password_verify() when using hashed passwords)
    return $inputPassword === $storedPassword;
}

function createStudentSession($user) {
    $_SESSION['admissionNo'] = $user['admissionNo'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user'] = $user;
}


// Require login for protected pages
function requireLogin() {
    if (!isUserLoggedIn()) {
        header('Location: ../views/login_view.php');
        exit();
    }
}


// ========== SIGN UP VALIDATION ==========
function formatAdmissionNumber($suffix) {
    return "25/310/" . $suffix;
}

function validateAdmissionFormat($admissionNo) {
    return preg_match('/^25\/310\/\d{3}$/', $admissionNo);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePasswordMatch($password, $confirmPassword) {
    return $password === $confirmPassword;
}

function validatePasswordLength($password, $minLength = 6) {
    return strlen($password) >= $minLength;
}

function checkAdmissionExists($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE admissionNo = ?");
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

function checkEmailExists($conn, $email) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

// ========== DATABASE OPERATIONS ==========
function createUser($conn, $admissionNo, $fullname, $email, $password) {
    $stmt = $conn->prepare("INSERT INTO users (admissionNo, fullname, email, password, role, email_verified) VALUES (?, ?, ?, ?, 'student', 0)");
    $stmt->bind_param("ssss", $admissionNo, $fullname, $email, $password);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function storeVerificationOTP($conn, $admissionNo, $email, $otp) {
    $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
    $stmt = $conn->prepare("INSERT INTO email_verification_otp (admissionNo, email, otp_code, expires_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $admissionNo, $email, $otp, $expires);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function markEmailAsVerified($conn, $admissionNo) {
    $stmt = $conn->prepare("UPDATE users SET email_verified = 1 WHERE admissionNo = ?");
    $stmt->bind_param("s", $admissionNo);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

// ========== OTP GENERATION ==========
function generateVerificationOTP() {
    return sprintf("%06d", mt_rand(1, 999999));
}


function generatePasswordResetOTP() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

// ========== EMAIL SENDING WITH PHPMAILER ==========
function sendVerificationEmail($email, $name, $otp) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        
        // SSL options for localhost development
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, $name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'UDUS Voting System - Email Verification OTP';
        
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #4caf50; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { padding: 30px; background: #f9f9f9; }
                .otp-box { background: white; border: 3px solid #4caf50; padding: 25px; text-align: center; margin: 20px 0; border-radius: 10px; }
                .otp-code { font-size: 42px; font-weight: bold; color: #4caf50; letter-spacing: 8px; font-family: monospace; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; background: #f1f1f1; border-radius: 0 0 10px 10px; }
                .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎓 UDUS Online Voting System</h1>
                    <h2>Email Verification Required</h2>
                </div>
                <div class='content'>
                    <h3>Hello $name,</h3>
                    <p>Welcome to UDUS Online Voting System! To complete your registration and activate your account, please verify your email address using the OTP below:</p>
                    
                    <div class='otp-box'>
                        <div class='otp-code'>$otp</div>
                        <p style='margin-top: 15px; font-size: 14px; color: #666;'><strong>⏰ Valid for 30 minutes</strong></p>
                    </div>
                    
                    <div class='warning'>
                        <strong>⚠️ Important:</strong> You must verify your email before you can login and participate in student union elections.
                    </div>
                    
                    <p>If you didn't create this account, please ignore this email.</p>
                </div>
                <div class='footer'>
                    <p>Usmanu Danfodiyo University Sokoto - Student Union Government<br>
                    &copy; 2024 UDUS Voting System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->AltBody = "Hello $name,\n\nYour UDUS Voting System verification OTP is: $otp\n\nThis OTP is valid for 30 minutes.\n\nIf you didn't create this account, please ignore this email.";
        
        $mail->send();
        error_log("✅ Verification email sent successfully to: $email");
        return true;
        
    } catch (Exception $e) {
        error_log("❌ Email sending failed: {$mail->ErrorInfo}");
        error_log("📧 OTP for $email: $otp");
        return false;
    }
}

function sendPasswordResetEmail($email, $name, $otp) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        
        // SSL options for localhost
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, $name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'UDUS Voting System - Password Reset OTP';
        
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: #dc3545; color: white; padding: 30px; text-align: center; }
                .content { padding: 30px; }
                .otp-box { background: #f8f9fa; border: 3px solid #dc3545; padding: 25px; text-align: center; margin: 20px 0; border-radius: 10px; }
                .otp-code { font-size: 42px; font-weight: bold; color: #dc3545; letter-spacing: 8px; font-family: monospace; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; background: #f8f9fa; }
                .warning { background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎓 UDUS Online Voting System</h1>
                    <h2>Password Reset Verification</h2>
                </div>
                <div class='content'>
                    <h3>Hello $name,</h3>
                    <p>You requested to reset your password. Use the OTP below to verify your identity:</p>
                    
                    <div class='otp-box'>
                        <div class='otp-code'>$otp</div>
                        <p style='margin-top: 15px; font-size: 14px; color: #666;'><strong>⏰ Valid for 10 minutes</strong></p>
                    </div>
                    
                    <div class='warning'>
                        <strong>🔒 Security Notice:</strong> If you didn't request this password reset, please ignore this email and ensure your account is secure.
                    </div>
                </div>
                <div class='footer'>
                    <p>Usmanu Danfodiyo University Sokoto - Student Union Government<br>
                    &copy; 2024 UDUS Voting System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->AltBody = "Hello $name,\n\nYour password reset OTP is: $otp\n\nThis OTP is valid for 10 minutes.";
        
        $mail->send();
        error_log("✅ Password reset email sent successfully to: $email");
        return true;
        
    } catch (Exception $e) {
        error_log("❌ Password reset email failed: {$mail->ErrorInfo}");
        error_log("📧 Reset OTP for $email: $otp");
        return false;
    }
}

function markPasswordResetOTPUsed($conn, $admissionNo, $otp) {
    $stmt = $conn->prepare("UPDATE password_reset_otp SET used = 1 WHERE admissionNo = ? AND otp_code = ?");
    $stmt->bind_param("ss", $admissionNo, $otp);
    $stmt->execute();
    $stmt->close();
}

function updateUserPassword($conn, $admissionNo, $newPassword) {
    // Store as plain text (for school project)
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE admissionNo = ?");
    $stmt->bind_param("ss", $newPassword, $admissionNo);  // No hashing!
    
    $result = $stmt->execute();
    $stmt->close();
    
    return $result;
}

// ========== SESSION MANAGEMENT ==========
function setVerificationSession($admissionNo, $email, $debugOTP = null) {
    $_SESSION['verify_admission'] = $admissionNo;
    $_SESSION['verify_email'] = $email;
    
    // Store OTP in session for development/testing
    if ($debugOTP !== null) {
        $_SESSION['debug_otp'] = $debugOTP;
    }
}

function clearVerificationSession() {
    unset($_SESSION['verify_admission']);
    unset($_SESSION['verify_email']);
    unset($_SESSION['debug_otp']);
}

function setResetSession($admissionNo, $email, $fullname, $debugOTP = null) {
    $_SESSION['reset_admission'] = $admissionNo;
    $_SESSION['reset_email'] = $email;
    $_SESSION['reset_fullname'] = $fullname;
    
    if ($debugOTP !== null) {
        $_SESSION['debug_otp'] = $debugOTP;
    }
}

function hasValidResetSession() {
    return isset($_SESSION['reset_admission']) && 
           isset($_SESSION['reset_email']) && 
           isset($_SESSION['reset_fullname']);
}

function getResetSessionData() {
    if (!hasValidResetSession()) {
        return false;
    }
    
    return [
        'admissionNo' => $_SESSION['reset_admission'],
        'email' => $_SESSION['reset_email'],
        'fullname' => $_SESSION['reset_fullname']
    ];
}

// ========== EMAIL VERIFICATION ==========
function verifyEmailOTP($conn, $admissionNo, $otp) {

    $stmt = $conn->prepare("
    SELECT id, expires_at 
    FROM email_verification_otp 
    WHERE admissionNo = ? 
    AND otp_code = ? 
    AND (verified = 0 OR verified IS NULL)
    AND expires_at > NOW()
    ORDER BY created_at DESC 
    LIMIT 1
");

    $stmt->bind_param("ss", $admissionNo, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $otp_data = $result->fetch_assoc();
        
        // Mark OTP as verified
        $update_stmt = $conn->prepare("UPDATE email_verification_otp SET verified = 1 WHERE id = ?");
        $update_stmt->bind_param("i", $otp_data['id']);
        $success = $update_stmt->execute();
        $update_stmt->close();
        
        $stmt->close();
        return $success;
    }
    
    $stmt->close();
    return false;
}

// ========== RESEND OTP ==========
function deleteOldOtps($conn, $admissionNo) { 
    $stmt = $conn->prepare("DELETE FROM email_verification_otp WHERE admissionNo = ?");
    $stmt->bind_param("s", $admissionNo);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function resendVerificationOTP($conn, $admissionNo, $email, $fullname) {
    // Delete old OTPs
    deleteOldOtps($conn, $admissionNo);
    
    // Generate new OTP
    $new_otp = generateVerificationOTP();
    
    // Store new OTP
    if (storeVerificationOTP($conn, $admissionNo, $email, $new_otp)) {
        // Send email
        if (sendVerificationEmail($email, $fullname, $new_otp)) {
            return ['success' => true, 'otp' => null];
        } else {
            // Email failed, return OTP for fallback
            return ['success' => true, 'otp' => $new_otp];
        }
    }
    
    return ['success' => false, 'otp' => null];
}

// ========== PASSWORD RESET ==========
function findUserByAdmissionNo($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE admissionNo = ? LIMIT 1");
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    $stmt->close();
    return false;
}

function storePasswordResetOTP($conn, $admissionNo, $email, $otp) {
    $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $stmt = $conn->prepare("INSERT INTO password_reset_otp (admissionNo, email, otp_code, expires_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $admissionNo, $email, $otp, $expires);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function verifyPasswordResetOTP($conn, $admissionNo, $otp) {
    $stmt = $conn->prepare("SELECT id FROM password_reset_otp WHERE admissionNo = ? AND otp_code = ? AND used = 0 AND expires_at > NOW()");
    $stmt->bind_param("ss", $admissionNo, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $otp_data = $result->fetch_assoc();
        $stmt->close();
        return $otp_data['id'];
    }
    
    $stmt->close();
    return false;
}

function markOTPAsUsed($conn, $otpId) {
    $stmt = $conn->prepare("UPDATE password_reset_otp SET used = 1 WHERE id = ?");
    $stmt->bind_param("i", $otpId);
    $success = $stmt->execute();
    $stmt->close();
    return $success;
}

function setOTPVerifiedSession() {
    $_SESSION['otp_verified'] = true;
}

function isOTPVerified() {
    return isset($_SESSION['otp_verified']) && $_SESSION['otp_verified'] === true;
}

?>