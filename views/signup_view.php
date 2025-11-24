<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Signup - UDUS Voting System</title>
  <style>
    body {
      background: url('../assets/images/udus logo.png') center/cover no-repeat;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    form {
      background: rgba(0, 0, 0, 0.75);
      color: white;
      padding: 30px;
      border-radius: 10px;
      width: 320px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .form-group {
      margin-bottom: 15px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      box-sizing: border-box;
    }
    button {
      width: 100%;
      padding: 10px;
      background-color: #4caf50;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      font-size: 1rem;
      margin-top: 10px;
    }
    button:hover {
      opacity: 0.9;
    }
    .login-link {
      text-align: center;
      margin-top: 15px;
    }
    .login-link a {
      color: #4caf50;
      text-decoration: none;
    }
    .password-match {
      color: #4caf50;
      font-size: 0.8rem;
      margin-top: 5px;
    }
    .password-mismatch {
      color: #f44336;
      font-size: 0.8rem;
      margin-top: 5px;
    }
    .admission-prefix {
      display: flex;
      align-items: center;
    }
    .prefix {
      background: #555;
      color: white;
      padding: 10px;
      border-radius: 6px 0 0 6px;
      border-right: none;
    }
    .admission-input {
      border-radius: 0 6px 6px 0;
      flex: 1;
    }
  </style>
</head>
<body>
  <form id="signupForm" method="POST" action="../middleware/signup.php">
    <h2>Student Signup</h2>

    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="fullname" required />
    </div>

    <div class="form-group">
      <label>Admission Number</label>
      <div class="admission-prefix">
        <span class="prefix">25/310/</span>
        <input type="text" name="admissionNo" id="admissionNo" class="admission-input" required placeholder="001" maxlength="3" />
      </div>
    </div>

    <div class="form-group">
      <label>Email Address</label>
      <input type="email" name="email" id="email" required placeholder="e.g. yourname@gmail.com" />
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" id="password" required />
    </div>

    <div class="form-group">
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" id="confirm_password" required />
      <div id="passwordMatchMessage"></div>
    </div>

    <button type="submit">Sign Up & Verify Email</button>

    <div class="login-link">
      <p>Already have an account? <a href="./login_view.php">Login</a></p>
    </div>
  </form>

  <script>
    document.getElementById('signupForm').addEventListener('submit', function(e) {
      const admissionSuffix = document.getElementById('admissionNo').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;

      // Validate admission number suffix (last 3 digits)
      const admissionPattern = /^\d{3}$/;
      if (!admissionPattern.test(admissionSuffix)) {
        e.preventDefault();
        alert("Invalid admission number! Please enter the last 3 digits only (e.g., 001)");
        return;
      }

      // Validate email format
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        e.preventDefault();
        alert("Please enter a valid email address!");
        return;
      }

      // Check password match
      if (password !== confirmPassword) {
        e.preventDefault();
        alert("Passwords do not match!");
        return;
      }

      // Check password length
      if (password.length < 6) {
        e.preventDefault();
        alert("Password must be at least 6 characters long!");
        return;
      }
    });

    // Real-time password matching
    document.getElementById('confirm_password').addEventListener('input', function() {
      const password = document.getElementById('password').value;
      const confirmPassword = this.value;
      const messageElement = document.getElementById('passwordMatchMessage');

      if (confirmPassword === '') {
        messageElement.innerHTML = '';
        messageElement.className = '';
      } else if (password === confirmPassword) {
        messageElement.innerHTML = '✓ Passwords match';
        messageElement.className = 'password-match';
      } else {
        messageElement.innerHTML = '✗ Passwords do not match';
        messageElement.className = 'password-mismatch';
      }
    });

    // Auto-focus admission number field
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('admissionNo').focus();
    });
  </script>
</body>
</html>






