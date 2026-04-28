<?php
$conn = new mysqli('localhost', 'root', 'root', 'attendance');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $roll = $_POST['roll'];
        $conn->query("INSERT INTO students (name, roll) VALUES ('$name', '$roll')");
    } elseif (isset($_POST['attendance'])) {
        foreach ($_POST['present'] as $id) {
            $conn->query("INSERT INTO attendance (student_id, date) VALUES ($id, CURDATE())");
        }
        echo "Attendance marked!";
    }
}

$students = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head><title>Attendance System</title></head>
<body>
    <h2>Student Registration</h2>
    <form method="POST">
        Name: <input name="name" required><br>
        Roll No: <input name="roll" required><br>
        <button name="register" type="submit">Register</button>
    </form>
    <h2>Mark Attendance</h2>
    <form method="POST">
        <?php while($row = $students->fetch_assoc()): ?>
        <input type="checkbox" name="present[]" value="<?= $row['id'] ?>">
        <?= $row['roll'] ?> - <?= $row['name'] ?><br>
        <?php endwhile; ?>
        <button name="attendance" type="submit">Submit</button>
    </form>
</body>
</html>
