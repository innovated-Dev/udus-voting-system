<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - UDUS Voting System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../assets/images/udus logo.png') center/cover no-repeat;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: rgba(0, 0, 0, 0.65);;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 550px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header i {
            font-size: 60px;
            color: #dc3545;
            margin-bottom: 15px;
        }
        h2{
            color: #ffffff !important;
        }
        .header h2 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .header p {
            color: #7f8c8d;
            line-height: 1.6;
        }
        
        .user-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            border-left: 4px solid #dc3545;
        }
        
        .user-info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .user-info-item:last-child {
            border-bottom: none;
        }
        
        .user-info-label {
            color: #666;
            font-weight: 600;
        }
        
        .user-info-value {
            color: #2c3e50;
            font-weight: 500;
        }
        
        .debug-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
            color: #856404;
        }
        
        .debug-info strong {
            color: #dc3545;
        }
        
        .otp-section {
            margin: 30px 0;
        }
        
        .otp-label {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 16px;
        }
        
        .otp-label i {
            color: #dc3545;
            margin-right: 8px;
        }
        
        .otp-input-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .otp-digit {
            width: 60px;
            height: 70px;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .otp-digit:focus {
            border-color: #dc3545;
            outline: none;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
            transform: scale(1.05);
            background: white;
        }
        
        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #dc3545;
            border: 2px solid #dc3545;
        }
        
        .btn-secondary:hover {
            background: #dc3545;
            color: white;
        }
        
        .resend-info {
            text-align: center;
            margin: 25px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .resend-info p {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .resend-link {
            color: #dc3545;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 6px;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .resend-link:hover {
            background: #dc3545;
            color: white;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #4caf50;
            text-decoration: none;
            font-weight: 600;
            padding: 10px;
            transition: all 0.3s;
        }
        
        .back-link:hover {
            color: #c4e4c6ff;
        }
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #4caf50;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
            color: #0c5460;
        }
        
        .info-box i {
            margin-right: 8px;
            color: #4caf50;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 25px;
            }
            
            .otp-digit {
                width: 45px;
                height: 55px;
                font-size: 22px;
            }
            
            .header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-shield-alt"></i>
            <h2>Verify Your Identity</h2>
            <p>Enter the 6-digit OTP sent to your registered email</p>
        </div>
        
        <div class="user-info">
            <div class="user-info-item">
                <span class="user-info-label">
                    <i class="fas fa-id-card"></i> Admission No
                </span>
                <span class="user-info-value"><?php echo htmlspecialchars($admissionNo); ?></span>
            </div>
            <div class="user-info-item">
                <span class="user-info-label">
                    <i class="fas fa-envelope"></i> Email
                </span>
                <span class="user-info-value"><?php echo htmlspecialchars($email); ?></span>
            </div>
            <div class="user-info-item">
                <span class="user-info-label">
                    <i class="fas fa-user"></i> Full Name
                </span>
                <span class="user-info-value"><?php echo htmlspecialchars($fullname); ?></span>
            </div>
        </div>
        
       
        
        <form method="POST" id="otpForm" action="../middleware/verify_password_reset.php">
            <div class="otp-section">
                <div class="otp-label">
                    <i class="fas fa-key"></i> Enter 6-Digit OTP
                </div>
                
                <div class="otp-input-container">
                    <input type="text" class="otp-digit" maxlength="1" required data-index="0">
                    <input type="text" class="otp-digit" maxlength="1" required data-index="1">
                    <input type="text" class="otp-digit" maxlength="1" required data-index="2">
                    <input type="text" class="otp-digit" maxlength="1" required data-index="3">
                    <input type="text" class="otp-digit" maxlength="1" required data-index="4">
                    <input type="text" class="otp-digit" maxlength="1" required data-index="5">
                </div>
                
                <input type="hidden" name="otp" id="fullOtp">
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-circle"></i>
                Verify OTP & Continue
            </button>
        </form>
        
        <a href="../middleware/verify_password_reset.php?resend=1" style="text-decoration: none;">
            <button type="button" class="btn btn-secondary">
                <i class="fas fa-redo"></i>
                Resend OTP
            </button>
        </a>
        
        <div class="resend-info">
            <p>Didn't receive the OTP?</p>
            <a href="../views/forgot_password_view.php" class="resend-link">
                <i class="fas fa-arrow-left"></i> Try Again
            </a>
        </div>
        
        <div class="info-box">
            <i class="fas fa-clock"></i>
            <strong>Note:</strong> The OTP is valid for 10 minutes. Check your spam folder if you don't see the email.
        </div>
        
        <a href="./forgot_password_view.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Password Reset
        </a>
    </div>

    <script>
        const otpDigits = document.querySelectorAll('.otp-digit');
        const fullOtpInput = document.getElementById('fullOtp');
        const otpForm = document.getElementById('otpForm');
        
        // Focus first input on load
        window.addEventListener('DOMContentLoaded', () => {
            otpDigits[0].focus();
        });
        
        // Handle individual digit input
        otpDigits.forEach((digit, index) => {
            // Only allow numbers
            digit.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
                
                if (e.target.value.length === 1) {
                    // Move to next input
                    if (index < otpDigits.length - 1) {
                        otpDigits[index + 1].focus();
                    }
                }
                
                updateFullOTP();
            });
            
            // Handle backspace
            digit.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value === '') {
                    if (index > 0) {
                        otpDigits[index - 1].focus();
                    }
                }
            });
            
            // Prevent non-numeric input
            digit.addEventListener('keypress', (e) => {
                if (!/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });
        });
        
        // Handle paste event
        document.addEventListener('paste', (e) => {
            const pasteData = e.clipboardData.getData('text').trim();
            
            if (/^\d{6}$/.test(pasteData)) {
                e.preventDefault();
                
                otpDigits.forEach((digit, index) => {
                    digit.value = pasteData[index] || '';
                });
                
                updateFullOTP();
                otpDigits[5].focus();
            }
        });
        
        // Update hidden full OTP field
        function updateFullOTP() {
            let fullOtp = '';
            otpDigits.forEach(digit => {
                fullOtp += digit.value;
            });
            fullOtpInput.value = fullOtp;
            
            // Auto-submit when all 6 digits are entered
            if (fullOtp.length === 6) {
                setTimeout(() => {
                    otpForm.submit();
                }, 500);
            }
        }
        
        // Form validation before submit
        otpForm.addEventListener('submit', (e) => {
            const otp = fullOtpInput.value;
            
            if (otp.length !== 6) {
                e.preventDefault();
                alert('❌ Please enter all 6 digits of the OTP.');
                otpDigits[0].focus();
            }
        });
    </script>
</body>
</html>