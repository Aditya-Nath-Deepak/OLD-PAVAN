<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Electricity Bill Calculator</h2>
        <form method="POST">
            <input type="number" name="units" class="form-control" placeholder="Enter units" required>
            <button type="submit" class="btn btn-primary mt-2">Calculate</button>
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $units = $_POST['units'];
            $bill = 0;
            if ($units <= 50) $bill = $units * 3.5;
            elseif ($units <= 150) $bill = 50 * 3.5 + ($units - 50) * 4;
            elseif ($units <= 250) $bill = 50 * 3.5 + 100 * 4 + ($units - 150) * 5.2;
            else $bill = 50 * 3.5 + 100 * 4 + 100 * 5.2 + ($units - 250) * 6.5;
            echo "<p class='mt-3'>Bill: Rs. " . number_format($bill, 2) . "</p>";
        }
        ?>
    </div>
</body>
</html>
