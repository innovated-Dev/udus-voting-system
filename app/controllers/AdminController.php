<?php

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Get total votes count
function getTotalVotes($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM votes");
    return $result ? $result->fetch_assoc()['total'] : 0;
}

// Get total registered voters
function getTotalVoters($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
    return $result ? $result->fetch_assoc()['total'] : 0;
}

// Calculate voter turnout percentage
function calculateTurnout($totalVotes, $totalVoters) {
    return $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 1) : 0;
}

// Get voting results grouped by position
function getVotingResults($conn) {
    $query = "
        SELECT c.name as candidate_name, p.title as position_name, COUNT(v.id) AS total 
        FROM votes v 
        JOIN candidates c ON v.candidate_id = c.id 
        JOIN positions p ON c.position_id = p.id 
        GROUP BY c.id, p.title 
        ORDER BY p.title, total DESC
    ";
    
    $result = $conn->query($query);
    
    if (!$result) {
        die("Database error: " . $conn->error);
    }
    
    return $result;
}

// Group results by position
function groupResultsByPosition($result) {
    $position_results = [];
    
    while ($row = $result->fetch_assoc()) {
        $position = $row['position_name'];
        if (!isset($position_results[$position])) {
            $position_results[$position] = [];
        }
        $position_results[$position][] = $row;
    }
    
    return $position_results;
}

// Find winner for a position
function findWinner($candidates) {
    $max_votes = 0;
    foreach ($candidates as $candidate) {
        if ($candidate['total'] > $max_votes) {
            $max_votes = $candidate['total'];
        }
    }
    return $max_votes;
}

// Check if candidate is winner
function isWinner($candidate, $maxVotes) {
    return $candidate['total'] == $maxVotes && $maxVotes > 0;
}

// Calculate percentage
function calculatePercentage($votes, $totalVotes) {
    return $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0;
}

?>