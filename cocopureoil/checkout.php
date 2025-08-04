<?php
session_start();

$cart = $_SESSION['cart'] ?? [];

if (count($cart) === 0) {
    echo "Your cart is empty. <a href='index.html'>Shop Now</a>";
    exit();
}

$filename = "orders.csv";
$file = fopen($filename, file_exists($filename) ? "a" : "w");

// Add header if new
if (filesize($filename) === 0) {
    fputcsv($file, ['Product', 'Price', 'Quantity', 'Total', 'Date']);
}

$date = date("Y-m-d H:i:s");
foreach ($cart as $item) {
    fputcsv($file, [
        $item['product'],
        $item['price'],
        $item['quantity'],
        $item['price'] * $item['quantity'],
        $date
    ]);
}

fclose($file);
unset($_SESSION['cart']); // clear cart

echo "<h2 style='text-align:center;'>Thank you for your purchase!</h2>";
echo "<p style='text-align:center;'><a href='index.html'>Continue Shopping</a></p>";
?>
