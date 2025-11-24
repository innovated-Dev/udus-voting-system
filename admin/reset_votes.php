<?php
session_start();
include 'connect.php';

// check admin
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please log in first.'); window.location='index.html';</script>";
    exit();
}
$role = strtolower(trim($_SESSION['user']['role'] ?? ''));
if ($role !== 'admin') {
    echo "<script>alert('Access denied.'); window.location='dashboard.php';</script>";
    exit();
}

// Delete all votes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $conn->query("TRUNCATE TABLE votes");
    if ($res) {
        echo "<script>alert('All votes reset successfully.'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Error resetting votes: " . addslashes($conn->error) . "'); window.location='admin.php';</script>";
    }
    $conn->close();
    exit();
}
?>
