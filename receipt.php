<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$product  = $_POST['product'] ?? 'Unknown Product';
$price    = $_POST['price'] ?? '0.00';
$name     = $_SESSION['name'];
$email    = $_SESSION['email'];
$date     = date('Y-m-d H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receipt</title>
  <style>
    body {
      font-family: Arial;
      padding: 40px;
      background: #f5f7fa;
    }
    .receipt {
      background: white;
      padding: 30px;
      max-width: 500px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }
    h2 {
      text-align: center;
    }
    .item {
      margin: 20px 0;
      font-size: 18px;
    }
    .thank {
      margin-top: 30px;
      text-align: center;
      color: green;
    }
  </style>
</head>
<body>
  <div class="receipt">
    <h2>🧾 Purchase Receipt</h2>
    <div class="item"><strong>Name:</strong> <?= htmlspecialchars($name); ?></div>
    <div class="item"><strong>Email:</strong> <?= htmlspecialchars($email); ?></div>
    <div class="item"><strong>Product:</strong> <?= htmlspecialchars($product); ?></div>
    <div class="item"><strong>Total Paid:</strong> RM<?= number_format($price, 2); ?></div>
    <div class="item"><strong>Date:</strong> <?= $date; ?></div>

    <p class="thank">✅ Thank you for your purchase!</p>
  </div>
</body>
</html>     
