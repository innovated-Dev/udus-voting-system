
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - UDUS Online Voting System</title>
  <style>
    body {
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      background-image: url('./udus logo.png');
      background-size: cover;
      background-position: center;
      font-family: Arial, sans-serif;
    }

    .login-container {
      background: rgba(0, 0, 0, 0.65);
      color: white;
      padding: 30px 40px;
      border-radius: 12px;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5);
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #4caf50;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 10px;
    }

    button:hover {
      opacity: 0.9;
    }

    p {
      margin-top: 12px;
    }

    a {
      color: #4caf50;
      text-decoration: none;
    }

    .forgot-password {
      display: block;
      margin-top: 10px;
      color: #ff6b6b;
      text-decoration: none;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    .alert-info {
      background: #e3f2fd;
      color: #4caf50;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login - UDUS Voting System</h2>
    
    <div class="alert-info">
      🔐 Secure Student Union Election Portal
    </div>

    <form method="POST" action="../middleware/login.php">
      <input type="text" name="admissionNo" placeholder="Admission Number" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>

    <a href="forgot_password_view.php" class="forgot-password">Forgot Password?</a>

    <p>Don't have an account? <a href="./signup_view.php">Sign up</a></p>
    
    <div style="margin-top: 15px; font-size: 0.8rem; color: #ccc;">
      <strong>Admin Login:</strong> ADMIN001 / admin123
    </div>
  </div>

  <script>
    // Show success message if redirected from email verification
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('verified')) {
      alert('Email verified successfully! You can now login.');
    }
    
    if (urlParams.has('reset_success')) {
      alert('Password reset successfully! You can now login with your new password.');
    }
  </script>
</body>
</html>