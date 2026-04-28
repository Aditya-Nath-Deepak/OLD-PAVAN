<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') header('Location: login.php');
$conn = new mysqli('localhost', 'root', 'root', 'complaints');
$complaints = $conn->query("SELECT * FROM complaints");
?>
<!DOCTYPE html>
<html>
<head><title>Admin</title></head>
<body>
    <h2>All Complaints</h2>
    <table border="1">
        <tr><th>Student</th><th>Complaint</th></tr>
        <?php while($row = $complaints->fetch_assoc()): ?>
        <tr><td><?= $row['student'] ?></td><td><?= $row['complaint'] ?></td></tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
