<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: login.php');
$conn = new mysqli('localhost', 'root', 'root', 'complaints');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $complaint = $_POST['complaint'];
    $conn->query("INSERT INTO complaints (student, complaint) VALUES ('{$_SESSION['user']}', '$complaint')");
    echo "Complaint submitted!";
}
?>
<!DOCTYPE html>
<html>
<head><title>Complaint</title></head>
<body>
    <h2>Register Complaint</h2>
    <form method="POST">
        <textarea name="complaint" required></textarea><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
