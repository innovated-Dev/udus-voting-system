<?php

/**
 * Voting Controller
 * Handles all voting-related operations
 */

// ========== LOGGING FUNCTIONS ==========

/**
 * Log debug messages to file
 */
function logDebug($message, $context = []) {
    $logfile = __DIR__ . '/../logs/voting_debug.txt';
    
    // Create logs directory if it doesn't exist
    $logDir = dirname($logfile);
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    
    $timestamp = date("Y-m-d H:i:s");
    $contextStr = !empty($context) ? ' | ' . json_encode($context) : '';
    $logMessage = "[$timestamp] $message$contextStr" . PHP_EOL;
    
    @file_put_contents($logfile, $logMessage, FILE_APPEND);
}

/**
 * Log error messages
 */
function logError($message, $context = []) {
    logDebug("ERROR: $message", $context);
}

/**
 * Log info messages
 */
function logInfo($message, $context = []) {
    logDebug("INFO: $message", $context);
}

// ========== VALIDATION FUNCTIONS ==========

/**
 * Check if user is logged in
 */
function isUserLoggedIn() {
    return isset($_SESSION['admissionNo']) && !empty($_SESSION['admissionNo']);
}

/**
 * Get current logged-in user admission number
 */
function getCurrentUserAdmission() {
    return isset($_SESSION['admissionNo']) ? trim($_SESSION['admissionNo']) : null;
}

/**
 * Check if database connection is valid
 */
function isDatabaseConnected($conn) {
    return isset($conn) && $conn !== null && !$conn->connect_error;
}

// ========== USER VERIFICATION FUNCTIONS ==========

/**
 * Check if user exists in database
 */
function userExists($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT admissionNo FROM users WHERE admissionNo = ? LIMIT 1");
    
    if (!$stmt) {
        logError("Failed to prepare userExists query", ['error' => $conn->error]);
        return false;
    }
    
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $stmt->store_result();
    
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    
    return $exists;
}

/**
 * Get user details
 */
function getUserDetails($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT admissionNo, fullname, email, role FROM users WHERE admissionNo = ? LIMIT 1");
    
    if (!$stmt) {
        logError("Failed to prepare getUserDetails query", ['error' => $conn->error]);
        return false;
    }
    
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

// ========== VOTING VERIFICATION FUNCTIONS ==========

/**
 * Check if user has already voted for a specific position
 */
function hasVotedForPosition($conn, $admissionNo, $positionId) {
    $stmt = $conn->prepare("
        SELECT id 
        FROM votes 
        WHERE admissionNo = ? AND position_id = ? 
        LIMIT 1
    ");
    
    if (!$stmt) {
        logError("Failed to prepare hasVotedForPosition query", ['error' => $conn->error]);
        return false;
    }
    
    $stmt->bind_param("si", $admissionNo, $positionId);
    $stmt->execute();
    $stmt->store_result();
    
    $hasVoted = $stmt->num_rows > 0;
    $stmt->close();
    
    return $hasVoted;
}

/**
 * Check if user has voted (any position)
 */
function hasUserVoted($conn, $admissionNo) {
    $stmt = $conn->prepare("SELECT COUNT(*) as vote_count FROM votes WHERE admissionNo = ?");
    
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return $row['vote_count'] > 0;
}

/**
 * Get user's voting history
 */
function getUserVotes($conn, $admissionNo) {
    $stmt = $conn->prepare("
        SELECT v.id, v.candidate_id, v.position_id, v.voted_at, 
               c.name as candidate_name, p.title as position_title 
        FROM votes v 
        JOIN candidates c ON v.candidate_id = c.id 
        JOIN positions p ON v.position_id = p.id
        WHERE v.admissionNo = ?
        ORDER BY v.voted_at DESC
    ");
    
    if (!$stmt) {
        logError("Failed to prepare getUserVotes query", ['error' => $conn->error]);
        return [];
    }
    
    $stmt->bind_param("s", $admissionNo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $votes = [];
    while ($row = $result->fetch_assoc()) {
        $votes[] = $row;
    }
    
    $stmt->close();
    return $votes;
}

// ========== VOTING ACTION FUNCTIONS ==========

/**
 * Submit a vote (main function)
 */
function submitVote($conn, $admissionNo, $positionId, $candidateId) {
    // Validate inputs
    if (empty($admissionNo) || empty($positionId) || empty($candidateId)) {
        logError("Invalid vote parameters", [
            'admission' => $admissionNo,
            'position' => $positionId,
            'candidate' => $candidateId
        ]);
        return 'invalid_data';
    }
    
    // Check if user exists
    if (!userExists($conn, $admissionNo)) {
        logError("User does not exist", ['admission' => $admissionNo]);
        return 'user_not_found';
    }
    
    // Check if already voted for this position
    if (hasVotedForPosition($conn, $admissionNo, $positionId)) {
        logInfo("User already voted for position", [
            'admission' => $admissionNo,
            'position' => $positionId
        ]);
        return 'already_voted';
    }
    
    // Verify candidate belongs to position (using CandidateController function)
    if (!validateCandidatePosition($conn, $candidateId, $positionId)) {
        logError("Candidate does not belong to position", [
            'candidate' => $candidateId,
            'position' => $positionId
        ]);
        return 'invalid_candidate';
    }
    
    // Insert vote
    $stmt = $conn->prepare("INSERT INTO votes (admissionNo, position_id, candidate_id) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        logError("Failed to prepare submitVote query", [
            'error' => $conn->error,
            'user' => $admissionNo,
            'position' => $positionId,
            'candidate' => $candidateId
        ]);
        return 'database_error';
    }
    
    $stmt->bind_param("sii", $admissionNo, $positionId, $candidateId);
    
    if ($stmt->execute()) {
        $voteId = $stmt->insert_id;
        $stmt->close();
        
        logInfo("Vote submitted successfully", [
            'vote_id' => $voteId,
            'user' => $admissionNo,
            'position' => $positionId,
            'candidate' => $candidateId
        ]);
        
        return 'success';
    } else {
        $error = $stmt->error;
        $stmt->close();
        
        logError("Failed to submit vote", [
            'error' => $error,
            'user' => $admissionNo,
            'position' => $positionId,
            'candidate' => $candidateId
        ]);
        
        return 'insert_failed';
    }
}

// ========== STATISTICS FUNCTIONS ==========

/**
 * Get total votes count
 */
function getTotalVotes($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM votes");
    if ($result) {
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    return 0;
}

/**
 * Get voting statistics by position
 */
function getVotingStatsByPosition($conn) {
    $query = "
        SELECT p.title, COUNT(v.id) as vote_count 
        FROM positions p 
        LEFT JOIN votes v ON p.id = v.position_id 
        GROUP BY p.id, p.title
        ORDER BY p.id
    ";
    
    $result = $conn->query($query);
    $stats = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $stats[$row['title']] = (int)$row['vote_count'];
        }
    }
    
    return $stats;
}

/**
 * Get detailed voting results
 */
function getVotingResults($conn) {
    $query = "
        SELECT p.title as position, c.name as candidate, COUNT(v.id) as votes
        FROM positions p
        LEFT JOIN candidates c ON p.id = c.position_id
        LEFT JOIN votes v ON c.id = v.candidate_id
        GROUP BY p.id, p.title, c.id, c.name
        ORDER BY p.id, votes DESC
    ";
    
    $result = $conn->query($query);
    $results = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $position = $row['position'];
            if (!isset($results[$position])) {
                $results[$position] = [];
            }
            $results[$position][] = [
                'candidate' => $row['candidate'],
                'votes' => (int)$row['votes']
            ];
        }
    }
    
    return $results;
}

?>