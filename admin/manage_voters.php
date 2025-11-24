<?php
session_start();
include 'connect.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access denied!'); window.location='index.html';</script>";
    exit();
}

$result = $conn->query("SELECT fullname, admissionNo FROM users WHERE role='student'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Voters</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 700px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #007BFF; color: white; }
        a.btn { padding: 8px 14px; background: #007BFF; color: white; border-radius: 4px; text-decoration: none; }
        a.btn:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
<h2>Registered Voters</h2>
<table>
    <tr>
        <th>Full Name</th>
        <th>Admission No</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['fullname']); ?></td>
        <td><?= htmlspecialchars($row['admissionNo']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<br>
<a class="btn" href="admin.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
