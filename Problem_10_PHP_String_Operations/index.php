<?php
$result = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $str = $_POST['string'];
    $op = $_POST['operation'];
    switch($op) {
        case 'upper': $result = strtoupper($str); break;
        case 'lower': $result = strtolower($str); break;
        case 'ucfirst': $result = ucfirst($str); break;
        case 'ucwords': $result = ucwords($str); break;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>String Operations</title></head>
<body>
    <h2>PHP String Operations</h2>
    <form method="POST">
        String: <input name="string" required><br>
        <select name="operation">
            <option value="upper">Uppercase</option>
            <option value="lower">Lowercase</option>
            <option value="ucfirst">First Character Uppercase</option>
            <option value="ucwords">All Words First Character Uppercase</option>
        </select><br>
        <button type="submit">Transform</button>
    </form>
    <?php if($result): ?>
        <p>Result: <?= $result ?></p>
    <?php endif; ?>
</body>
</html>
