<?php
session_start();
require 'config.php';

if (!isset($_SESSION['email'])) {
  header("Location: index.php");
  exit();
}

$email = $_SESSION['email'];
$product = $_POST['product'];
$code = $_POST['code'];
$price = floatval($_POST['price']);
$quantity = intval($_POST['quantity']);
$total = floatval($_POST['total']);

$stmt = $conn->prepare("INSERT INTO orders (email, product_name, product_code, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssddi", $email, $product, $code, $price, $quantity, $total);

if ($stmt->execute()) {
  echo "✅ Order placed successfully!";
  echo "<br><a href='account.php'>View My Account</a>";
} else {
  echo "❌ Failed to place order.";
}
?>
