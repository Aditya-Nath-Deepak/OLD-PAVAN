<?php
session_start();
ini_set('session.gc_maxlifetime', 300);

$conn = new mysqli('localhost', 'root', 'root', 'sessions');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $sessionId = session_id();
    
    $result = $conn->query("SELECT COUNT(*) as count FROM active_sessions WHERE username='$user'");
    $row = $result->fetch_assoc();
    
    if ($row['count'] >= 3) {
        echo "Maximum 3 concurrent sessions allowed!";
    } else {
        $conn->query("INSERT INTO active_sessions (username, session_id, created_at) VALUES ('$user', '$sessionId', NOW())");
        $_SESSION['user'] = $user;
        echo "Session created!";
    }
}

$conn->query("DELETE FROM active_sessions WHERE created_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)");
?>
<!DOCTYPE html>
<html>
<head><title>Session Limit</title></head>
<body>
    <h2>Login (Max 3 Sessions)</h2>
    <form method="POST">
        Username: <input name="username" required><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
