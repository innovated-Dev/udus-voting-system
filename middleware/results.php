<?php
session_start();
include '../app/config/connect.php';
include '../app/controllers/AdminController.php';

// Check if user is admin
if (!isAdmin()) {
    echo "<script>alert('Access denied!'); window.location='index.html';</script>";
    exit();
}

// Get election statistics
$total_votes = getTotalVotes($conn);
$total_voters = getTotalVoters($conn);
$turnout_percentage = calculateTurnout($total_votes, $total_voters);

// Get voting results
$results = getVotingResults($conn);

// Group results by position
$position_results = groupResultsByPosition($results);

// Close connection
$conn->close();

// Include the view
include '../views/results_view.php';

 
