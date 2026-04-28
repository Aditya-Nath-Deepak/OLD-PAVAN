<?php
$employees = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_start();
    if (!isset($_SESSION['employees'])) $_SESSION['employees'] = [];
    $_SESSION['employees'][] = ['name' => $_POST['name'], 'email' => $_POST['email']];
    $employees = $_SESSION['employees'];
} else {
    session_start();
    $employees = $_SESSION['employees'] ?? [];
}
?>
<!DOCTYPE html>
<html>
<head><title>Employee Records</title></head>
<body>
    <h2>Add Employee</h2>
    <form method="POST">
        Name: <input name="name" required><br>
        Email: <input name="email" required><br>
        <button type="submit">Add</button>
    </form>
    <h2>Employee List</h2>
    <table border="1">
        <tr><th>Name</th><th>Email</th></tr>
        <?php foreach($employees as $e): ?>
        <tr><td><?= $e['name'] ?></td><td><?= $e['email'] ?></td></tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
