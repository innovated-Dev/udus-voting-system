<?php

// Check if user has already voted
function hasUserVoted($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT COUNT(*) as voted_count FROM votes WHERE admissionNo = ?");
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    return $data['voted_count'] > 0;
}

// Get all positions with their candidates
function getPositionsWithCandidates($conn) {
    $query = "
        SELECT p.id as position_id, p.title, p.description, c.id as candidate_id, c.name 
        FROM positions p 
        LEFT JOIN candidates c ON p.id = c.position_id 
        ORDER BY p.id, c.name
    ";
    
    $result = $conn->query($query);
    
    if (!$result) {
        die("Database error: " . $conn->error);
    }
    
    $positions = [];
    $total_positions = 0;
    
    while ($row = $result->fetch_assoc()) {
        if (!isset($positions[$row['title']])) {
            $positions[$row['title']] = [
                'position_id' => $row['position_id'],
                'description' => $row['description'],
                'candidates' => []
            ];
            $total_positions++;
        }
        if ($row['candidate_id']) {
            $positions[$row['title']]['candidates'][] = [
                'id' => $row['candidate_id'],
                'name' => $row['name']
            ];
        }
    }
    
    return [
        'positions' => $positions,
        'total_positions' => $total_positions
    ];
}

// Check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['admissionNo']);
}



// Get user session data
function getUserSessionData() {
    return [
        'fullname' => $_SESSION['fullname'] ?? '',
        'admissionNo' => $_SESSION['admissionNo'] ?? ''
    ];
}

?>