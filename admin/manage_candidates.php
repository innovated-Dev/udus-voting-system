<?php
session_start();
include 'connect.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access denied!'); window.location='index.html';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $admissionNo = trim($_POST['admissionNo']);
    $position_id = intval($_POST['position_id']);
    
    if ($name != '' && $admissionNo != '' && $position_id > 0) {
        // Check if admission number already exists as a candidate
        $check_stmt = $conn->prepare("SELECT id FROM candidates WHERE admissionNo = ?");
        $check_stmt->bind_param("s", $admissionNo);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            echo "<script>alert('Error: This admission number is already registered as a candidate.'); window.location='manage_candidates.php';</script>";
            $check_stmt->close();
            exit();
        }
        $check_stmt->close();
        
        // Insert candidate with admission number
        $stmt = $conn->prepare("INSERT INTO candidates (name, admissionNo, position_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $admissionNo, $position_id);
        if ($stmt->execute()) {
            echo "<script>alert('Candidate added successfully'); window.location='manage_candidates.php';</script>";
        } else {
            echo "<script>alert('Error adding candidate: " . $conn->error . "');</script>";
        }
        $stmt->close();
        exit();
    } else {
        echo "<script>alert('Please fill all fields correctly');</script>";
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // First check if this candidate has any votes
    $check_votes = $conn->prepare("SELECT COUNT(*) as vote_count FROM votes WHERE candidate_id = ?");
    $check_votes->bind_param("i", $id);
    $check_votes->execute();
    $check_votes->bind_result($vote_count);
    $check_votes->fetch();
    $check_votes->close();
    
    if ($vote_count > 0) {
        echo "<script>alert('Cannot delete candidate. They have received votes.'); window.location='manage_candidates.php';</script>";
    } else {
        $delete_stmt = $conn->prepare("DELETE FROM candidates WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        if ($delete_stmt->execute()) {
            echo "<script>alert('Candidate deleted successfully'); window.location='manage_candidates.php';</script>";
        } else {
            echo "<script>alert('Error deleting candidate'); window.location='manage_candidates.php';</script>";
        }
        $delete_stmt->close();
    }
    exit();
}

// Get all positions for dropdown
$positions_result = $conn->query("SELECT * FROM positions ORDER BY title");
// Get all candidates with their positions
$candidates_result = $conn->query("
    SELECT c.*, p.title as position_name 
    FROM candidates c 
    LEFT JOIN positions p ON c.position_id = p.id 
    ORDER BY p.title, c.name
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Candidates</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f2f2f2; 
            padding: 20px; 
            margin: 0;
        }
        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            max-width: 1100px; 
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #007BFF;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, select:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        button, .btn {
            padding: 12px 25px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover, .btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #007BFF;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        tr:hover {
            background: #e9ecef;
            transition: background 0.3s;
        }
        .back-btn {
            margin-top: 30px;
            text-align: center;
        }
        .alert {
            padding: 15px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .form-row {
            display: flex;
            gap: 20px;
        }
        .form-row .form-group {
            flex: 1;
        }
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🏆 Manage Candidates</h2>

    <!-- Add Candidate Form -->
    <div class="form-section">
        <h3 style="color: #007BFF; margin-top: 0;">Add New Candidate</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Candidate Full Name:</label>
                    <input type="text" id="name" name="name" placeholder="Enter candidate's full name" required>
                </div>
                
                <div class="form-group">
                    <label for="admissionNo">Admission Number:</label>
                    <input type="text" id="admissionNo" name="admissionNo" placeholder="2010310111" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="position_id">Position:</label>
                <select id="position_id" name="position_id" required>
                    <option value="">-- Select Position --</option>
                    <?php while ($position = $positions_result->fetch_assoc()): ?>
                        <option value="<?php echo $position['id']; ?>">
                            <?php echo htmlspecialchars($position['title']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <button type="submit" name="add" style="padding: 15px 30px; font-size: 16px;">
                ➕ Add Candidate
            </button>
        </form>
    </div>

    <!-- Candidates List -->
    <h3>Current Candidates</h3>
    <?php if ($candidates_result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Admission No</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($candidate = $candidates_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $candidate['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($candidate['name']); ?></strong></td>
                    <td><code><?php echo htmlspecialchars($candidate['admissionNo']); ?></code></td>
                    <td><?php echo htmlspecialchars($candidate['position_name']); ?></td>
                    <td>
                        <a class="btn btn-danger" href="?delete=<?php echo $candidate['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete <?php echo addslashes($candidate['name']); ?>? This action cannot be undone.')">
                           🗑️ Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert">
            No candidates found. Please add some candidates using the form above.
        </div>
    <?php endif; ?>

    <div class="back-btn">
        <a class="btn" href="admin.php">⬅ Back to Admin Dashboard</a>
    </div>
</div>

<script>
// Confirm before deleting
document.addEventListener('DOMContentLoaded', function() {
    const deleteLinks = document.querySelectorAll('.btn-danger');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this candidate? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Admission number format validation
    const admissionInput = document.getElementById('admissionNo');
    admissionInput.addEventListener('blur', function() {
        const admissionNo = this.value.trim();
        if(admissionNo.length != 10){
            alert('Admission number has to be 10 digits long.');
            this.focus();
        }
        // const pattern = /^25\/310\/\d{3,}$/;
        
        // if (admissionNo && !pattern.test(admissionNo)) {
        //     alert('Please enter a valid admission number format: 25/310/001');
        //     this.focus();
        // }
    });
});
</script>
</body>
</html>
<?php
$conn->close();
?>