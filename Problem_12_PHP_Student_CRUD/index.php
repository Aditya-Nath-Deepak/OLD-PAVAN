<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        input { margin: 5px; padding: 5px; }
    </style>
    <script>
        function validate() {
            let name = document.getElementById('name').value;
            let email = document.getElementById('email').value;
            if (name.length < 3) { alert('Name too short'); return false; }
            if (!email.includes('@')) { alert('Invalid email'); return false; }
            return true;
        }
    </script>
</head>
<body>
    <h2>Student Management</h2>
    <form method="POST" onsubmit="return validate()">
        <input type="hidden" name="action" value="add">
        Name: <input id="name" name="name" required><br>
        Email: <input id="email" name="email" required><br>
        <button type="submit">Add</button>
    </form>
    <?php
    $conn = new mysqli('localhost', 'root', 'root', 'school');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($_POST['action'] == 'add') {
            $conn->query("INSERT INTO students (name, email) VALUES ('{$_POST['name']}', '{$_POST['email']}')");
        } elseif ($_POST['action'] == 'delete') {
            $conn->query("DELETE FROM students WHERE id={$_POST['id']}");
        }
    }
    $students = $conn->query("SELECT * FROM students");
    ?>
    <table>
        <tr><th>Name</th><th>Email</th><th>Action</th></tr>
        <?php while($row = $students->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
