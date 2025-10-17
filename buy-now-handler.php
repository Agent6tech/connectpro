<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout-and-shipping.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $image = $_POST['image'] ?? '';
    $quantity = 1;

    if (!$id || !$name || !$price) {
        die("Invalid product data.");
    }

    // Create a single-item cart session for this purchase
    $_SESSION['cart'] = [[
        'id' => $id,
        'name' => $name,
        'price' => floatval($price),
        'quantity' => $quantity,
        'image' => $image
    ]];

    $_SESSION['buy_now'] = true; // mark this as an instant purchase

    header("Location: checkout-and-shipping.php");
    exit();
}
?>
