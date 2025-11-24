
<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access denied! Only admins allowed.'); window.location='index.html';</script>";
    exit();
}

// Count totals with IMPROVED real-time data
$totalVoters = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student'")->fetch_assoc()['total'];
$totalVotes = $conn->query("SELECT COUNT(*) AS total FROM votes")->fetch_assoc()['total'];
$totalCandidates = $conn->query("SELECT COUNT(*) AS total FROM candidates")->fetch_assoc()['total'];

// FIXED: Get real-time voting results by position with better counting
$results_query = "
    SELECT 
        p.id as position_id,
        p.title as position_name,
        c.id as candidate_id,
        c.name as candidate_name,
        COUNT(v.id) as vote_count,
        (SELECT COUNT(*) FROM users WHERE role='student') as total_registered_voters,
        (SELECT COUNT(DISTINCT admissionNo) FROM votes) as total_actual_voters
    FROM positions p 
    LEFT JOIN candidates c ON p.id = c.position_id 
    LEFT JOIN votes v ON c.id = v.candidate_id 
    GROUP BY p.id, c.id 
    ORDER BY p.title, vote_count DESC
";
$results_result = $conn->query($results_query);

$position_results = [];
$position_stats = [];

while ($row = $results_result->fetch_assoc()) {
    $position = $row['position_name'];
    if (!isset($position_results[$position])) {
        $position_results[$position] = [];
        $position_stats[$position] = [
            'total_votes' => 0,
            'total_voters' => $row['total_actual_voters'] // Use actual voters who voted
        ];
    }
    $position_results[$position][] = $row;
    $position_stats[$position]['total_votes'] += $row['vote_count'];
}

// DEBUG: Check if data is being fetched correctly
error_log("Total Voters: " . $totalVoters);
error_log("Total Votes: " . $totalVotes);
error_log("Total Candidates: " . $totalCandidates);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Real Time</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.3rem;
            opacity: 0.9;
        }
        
        .admin-info {
            background: #34495e;
            color: white;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #4a6572;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            padding: 30px;
            background: #f8f9fa;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 5px solid #007bff;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .stat-card .number {
            font-size: 3.5rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .stat-card .subtext {
            color: #28a745;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .live-results {
            padding: 40px;
        }
        
        .section-title {
            color: #2c3e50;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: #007bff;
            margin: 15px auto;
            border-radius: 2px;
        }
        
        .position-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .position-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        
        .position-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .position-header h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        .position-stats {
            display: flex;
            justify-content: space-around;
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }
        
        .position-stat {
            text-align: center;
        }
        
        .position-stat .number {
            font-size: 1.5rem;
            font-weight: bold;
            display: block;
        }
        
        .position-stat .label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .candidates-list {
            padding: 25px;
        }
        
        .candidate-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .candidate-item:last-child {
            border-bottom: none;
        }
        
        .candidate-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .candidate-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .vote-count {
            background: #007bff;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
        }
        
        .winner .vote-count {
            background: #28a745;
        }
        
        .winner-badge {
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .no-candidates {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .no-candidates i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .admin-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 40px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        
        .menu-card {
            background: white;
            padding: 30px 20px;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            color: #2c3e50;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            border-color: #007bff;
            text-decoration: none;
            color: #2c3e50;
        }
        
        .menu-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
        }
        
        .menu-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        
        .menu-card p {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .refresh-info {
            text-align: center;
            padding: 20px;
            background: #e3f2fd;
            color: #1976d2;
            border-radius: 10px;
            margin: 20px 0;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .header {
                padding: 30px 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            
            .position-grid {
                grid-template-columns: 1fr;
            }
            
            .live-results {
                padding: 20px;
            }
            
            .admin-menu {
                grid-template-columns: 1fr;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🏛️ Admin Dashboard</h1>
            <p>Real-time Election Monitoring System</p>
        </div>
        
        <!-- Admin Info -->
        <div class="admin-info">
            <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>! | Last updated: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Registered Voters</h3>
                <div class="number"><?php echo $totalVoters; ?></div>
                <div class="subtext">Eligible Students</div>
            </div>
            
            <div class="stat-card">
                <h3>Total Votes Cast</h3>
                <div class="number"><?php echo $totalVotes; ?></div>
                <div class="subtext">
                    <?php echo $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 1) : 0; ?>% Voter Turnout
 </div>
            </div>
            
            <div class="stat-card">
                <h3>Active Candidates</h3>
                <div class="number"><?php echo $totalCandidates; ?></div>
                <div class="subtext">Across All Positions</div>
            </div>
            
            <div class="stat-card">
                <h3>Remaining Voters</h3>
                <div class="number"><?php echo max(0, $totalVoters - $totalVotes); ?></div>
                <div class="subtext">Yet to Vote</div>
            </div>
        </div>

        <!-- Live Results -->
        <div class="live-results">
            <h2 class="section-title">📊 Live Election Results</h2>
            
            <div class="refresh-info">
                🔄 Data updates automatically. Last refresh: <?php echo date('H:i:s'); ?>
            </div>

            <?php if (!empty($position_results)): ?>
                <div class="position-grid">
                    <?php foreach ($position_results as $position => $candidates): 
                        // Find winner for this position
                        $max_votes = 0;
                        foreach ($candidates as $candidate) {
                            if ($candidate['vote_count'] > $max_votes) {
                                $max_votes = $candidate['vote_count'];
                            }
                        }
                    ?>
                        <div class="position-card">
                            <div class="position-header">
                                <h3>🏆 <?php echo htmlspecialchars($position); ?></h3>
                                <div class="position-stats">
                                    <div class="position-stat">
                                        <span class="number"><?php echo $position_stats[$position]['total_voters']; ?></span>
                                        <span class="label">Voters</span>
                                    </div>
                                    <div class="position-stat">
                                        <span class="number"><?php echo $position_stats[$position]['total_votes']; ?></span>
                                        <span class="label">Votes</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="candidates-list">
                                <?php foreach ($candidates as $candidate): ?>
                                    <div class="candidate-item <?php echo ($candidate['vote_count'] == $max_votes && $max_votes > 0) ? 'winner' : ''; ?>">
                                        <div class="candidate-info">
                                            <div class="candidate-name">
                                                <?php echo htmlspecialchars($candidate['candidate_name']); ?>
                                                <?php if ($candidate['vote_count'] == $max_votes && $max_votes > 0): ?>
                                                    <span class="winner-badge">LEADING</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="vote-count">
                                            <?php echo $candidate['vote_count']; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-candidates">
                    <div style="font-size: 4rem; margin-bottom: 20px;">📭</div>
                    <h3>No Voting Data Available</h3>
                    <p>No votes have been cast yet or no candidates are registered.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Admin Menu -->
        <div class="admin-menu">
            <a href="manage_candidates.php" class="menu-card">
                <span class="menu-icon">👥</span>
                <h3>Manage Candidates</h3>
                <p>Add, edit, or remove candidates</p>
            </a>
            
            <a href="manage_voters.php" class="menu-card">
                <span class="menu-icon">📝</span>
                <h3>View Voters</h3>
                <p>See registered students</p>
            </a>
            
            <a href="results.php" class="menu-card">
                <span class="menu-icon">📈</span>
                <h3>Detailed Results</h3>
                <p>Comprehensive voting analysis</p>
            </a>
            
            <a href="election_control.php" class="menu-card">
                <span class="menu-icon">⚙️</span>
                <h3>Election Control</h3>
                <p>Manage election settings</p>
            </a>
            
            <a href="logout.php" class="menu-card">
                <span class="menu-icon">🚪</span>
                <h3>Logout</h3>
                <p>Exit admin panel</p>
            </a>
        </div>
    </div>

    <!-- Auto-refresh script -->
    <script>
        // Auto-refresh the page every 30 seconds to show latest results
        setTimeout(function() {
            window.location.reload();
        }, 30000); // 30 seconds
        
        // Manual refresh button (optional)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'r' && (e.ctrlKey || e.metaKey)) {
                e.preventDefault();
                window.location.reload();
            }
        });
        
        console.log('Admin dashboard loaded. Data will auto-refresh every 30 seconds.');
    </script>
</body>
</html>
<?php
$conn->close();
?>