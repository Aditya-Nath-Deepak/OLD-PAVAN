<?php
$conn = new mysqli('localhost', 'root', 'root', 'restaurant');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item = $_POST['item'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $conn->query("INSERT INTO orders (item, quantity, price) VALUES ('$item', $qty, $price)");
}
$orders = $conn->query("SELECT * FROM orders");
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Orders</title>
</head>
<body>
    <h2>Place Order</h2>
    <form method="POST">
        Item: <input name="item" required><br>
        Quantity: <input type="number" name="qty" required><br>
        Price: <input type="number" name="price" required><br>
        <button type="submit">Order</button>
    </form>
    <h2>Orders</h2>
    <table border="1">
        <tr><th>Item</th><th>Quantity</th><th>Price</th></tr>
        <?php while($row = $orders->fetch_assoc()): ?>
        <tr><td><?= $row['item'] ?></td><td><?= $row['quantity'] ?></td><td><?= $row['price'] ?></td></tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
