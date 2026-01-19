<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sell Product</title>
</head>
<body>
<h2>Sell Product</h2>

<form method="post" action="process_sale.php">
    Product ID:
    <input type="number" name="product_id" required><br><br>

    Quantity:
    <input type="number" name="quantity" required><br><br>

    <input type="submit" value="Sell"><br><br>
    <a href="logout.php">Logout</a>

</form>

</body>
</html>
