<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voting Results - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .stats-card h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        .stats-card .number {
            font-size: 3rem;
            font-weight: bold;
        }
        
        .position-section {
            margin-bottom: 40px;
        }
        
        .position-title {
            background: #34495e;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 1.4rem;
            font-weight: 600;
        }
        
        .candidate-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            margin: 15px 0;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 5px solid #007bff;
            transition: all 0.3s ease;
        }
        
        .candidate-result:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .candidate-result.winner {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-left-color: #28a745;
        }
        
        .candidate-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .candidate-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.2rem;
        }
        
        .vote-count {
            background: #007bff;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1rem;
            min-width: 120px;
            text-align: center;
        }
        
        .winner .vote-count {
            background: #28a745;
        }
        
        .winner-badge {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .back-btn {
            text-align: center;
            margin-top: 40px;
        }
        
        .btn {
            padding: 15px 35px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,123,255,0.3);
        }
        
        .no-results {
            text-align: center;
            padding: 60px 40px;
            color: #6c757d;
        }
        
        .no-results-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }
            
            .header {
                padding: 30px 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .content {
                padding: 20px;
            }
            
            .candidate-result {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .vote-count {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Detailed Election Results</h1>
            <p>Comprehensive voting statistics and results</p>
        </div>
        
        <div class="content">
            <div class="stats-card">
                <h3>📈 Election Statistics</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div>
                        <div class="number"><?php echo $total_votes; ?></div>
                        <div>Total Votes</div>
                    </div>
                    <div>
                        <div class="number"><?php echo $total_voters; ?></div>
                        <div>Registered Voters</div>
                    </div>
                    <div>
                        <div class="number"><?php echo $turnout_percentage; ?>%</div>
                        <div>Voter Turnout</div>
                    </div>
                </div>
            </div>

            <?php if (!empty($position_results)): ?>
                <?php foreach ($position_results as $position => $candidates): 
                    $max_votes = findWinner($candidates);
                ?>
                    <div class="position-section">
                        <div class="position-title">
                            🏆 <?php echo htmlspecialchars($position); ?>
                        </div>
                        
                        <?php foreach ($candidates as $candidate): ?>
                            <div class="candidate-result <?php echo isWinner($candidate, $max_votes) ? 'winner' : ''; ?>">
                                <div class="candidate-info">
                                    <div class="candidate-name">
                                        <?php echo htmlspecialchars($candidate['candidate_name']); ?>
                                        <?php if (isWinner($candidate, $max_votes)): ?>
                                            <span class="winner-badge">WINNER 👑</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="vote-count">
                                    <?php echo $candidate['total']; ?> votes
                                    <?php if ($total_votes > 0): ?>
                                        <br>
                                        <small>(<?php echo calculatePercentage($candidate['total'], $total_votes); ?>%)</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">📭</div>
                    <h3>No Votes Recorded Yet</h3>
                    <p>No votes have been cast in the election. Check back later when voting begins.</p>
                </div>
            <?php endif; ?>

            <div class="back-btn">
                <a class="btn" href="admin.php">
                    ← Back to Admin Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>