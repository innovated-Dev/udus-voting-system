// voting.js - Handles the voting process
document.addEventListener('DOMContentLoaded', function() {
    const voteForms = document.querySelectorAll('.vote-form');
    const selectedCandidates = new Map();
    
    // Handle candidate selection
    document.querySelectorAll('.candidate-select').forEach(select => {
        select.addEventListener('change', function() {
            const positionId = this.dataset.positionId;
            const candidateId = this.value;
            
            if (candidateId) {
                selectedCandidates.set(positionId, candidateId);
            } else {
                selectedCandidates.delete(positionId);
            }
            
            updateSubmitButton();
        });
    });
    
    // Handle vote submission
    const voteForm = document.getElementById('voteForm');
    if (voteForm) {
        voteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitVotes();
        });
    }
    
    function updateSubmitButton() {
        const submitBtn = document.getElementById('submitVote');
        const totalPositions = document.querySelectorAll('.position-card').length;
        
        if (submitBtn) {
            if (selectedCandidates.size === totalPositions) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Your Vote';
            } else {
                submitBtn.disabled = true;
                submitBtn.textContent = `Please vote for all positions (${selectedCandidates.size}/${totalPositions})`;
            }
        }
    }
    
    function submitVotes() {
        const submitBtn = document.getElementById('submitVote');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting Votes...';
        
        let allVotesSuccessful = true;
        const votePromises = [];
        
        // Submit votes for each position
        for (const [positionId, candidateId] of selectedCandidates) {
            const formData = new FormData();
            formData.append('position_id', positionId);
            formData.append('candidate_id', candidateId);
            
            const votePromise = fetch('vote.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(result => {
                console.log(`Position ${positionId} vote result:`, result);
                
                switch(result) {
                    case 'success':
                        markPositionAsVoted(positionId);
                        return true;
                    case 'already_voted':
                        alert(`You have already voted for position ${positionId}!`);
                        return false;
                    case 'not_logged_in':
                        alert('Please log in to vote.');
                        window.location.href = 'index.html';
                        return false;
                    case 'invalid_candidate':
                        alert(`Invalid candidate for position ${positionId}.`);
                        return false;
                    case 'user_not_found':
                        alert('User account not found. Please contact administrator.');
                        return false;
                    case 'foreign_key_error':
                        alert('Database error. Please contact administrator.');
                        return false;
                    case 'insert_failed':
                    case 'no_rows_affected':
                        alert('Failed to record vote. Please try again.');
                        return false;
                    default:
                        alert('An unexpected error occurred.');
                        return false;
                }
            })
            .catch(error => {
                console.error('Vote error:', error);
                alert('Network error. Please check your connection and try again.');
                return false;
            });
            
            votePromises.push(votePromise);
        }
        
        // Wait for all votes to be processed
        Promise.all(votePromises).then(results => {
            const successfulVotes = results.filter(result => result === true).length;
            const totalPositions = selectedCandidates.size;
            
            if (successfulVotes === totalPositions) {
                alert('🎉 All your votes have been recorded successfully! Thank you for voting.');
                window.location.href = 'thankyou.php';
            } else {
                alert(`Only ${successfulVotes} out of ${totalPositions} votes were recorded. Please try again.`);
                submitBtn.disabled = false;
                submitBtn.textContent = 'Try Again';
            }
        });
    }
    
    function markPositionAsVoted(positionId) {
        const positionCard = document.querySelector(`[data-position="${positionId}"]`);
        if (positionCard) {
            positionCard.style.opacity = '0.7';
            positionCard.querySelector('.candidate-select').disabled = true;
        }
    }
    
    // Initialize submit button state
    updateSubmitButton();
});