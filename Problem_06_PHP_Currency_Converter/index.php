<?php
$rupees = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dollars = $_POST['dollars'];
    $rate = 83;
    $rupees = $dollars * $rate;
}
?>
<!DOCTYPE html>
<html>
<head><title>Currency Converter</title></head>
<body>
    <h2>Dollar to Rupee Converter</h2>
    <form method="POST">
        Dollars: <input type="number" name="dollars" step="0.01" required>
        <button type="submit">Convert</button>
    </form>
    <?php if($rupees): ?>
        <p>Rupees: ₹<?= number_format($rupees, 2) ?></p>
    <?php endif; ?>
</body>
</html>
