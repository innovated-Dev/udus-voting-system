<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - UDUS Voting</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../assets/images/udus logo.png') center/cover no-repeat;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: rgba(0, 0, 0, 0.65);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        h2 {
            color: #ffffff;
            margin-bottom: 10px;
        }
        p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        .email-display {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: bold;
            color: #4caf50;
        }
        .otp-input {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .otp-input input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            margin: 0 5px;
        }
        .otp-input input:focus {
            border-color: #4caf50;
            outline: none;
        }
        .btn {
            background: #4caf50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: background 0.3s;
            margin-bottom: 15px;
        }
        .btn:hover {
            background: #4caf50;
        }
        .resend-otp {
            margin: 20px 0;
            color: #666;
        }
        .resend-link {
            color: #4caf50;
            text-decoration: none;
            font-weight: 600;
        }
        .resend-link:hover {
            text-decoration: underline;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            color: #4caf50;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📧 Verify Your Email</h2>
        <p>We've sent a 6-digit OTP to your email address</p>
        
        <div class="email-display">
            📩 <?php echo htmlspecialchars($email); ?>
        </div>
        
        <form method="POST" id="otpForm">
            <div class="otp-input">
                <input type="text" name="otp[]" maxlength="1" required oninput="moveToNext(this, 1)">
                <input type="text" name="otp[]" maxlength="1" required oninput="moveToNext(this, 2)">
                <input type="text" name="otp[]" maxlength="1" required oninput="moveToNext(this, 3)">
                <input type="text" name="otp[]" maxlength="1" required oninput="moveToNext(this, 4)">
                <input type="text" name="otp[]" maxlength="1" required oninput="moveToNext(this, 5)">
                <input type="text" name="otp[]" maxlength="1" required oninput="moveToNext(this, 6)">
            </div>
            <input type="hidden" name="otp" id="fullOtp">
            
            <button type="submit" class="btn">Verify Email</button>
        </form>
        
        <div class="resend-otp">
            Didn't receive the OTP? 
            <a href="verify_email.php?resend=true" class="resend-link">Resend OTP</a>
        </div>
        
        <a href="index.html" class="back-link">← Back to Login</a>
    </div>

    <script>
        function moveToNext(current, nextIndex) {
            if (current.value.length === 1) {
                const nextInput = document.querySelector(`input[name="otp[]"]:nth-child(${nextIndex + 1})`);
                if (nextInput) {
                    nextInput.focus();
                }
            }
            
            // Combine all OTP digits
            const otpInputs = document.querySelectorAll('input[name="otp[]"]');
            let fullOtp = '';
            otpInputs.forEach(input => {
                fullOtp += input.value;
            });
            document.getElementById('fullOtp').value = fullOtp;
        }
        
        // Auto-focus first input
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="otp[]"]').focus();
        });
    </script>
</body>
</html>