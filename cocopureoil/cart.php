<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
?>

<h2>Your Shopping Cart</h2>
<?php if (count($cart) === 0): ?>
  <p>Your cart is empty. <a href="index.html">Continue Shopping</a></p>
<?php else: ?>
  <table border="1" cellpadding="10">
    <tr>
      <th>Product</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Total</th>
    </tr>
    <?php $grandTotal = 0; ?>
    <?php foreach ($cart as $item): ?>
      <tr>
        <td><?= htmlspecialchars($item['product']) ?></td>
        <td>₹<?= $item['price'] ?></td>
        <td><?= $item['quantity'] ?></td>
        <td>₹<?= $item['price'] * $item['quantity'] ?></td>
      </tr>
      <?php $grandTotal += $item['price'] * $item['quantity']; ?>
    <?php endforeach; ?>
    <tr>
      <td colspan="3"><strong>Grand Total</strong></td>
      <td><strong>₹<?= $grandTotal ?></strong></td>
    </tr>
  </table>
  <br>
  <form action="checkout.php" method="POST">
    <button type="submit">Checkout</button>
  </form>
<?php endif; ?>
