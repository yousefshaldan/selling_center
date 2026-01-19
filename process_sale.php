<?php
session_start();
include "db.php";

$product_id = (int) $_POST['product_id'];
$quantity = (int) $_POST['quantity'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");
$product = mysqli_fetch_assoc($result);

if ($product && $product['quantity'] >= $quantity) {
    $newQty = $product['quantity'] - $quantity;
    mysqli_query($conn, "UPDATE products SET quantity=$newQty WHERE id=$product_id");
    echo "Product sold successfully";
} else {
    echo "Not enough quantity";
}
?>
