<?php
$conn = new mysqli('localhost', 'root', 'root', 'agrishop');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_product'])) {
        $name = $_POST['product'];
        $price = $_POST['price'];
        $farmer = $_POST['farmer'];
        $conn->query("INSERT INTO products (name, price, farmer) VALUES ('$name', $price, '$farmer')");
    }
}

$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agriculture Shop</title>
</head>
<body>
    <h2>Sell Your Products</h2>
    <form method="POST">
        Product: <input name="product" required><br>
        Price: <input type="number" name="price" required><br>
        Farmer Name: <input name="farmer" required><br>
        <button name="add_product" type="submit">Add Product</button>
    </form>
    <h2>Available Products</h2>
    <table border="1">
        <tr><th>Product</th><th>Price</th><th>Farmer</th></tr>
        <?php while($row = $products->fetch_assoc()): ?>
        <tr><td><?= $row['name'] ?></td><td>Rs. <?= $row['price'] ?></td><td><?= $row['farmer'] ?></td></tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
