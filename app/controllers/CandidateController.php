<?php

/**
 * Candidate Controller
 * Handles all candidate-related operations
 */

// ========== CANDIDATE VERIFICATION FUNCTIONS ==========

/**
 * Check if candidate exists
 */
function candidateExists($conn, $candidateId) {
    $stmt = $conn->prepare("SELECT id FROM candidates WHERE id = ? LIMIT 1");
    
    if (!$stmt) {
        logError("Failed to prepare candidateExists query", ['error' => $conn->error]);
        return false;
    }
    
    $stmt->bind_param("i", $candidateId);
    $stmt->execute();
    $stmt->store_result();
    
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    
    return $exists;
}

/**
 * Get candidate details with position title
 */
function getCandidateDetails($conn, $candidateId) {
    $stmt = $conn->prepare("
        SELECT c.id, c.name, c.position_id, p.title as position_title 
        FROM candidates c
        JOIN positions p ON c.position_id = p.id
        WHERE c.id = ? 
        LIMIT 1
    ");
    
    if (!$stmt) {
        logError("Failed to prepare getCandidateDetails query", ['error' => $conn->error]);
        return false;
    }
    
    $stmt->bind_param("i", $candidateId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $candidate = $result->fetch_assoc();
        $stmt->close();
        return $candidate;
    }
    
    $stmt->close();
    return false;
}

/**
 * Get all candidates for a specific position
 */
function getCandidatesByPosition($conn, $positionId) {
    $stmt = $conn->prepare("
        SELECT c.id, c.name, c.position_id, p.title as position_title 
        FROM candidates c
        JOIN positions p ON c.position_id = p.id
        WHERE c.position_id = ?
        ORDER BY c.name ASC
    ");
    
    if (!$stmt) {
        logError("Failed to prepare getCandidatesByPosition query", ['error' => $conn->error]);
        return [];
    }
    
    $stmt->bind_param("i", $positionId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $candidates = [];
    while ($row = $result->fetch_assoc()) {
        $candidates[] = $row;
    }
    
    $stmt->close();
    return $candidates;
}

/**
 * Get all candidates with their positions
 */
function getAllCandidates($conn) {
    $query = "
        SELECT c.id, c.name, c.position_id, p.title as position_title 
        FROM candidates c
        JOIN positions p ON c.position_id = p.id
        ORDER BY p.id, c.name ASC
    ";
    
    $result = $conn->query($query);
    $candidates = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $candidates[] = $row;
        }
    }
    
    return $candidates;
}

/**
 * Get candidate vote count
 */
function getCandidateVotes($conn, $candidateId) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM votes WHERE candidate_id = ?");
    
    if (!$stmt) {
        return 0;
    }
    
    $stmt->bind_param("i", $candidateId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int)$row['total'];
    }
    
    $stmt->close();
    return 0;
}

/**
 * Validate candidate belongs to position
 */
function validateCandidatePosition($conn, $candidateId, $positionId) {
    $stmt = $conn->prepare("SELECT id FROM candidates WHERE id = ? AND position_id = ? LIMIT 1");
    
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("ii", $candidateId, $positionId);
    $stmt->execute();
    $stmt->store_result();
    
    $valid = $stmt->num_rows > 0;
    $stmt->close();
    
    return $valid;
}

?>