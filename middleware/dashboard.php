<?php
session_start();
include '../app/config/connect.php';
include '../app/controllers/DashboardController.php';
include '../app/controllers/AuthController.php';



// Check if user is logged in
requireLogin();

// Get user session data
$userData = getUserSessionData();
$fullname = $userData['fullname'];

$admissionNo = $userData['admissionNo'];

// Check if user has voted
$has_voted = hasUserVoted($conn, $admissionNo);

// Get positions and candidates
$positionsData = getPositionsWithCandidates($conn);
$positions = $positionsData['positions'];
$total_positions = $positionsData['total_positions'];

// Close connection
$conn->close();

// Include the view
include '../views/dashboard_view.php';
?>

