<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = $_POST['product'];
    $price = (int)$_POST['price'];
    $quantity = (int)$_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;

    // Check if product already in cart
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product'] === $product) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    // If product not found, add new item
    if (!$found) {
        $_SESSION['cart'][] = [
            'product' => $product,
            'price' => $price,
            'quantity' => $quantity
        ];
    }

    header("Location: cart.php");
    exit();
}
?>
