<?php
session_start();
include 'connect.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access denied!'); window.location='index.html';</script>";
    exit();
}

if (isset($_POST['reset'])) {
    $conn->query("DELETE FROM votes");
    echo "<script>alert('All votes cleared!'); window.location='election_control.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Election Control</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto; text-align: center; }
        button { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; margin: 10px; }
        .danger { background: red; color: white; }
        .back { background: #007BFF; color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; }
        .back:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
<h2>Election Control Panel</h2>
<p>Use this section to manage or reset the election.</p>

<form method="POST">
    <button class="danger" name="reset" onclick="return confirm('Are you sure you want to reset all votes?')">Reset All Votes</button>
</form>

<br>
<a class="back" href="admin.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
