<?php
session_start();
include '../app/config/connect.php';
include '../app/controllers/AuthController.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admissionSuffix = trim($_POST['admissionNo']);
    $password = trim($_POST['password']);

     $admissionNo = "25/310/" . $admissionSuffix;

    // Check if it's admin login
    echo "🔍 Checking admin login...\n";
    if (isAdminLogin($admissionNo, $password)) {
        createAdminSession();
        echo "<script>alert('Welcome Admin!'); window.location.href='admin.php';</script>";
        exit();
    }

    // Student login (Database Check
    $user = findUserForLogin($conn, $admissionNo);

    if ($user) {
        // Check if email is verified
        if (!isEmailVerified($user)) {
            echo "<script>
                alert('Please verify your email before logging in. Check your email for verification OTP.');
                window.location.href='../middleware/verify_email.php?admission=" . $user['admissionNo'] . "';
            </script>";
            exit();
        }
        
        // Verify password
        if (verifyUserPassword($password, $user['password'])) {
            createStudentSession($user);

         echo "<script>alert('Login successful!'); window.location.href='../middleware/dashboard.php';</script>";
            exit();
        } else {
            echo "<script>alert('Invalid admission number or password!'); window.history.back();</script>";
            exit();
        }
    } else {
        // Check if ANY users exist
        $checkUsers = $conn->query("SELECT COUNT(*) as total FROM users");
        $totalUsers = $checkUsers->fetch_assoc()['total'];
        echo "Total users in database: $totalUsers\n";
        
        echo "<script>alert('User not found! Please sign up first.');</script>";
        exit();
    }
} else {
    echo "❌ No form submission detected\n";
    echo "Request Method: " . $_SERVER["REQUEST_METHOD"] . "\n";
}


// Close connection
$conn->close();

// Include the view
include '../views/login_view.php';
?>




  
   


