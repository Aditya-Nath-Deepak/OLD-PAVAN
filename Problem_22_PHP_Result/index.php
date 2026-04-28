<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>VIT Result System</h2>
        <form method="POST">
            <?php for($i = 1; $i <= 4; $i++): ?>
            <h4>Subject <?= $i ?></h4>
            <input type="number" name="sub<?= $i ?>_mse" placeholder="MSE (30)" class="form-control" required>
            <input type="number" name="sub<?= $i ?>_ese" placeholder="ESE (70)" class="form-control" required>
            <?php endfor; ?>
            <button type="submit" class="btn btn-primary mt-2">Calculate</button>
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $total = 0;
            for($i = 1; $i <= 4; $i++) {
                $total += $_POST["sub{$i}_mse"] * 0.3 + $_POST["sub{$i}_ese"] * 0.7;
            }
            echo "<p class='mt-3'>Total: " . number_format($total, 2) . ", Percentage: " . number_format($total / 4, 2) . "%</p>";
        }
        ?>
    </div>
</body>
</html>
