<?php
session_start();

$product = $_GET['product'] ?? '';
$code = $_GET['code'] ?? '';
$price = $_GET['price'] ?? '';
$quantity = $_GET['quantity'] ?? 1;

// Save product details to session
$_SESSION['checkout_product'] = [
  'product' => $product,
  'code' => $code,
  'price' => $price,
  'quantity' => $quantity
];

// If user already logged in, go straight to checkout
if (isset($_SESSION['name'])) {
  $query = http_build_query($_SESSION['checkout_product']);
  header("Location: checkout.php?$query");
  exit();
} else {
  // Not logged in, go to login page
  $_SESSION['active_form'] = 'login';
  header("Location: index.php");
  exit();
}
