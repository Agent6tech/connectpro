<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Remove item from cart if it exists
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

// Recalculate totals (optional if you want to store them in session)
$cart = $_SESSION['cart'] ?? [];

$subtotal = array_sum(array_map(function ($item) {
    return $item['price'] * $item['quantity'];
}, $cart));

$shipping = $subtotal > 0 ? 5.98 : 0;
$tax = $subtotal * 0.12;
$total = $subtotal + $shipping + $tax;

// Optionally store totals in session
$_SESSION['cart_totals'] = [
    'subtotal' => $subtotal,
    'shipping' => $shipping,
    'tax' => $tax,
    'total' => $total
];

// Redirect back to cart
header("Location: shopping-cart.php");
exit;
