<?php
session_start();
header('Content-Type: text/plain');

include '../app/config/connect.php';
include '../app/controllers/VotingController.php';
include '../app/controllers/CandidateController.php';

// Check if user is logged in
if (!isUserLoggedIn()) {
    echo 'not_logged_in';
    exit();
}

// Validate POST data
if (!isset($_POST['candidate_id']) || !isset($_POST['position_id'])) {
    echo 'invalid_data';
    exit();
}

$admissionNo = getCurrentUserAdmission();
$candidateId = intval($_POST['candidate_id']);
$positionId = intval($_POST['position_id']);

// Submit the vote
$result = submitVote($conn, $admissionNo, $positionId, $candidateId);

// Return result
echo $result;

$conn->close();
?>