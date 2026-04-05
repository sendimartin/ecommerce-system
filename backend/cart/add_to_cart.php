<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Not logged in";
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 1;

$sql = "INSERT INTO cart (user_id, product_id, quantity)
        VALUES ('$user_id', '$product_id', '$quantity')";

$conn->query($sql);

echo "Added to cart";
?>