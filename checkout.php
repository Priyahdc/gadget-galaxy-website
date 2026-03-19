<?php
session_start();
require 'config.php';
date_default_timezone_set('Asia/Kuala_Lumpur');

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
  header("Location: index.php");
  exit();
}

$cartItems = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cartData'])) {
  $cartItems = json_decode($_POST['cartData'], true);
}

// GET (Buy Now)
$product = $_GET['product'] ?? null;
$price = isset($_GET['price']) ? floatval($_GET['price']) : null;
$code = $_GET['code'] ?? null;
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
$showSingleProduct = !empty($product) && !empty($price) && !empty($code);

// POST (Update Qty)
if (isset($_POST['updateQty'])) {
  $product = $_POST['product'];
  $price = $_POST['price'];
  $code = $_POST['code'];
  $quantity = $_POST['quantity'];
  header("Location: checkout.php?product=$product&price=$price&code=$code&quantity=$quantity");
  exit();
}

// POST (Confirm Single Product Buy)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmBuyNow'])) {
  $email = $_SESSION['email'];
  $product = $_POST['product'];
  $code = $_POST['code'];
  $price = floatval($_POST['price']);
  $quantity = intval($_POST['quantity']);
  $total = $price * $quantity;

  $stmt = $conn->prepare("INSERT INTO orders (email, product_name, product_code, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssddi", $email, $product, $code, $price, $quantity, $total);
  $stmt->execute();
  $stmt->close();

  $_SESSION['show_receipt'] = true;
  $_SESSION['receipt_no'] = uniqid('RCPT-');
  $_SESSION['receipt_product'] = $product;
  $_SESSION['receipt_quantity'] = $quantity;
  $_SESSION['receipt_price'] = $price;

  header("Location: checkout.php");
  exit();
}

// POST (Confirm Cart Purchase)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['products'])) {
  $email = $_SESSION['email'];
  $totalAmount = 0;
  $receiptId = uniqid('RCPT-');
  $productList = [];

  foreach ($_POST['products'] as $json) {
    $item = json_decode($json, true);
    $name = $item['name'];
    $code = $item['code'];
    $price = floatval($item['price']);
    $qty = intval($item['quantity']);
    $subtotal = $price * $qty;
    $totalAmount += $subtotal;

    $stmt = $conn->prepare("INSERT INTO orders (email, product_name, product_code, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddi", $email, $name, $code, $price, $qty, $subtotal);
    $stmt->execute();
    $stmt->close();

    $productList[] = "$name (x$qty)";
  }

  $_SESSION['show_receipt'] = true;
  $_SESSION['receipt_no'] = $receiptId;
  $_SESSION['receipt_product'] = implode(", ", $productList);
  $_SESSION['receipt_quantity'] = '-';
  $_SESSION['receipt_price'] = $totalAmount;

  header("Location: checkout.php");
  exit();
}

$showReceiptButton = isset($_SESSION['show_receipt']) && !isset($_POST['viewReceipt']);
$showReceipt = isset($_SESSION['show_receipt']) && isset($_POST['viewReceipt']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('pur.jpg') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 1000px;
      margin: 140px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }
    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #100639;
      padding: 15px 30px;
    }
    .site-title {
      font-size: 1.8rem;
      color: #fff;
      font-weight: bold;
    }
    .nav-right a {
      color: #fff;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
      font-size: 1rem;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    .total { text-align: right; font-weight: bold; margin-top: 20px; }
    .btn {
      display: block;
      width: 30%;
      background: #0069d9;
      color: white;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      margin-top: 20px;
      cursor: pointer;
    }
    .btn:hover { background: #0056b3; }
    .btn-secondary {
      background-color: #343a40;
      color: #fff;
      width: 30%;
      padding: 12px;
      font-size: 16px;
      margin-top: 20px;
      border-radius: 8px;
      border: none;
    }
    .btn-secondary:hover { background-color: #23272b; }
    .receipt {
      background: #fefefe;
      border: 1px solid #ccc;
      margin-top: 30px;
      padding: 20px;
      border-radius: 10px;
      display: <?= $showReceipt ? 'block' : 'none' ?>;
    }
    .back-link {
      display: block;
      margin-top: 20px;
      text-align: center;
      color: #007bff;
      text-decoration: none;
    }
  </style>
</head>
<body>
<header>
  <div class="nav-container">
    <div class="site-title">🚀 Gadget Galaxy</div>
    <nav class="nav-right">
      <a href="homepage.php">Home</a>
      <a href="cart.php">Cart</a>
    </nav>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- add this ↓ just below -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

</header>

<div class="container">
  <h2>📟 Checkout</h2>

  <table>
    <tr>
      <th>Product</th><th>Code</th><th>Price</th><th>Quantity</th><th>Subtotal</th>
    </tr>

    <?php if ($showSingleProduct): ?>
      <form method="post">
        <input type="hidden" name="product" value="<?= htmlspecialchars($product) ?>">
        <input type="hidden" name="price" value="<?= $price ?>">
        <input type="hidden" name="code" value="<?= htmlspecialchars($code) ?>">
        <tr>
          <td><?= htmlspecialchars($product) ?></td>
          <td><?= htmlspecialchars($code) ?></td>
          <td>RM<?= number_format($price, 2) ?></td>
          <td>
            <input type="number" name="quantity" value="<?= $quantity ?>" min="1" max="100" required style="width: 60px;">
            <button type="submit" name="updateQty">Update</button>
          </td>
          <td>RM<?= number_format($price * $quantity, 2) ?></td>
        </tr>
      </form>
    <?php elseif (!empty($cartItems)): ?>
      <?php $totalCart = 0; ?>
      <?php foreach ($cartItems as $item): ?>
        <?php
          $name = htmlspecialchars($item['name']);
          $code = htmlspecialchars($item['code']);
          $price = floatval($item['price']);
          $qty = intval($item['quantity']);
          $subtotal = $price * $qty;
          $totalCart += $subtotal;
        ?>
        <tr>
          <td><?= $name ?></td>
          <td><?= $code ?></td>
          <td>RM<?= number_format($price, 2) ?></td>
          <td><?= $qty ?></td>
          <td>RM<?= number_format($subtotal, 2) ?></td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </table>

  <?php if ($showSingleProduct): ?>
    <p class="total">Total: RM<?= number_format($price * $quantity, 2) ?></p>
    <form method="post">
      <input type="hidden" name="product" value="<?= htmlspecialchars($product) ?>">
      <input type="hidden" name="code" value="<?= htmlspecialchars($code) ?>">
      <input type="hidden" name="price" value="<?= $price ?>">
      <input type="hidden" name="quantity" value="<?= $quantity ?>">
      <button type="submit" name="confirmBuyNow" class="btn">✅ Confirm & Pay</button>
    </form>
  <?php elseif (!empty($cartItems)): ?>
    <p class="total">Total: RM<?= number_format($totalCart, 2) ?></p>
    <form method="post">
      <?php foreach ($cartItems as $item): ?>
        <input type="hidden" name="products[]" value='<?= json_encode($item) ?>'>
      <?php endforeach; ?>
      <button type="submit" class="btn">✅ Confirm & Pay</button>
    </form>
  <?php endif; ?>

  <?php if ($showReceiptButton): ?>
    <form method="post">
      <button type="submit" name="viewReceipt" class="btn-secondary">📄 View Receipt</button>
    </form>
  <?php endif; ?>

  <?php if ($showReceipt): ?>
    <div class="receipt" id="receiptDetails">
      <?php
        $name = $_SESSION['name'];
        $email = $_SESSION['email'];
        $product = $_SESSION['receipt_product'];
        $quantity = $_SESSION['receipt_quantity'];
        $price = $_SESSION['receipt_price'];
        $receipt_no = $_SESSION['receipt_no'];
        $date = date("Y-m-d H:i:s");
        $total = $price;

        echo "<h3>Receipt</h3>";
        echo "<table style='width:100%; border-collapse: collapse;'>";
        echo "<tr><th style='text-align:left; padding:8px;'>Customer</th><td style='padding:8px;'>$name</td></tr>";
        echo "<tr><th style='text-align:left; padding:8px;'>Email</th><td style='padding:8px;'>$email</td></tr>";
        echo "<tr><th style='text-align:left; padding:8px;'>Receipt No</th><td style='padding:8px;'>$receipt_no</td></tr>";
        echo "<tr><th style='text-align:left; padding:8px;'>Date</th><td style='padding:8px;'>$date</td></tr>";
        echo "<tr><th style='text-align:left; padding:8px;'>Product(s)</th><td style='padding:8px;'>$product</td></tr>";
        echo "<tr><th style='text-align:left; padding:8px;'>Total</th><td style='padding:8px;'>RM" . number_format($total, 2) . "</td></tr>";
        echo "</table>";
        echo "<p style='margin-top:15px;'><em>Thank you for your purchase!</em></p>";

      ?>
      <button class="btn-secondary" onclick="downloadPDF()">⬇️ Download PDF</button>
    </div>
  <?php endif; ?>

  <a href="cart.php" class="back-link">← Back to Cart</a>
</div>

<script>
function downloadPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  // ---------- data ----------
  const name      = "<?= $_SESSION['name'] ?>";
  const email     = "<?= $_SESSION['email'] ?>";
  const receiptNo = "<?= $_SESSION['receipt_no'] ?>";
  const date      = "<?= date('Y-m-d H:i:s') ?>";
  const product   = "<?= $_SESSION['receipt_product'] ?>";
  const total     = <?= $_SESSION['receipt_price'] ?>;

  // ---------- title ----------
  doc.setFont("helvetica", "bold");
  doc.setFontSize(16);
  doc.text("Receipt", 14, 20);

  // ---------- table ----------
  doc.autoTable({
    startY: 28,          // space below the title
    head: [['Field', 'Details']],
    body: [
      ['Customer',   name],
      ['Email',      email],
      ['Receipt No', receiptNo],
      ['Date',       date],
      ['Product(s)', product],
      ['Total',      'RM' + total.toFixed(2)],
    ],
    theme: 'grid',
    styles:   { cellPadding: 3, fontSize: 11 },
    headStyles: { fillColor: [240, 240, 240],
                  textColor: [0, 0, 0],
     }
  });

  // ---------- footer note ----------
  const finalY = doc.lastAutoTable.finalY + 10;
  doc.setFont("helvetica", "italic");
  doc.setFontSize(12);
  doc.text("Thank you for your purchase!", 14, finalY);

  // ---------- save ----------
  doc.save("receipt.pdf");
}

</script>

</body>
</html>

<?php
if (isset($_POST['viewReceipt'])) {
  unset($_SESSION['receipt_product']);
  unset($_SESSION['receipt_quantity']);
  unset($_SESSION['receipt_price']);
  unset($_SESSION['show_receipt']);
  unset($_SESSION['receipt_no']);
}
?>
