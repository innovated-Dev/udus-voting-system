
<?php
session_start();
header('Content-Type: application/json');

include '../app/config/connect.php';
include '../app/controllers/VotingController.php';
include '../app/controllers/CandidateController.php';

// Check if user is logged in
if (!isUserLoggedIn()) {
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$admissionNo = getCurrentUserAdmission();
$votes = getUserVotes($conn, $admissionNo);

if (empty($votes)) {
    echo json_encode(['voted' => false]);
} else {
    $formattedVotes = [];
    foreach ($votes as $vote) {
        $formattedVotes[] = [
            'position' => $vote['position_title'],
            'candidate' => $vote['candidate_name']
        ];
    }
    
    echo json_encode([
        'voted' => true,
        'votes' => $formattedVotes
    ]);
}

$conn->close();
?>