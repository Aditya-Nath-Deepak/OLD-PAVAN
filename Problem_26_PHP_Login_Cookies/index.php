<?php
$conn = new mysqli('localhost', 'root', 'root', 'userdb');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $conn->query("INSERT INTO users (username, password) VALUES ('$user', '$pass')");
        echo "Registered!";
    } elseif (isset($_POST['login'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $result = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");
        if ($result->num_rows > 0) {
            session_start();
            $_SESSION['user'] = $user;
            setcookie('user', $user, time() + 3600);
            echo "Logged in! Cookie set.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login Module</title></head>
<body>
    <h2>Register</h2>
    <form method="POST">
        Username: <input name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <button name="register" type="submit">Register</button>
    </form>
    <h2>Login</h2>
    <form method="POST">
        Username: <input name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <button name="login" type="submit">Login</button>
    </form>
    <?php if (isset($_COOKIE['user'])): ?>
        <p>Welcome back, <?= $_COOKIE['user'] ?>!</p>
    <?php endif; ?>
</body>
</html>
