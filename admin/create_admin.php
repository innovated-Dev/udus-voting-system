<?php
include 'connect.php';

// Set your desired admin credentials here
$admin_admissionNo = "ADMIN001";
$admin_password = "admin123"; // Change this to a strong password
$admin_fullname = "Electoral Committee Chairman";

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Check if admin already exists
$check_stmt = $conn->prepare("SELECT id FROM users WHERE admissionNo = ? AND role = 'admin'");
$check_stmt->bind_param("s", $admin_admissionNo);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    echo "Admin account already exists!<br>";
} else {
    // Create admin account
    $stmt = $conn->prepare("INSERT INTO users (admissionNo, fullname, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->bind_param("sss", $admin_admissionNo, $admin_fullname, $hashed_password);
    
    if ($stmt->execute()) {
        echo "✅ Admin account created successfully!<br>";
    } else {
        echo "❌ Error creating admin account: " . $conn->error . "<br>";
    }
    $stmt->close();
}

echo "<h3>Admin Login Details:</h3>";
echo "Admission No: <strong>" . htmlspecialchars($admin_admissionNo) . "</strong><br>";
echo "Password: <strong>" . htmlspecialchars($admin_password) . "</strong><br>";
echo "Role: <strong>Administrator</strong><br><br>";

echo "<a href='index.html' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";

$check_stmt->close();
$conn->close();
?>