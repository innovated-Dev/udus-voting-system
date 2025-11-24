<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - UDUS Online Voting</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4caf50 0%, #d9e9daff 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .student-info {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            text-align: center;
        }
        
        .student-info strong {
            color: #2c3e50;
        }
        
        .voting-section {
            padding: 30px;
        }
        
        .position-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid #3498db;
            transition: transform 0.3s ease;
        }
        
        .position-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .position-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .position-title {
            color: #2c3e50;
            font-size: 1.4rem;
            font-weight: 600;
        }
        
        .candidates-count {
            background: #3498db;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .candidates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .candidate-option {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .candidate-option:hover {
            border-color: #383b39ff;
            background: #f8f9ff;
            transform: translateY(-2px);
        }
        
        .candidate-option.selected {
            border-color: #27ae60;
            background: #f0fff4;
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.2);
        }
        
        .candidate-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .no-candidates {
            text-align: center;
            color: #e74c3c;
            font-style: italic;
            padding: 20px;
            background: #fdf2f2;
            border-radius: 8px;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #27ae60;
            color: white;
        }
        
        .btn-primary:hover {
            background:  #383b39ff;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: #27ae60;
            color: white;
        }
        
        .btn-success:hover {
            background: #219a52;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .voted-message {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .voted-message h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }
        
        .logout-section {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                margin: 10px;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
            
            .candidates-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="header">
            <h1>🎓 Welcome, <?php echo htmlspecialchars($fullname); ?>!</h1>
            <p>UDUS Student Union Government Elections</p>
        </div>/
        
        <!-- Student Info -->
        <div class="student-info">
            <p>Admission Number: <strong><?php echo htmlspecialchars($admissionNo); ?></strong></p>
            <p>Status: <strong><?php echo $has_voted ? 'Already Voted ✅' : 'Ready to Vote 🗳️'; ?></strong></p>
        </div>

        <?php if ($has_voted): ?>
            <!-- Already Voted Message -->
            <div class="voted-message">
                <h3>✅ Thank You for Voting!</h3>
                <p>You have successfully cast your vote in the Student Union Government Election.</p>
                <p>Your participation helps shape our university's future.</p>
                <br>
                <button class="btn btn-success" onclick="showMyVote()">
                    📊 View My Votes
                </button>
            </div>
        <?php else: ?>
            <!-- Voting Section -->
            <div class="voting-section">
                <h2 style="text-align: center; color: #2c3e50; margin-bottom: 30px; font-size: 1.8rem;">
                    🗳️ Cast Your Vote
                </h2>
                <p style="text-align: center; color: #7f8c8d; margin-bottom: 40px; font-size: 1.1rem;">
                    Select one candidate for each position. Your vote is confidential and cannot be changed once submitted.
                </p>
                
                <?php if (empty($positions)): ?>
                    <div class="no-candidates">
                        <h3>No voting positions available at the moment.</h3>
                        <p>Please check back later or contact the electoral committee.</p>
                    </div>
                <?php else: ?>
                    <form id="voteForm">
                        <?php foreach ($positions as $position_title => $position_data): ?>
                            <div class="position-section">
                                <div class="position-header">
                                    <h3 class="position-title"><?php echo htmlspecialchars($position_title); ?></h3>
                                    <span class="candidates-count">
                                        <?php echo count($position_data['candidates']); ?> candidate(s)
                                    </span>
                                </div>
                                
                                <?php if (!empty($position_data['candidates'])): ?>
                                    <div class="candidates-grid">
                                        <?php foreach ($position_data['candidates'] as $candidate): ?>
                                            <div class="candidate-option" 
                                                 onclick="selectCandidate(this, <?php echo $candidate['id']; ?>, '<?php echo $position_title; ?>', <?php echo $position_data['position_id']; ?>)">
                                                <input type="radio" 
                                                       name="position_<?php echo $position_data['position_id']; ?>" 
                                                       value="<?php echo $candidate['id']; ?>" 
                                                       style="display: none;">
                                                <div class="candidate-name">
                                                    <?php echo htmlspecialchars($candidate['name']); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="no-candidates">
                                        No candidates available for this position
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Submit Button -->
                        <div style="text-align: center; margin-top: 40px;">
                            <button type="button" class="btn btn-success" onclick="submitAllVotes()" style="padding: 15px 40px; font-size: 1.1rem;">
                                🗳️ Submit All Votes
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn btn-primary" onclick="showMyVote()">
                👁️ View My Vote
            </button>
            <button class="btn btn-danger" onclick="logout()">
                🚪 Logout
            </button>
        </div>
        
        <!-- Footer -->
        <div class="logout-section">
            <p style="color: #7f8c8d; margin: 0;">UDUS Online Voting System &copy; 2024</p>
        </div>
    </div>

    <script>
        let selectedCandidates = {};

        function selectCandidate(element, candidateId, position, positionId) {
            // Remove selection from other candidates in same position
            const positionSection = element.closest('.position-section');
            positionSection.querySelectorAll('.candidate-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Select this candidate
            element.classList.add('selected');
            selectedCandidates[positionId] = {
                candidateId: candidateId,
                position: position
            };
            
            console.log('Selected:', position, 'Candidate ID:', candidateId);
        }

        function submitAllVotes() {
        const totalPositions = <?php echo $total_positions; ?>;
        const selectedCount = Object.keys(selectedCandidates).length;
        
        if (selectedCount !== totalPositions) {
            alert(`Please select candidates for all ${totalPositions} positions. You have selected ${selectedCount} out of ${totalPositions}.`);
            return;
        }

        if (!confirm('Are you sure you want to submit your votes? This action cannot be undone.')) {
            return;
        }

        // Show loading
        const submitBtn = document.querySelector('.btn-success');
        submitBtn.innerHTML = '⏳ Submitting Votes...';
        submitBtn.disabled = true;

        // Submit all votes
        let completed = 0;
        let successful = 0;

        Object.entries(selectedCandidates).forEach(([positionId, data]) => {
            fetch('../middleware/vote.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `candidate_id=${data.candidateId}&position_id=${positionId}`
            })
            .then(response => response.text())
            .then(result => {
                completed++;
                if (result.trim() === 'success') {
                    successful++;
                }
                
                // Check if all done
                if (completed === totalPositions) {
                    if (successful === totalPositions) {
                        alert('🎉 All votes submitted successfully!');
                        window.location.reload();
                    } else {
                        alert(`⚠️ ${successful} out of ${totalPositions} votes submitted.`);
                        window.location.reload();
                    }
                }
            })
            .catch(error => {
                completed++;
                if (completed === totalPositions) {
                    alert('❌ Some votes failed. Please check and try again.');
                    submitBtn.innerHTML = '🗳️ Submit All Votes';
                    submitBtn.disabled = false;
                }
            });
        });
        }

        function showMyVote() {
            fetch('../middleware/myvote.php')
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    
                    if (data.voted) {
                        let message = "📊 YOUR VOTES:\n\n";
                        data.votes.forEach(vote => {
                            message += `🏆 ${vote.position}\n✅ ${vote.candidate}\n\n`;
                        });
                        alert(message);
                    } else {
                        alert("You haven't voted yet. Please cast your vote.");
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("Could not retrieve your vote information. Please try again.");
                });
        }

        function logout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = '../views/logout.php';
            }
        }
    </script>

</body>
</html>