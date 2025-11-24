
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - UDUS Voting</title>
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
            background: rgba(0, 0, 0, 0.65);;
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
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        input[type="text"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        input[type="text"]:focus {
            border-color: #4caf50;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        .btn {
            background: #4caf50;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #373f37ff;
            transform: translateY(-2px);
        }
        .back-link {
            display: block;
            margin-top: 25px;
            color: #4caf50;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .info-box {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: left;
            font-size: 14px;
            border-left: 4px solid #4caf50;
        }
        .steps {
            margin: 15px 0;
            padding-left: 20px;
        }
        .steps li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔐 Forgot Password</h2>
        <p>Enter your admission number to receive OTP on your registered email</p>
        
        <div class="info-box">
            <strong>📧 Password Reset Process:</strong>
            <ol class="steps">
                <li>Enter your admission number</li>
                <li>OTP will be sent to your registered email</li>
                <li>Verify the OTP to proceed</li>
                <li>Set a new password for your account</li>
            </ol>
            <p style="margin: 10px 0 0 0; font-size: 13px; color: #555;">
                <strong>Note:</strong> You must have verified your email during registration to use this feature.
            </p>
        </div>
        
        <form method="POST" action="../middleware/forgot-password.php">
            <div class="form-group">
                <label for="admissionNo">Admission Number:</label>
                <input type="text" id="admissionNo" name="admissionNo" placeholder="e.g., 25/310/001" required>
            </div>
            
            <button type="submit" class="btn">Send OTP to Registered Email</button>
        </form>
        
        <a href="../views/login_view.php" class="back-link">← Back to Login</a>
    </div>

    <script>
        // Auto-focus the input field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('admissionNo').focus();
        });
    </script>
</body>
</html>