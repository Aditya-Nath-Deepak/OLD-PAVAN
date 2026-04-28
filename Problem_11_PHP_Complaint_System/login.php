<?php
session_start();
$conn = new mysqli('localhost', 'root', 'root', 'complaints');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];
    $result = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass' AND role='$role'");
    if ($result->num_rows > 0) {
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ' . ($role == 'student' ? 'complaint.php' : 'admin.php'));
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <h2>Login</h2>
    <form method="POST">
        Username: <input name="username" required><br>
        Password: <input type="password" name="password" required><br>
        Role: <select name="role">
            <option value="student">Student</option>
            <option value="admin">Admin</option>
        </select><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
