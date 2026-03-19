<<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gadget Galaxy</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

<header>
  <div class="nav-container">
    <h1 class="site-title">🚀 Gadget Galaxy</h1>

    <nav class="nav-right">
      <a href="homepage.php">Home</a>
      <a href="cart.php">Cart</a>
      <div class="dropdown">
        <button class="dropbtn">Categories</button>
        <div class="dropdown-content">
          <a href="phones.php">Smartphones</a>
          <a href="laptops.php">Laptops</a>
          <a href="headphones.php">Headphones</a>
          <a href="smartwatches.php">Smart Watches</a>
          <a href="gaming.php">Gaming Consoles</a>
        </div>
      </div>

      <?php if (isset($_SESSION['name'])): ?>
        <a href="account.php">👤 <?= htmlspecialchars($_SESSION['name']) ?></a>
        <a href="logout.php" class="logout-btn">Logout</a>
      <?php else: ?>
        <a href="index.php" class="login-btn">👤 Login</a>
      <?php endif; ?>

      

    </nav>
  </div>

  <style>
    body {
       font-family: Arial; 
       padding: 20px;
       }
    table {
       width: 100%; 
       border-collapse: collapse; 
       margin-bottom: 20px; 
      }
    th, td { 
      padding: 10px; 
      border: 1px solid #ddd; 
      text-align: center;
       color: white;
       }
    .total { 
      
      font-weight: bold; f
      ont-size: 18px; 
      color: white; 
    }
    .btn {
  padding: 6px 12px;
  font-size: 14px;
  background: rgb(135, 170, 143);
  color: black;
  text-decoration: none;
  border-radius: 4px;
  border: none;
  cursor: pointer;
  display: inline-block;
  width: auto;
}

    .remove-btn { 
      background: #dc3545; 
      color: white; 
      border: none; 
      padding: 6px 10px; 
      cursor: pointer; 
      border-radius: 5px; 
    }
    #emptyMessage { 
      text-align: center; 
      font-style: italic; 
      color: gray; }
      a {
    text-decoration: none;
    color: white; /* or your desired color */
  }

  a:hover {
    text-decoration: none;
    color: #ccc; /* optional: change color on hover */
  }

  .nav-right a {
    margin-left: 20px;
    font-weight: bold;
  }
  </style>
  </header>
</head>
<body>

  <h1>🛒 Your Cart</h1>
  <p id="emptyMessage"></p>
  <table id="cartTable">
    <tr>
      <th>Product</th>
      <th>Code</th>
      <th>Price (RM)</th>
      <th>Quantity</th>
      <th>Subtotal (RM)</th>
      <th>Action</th>
    </tr>
  </table>

  <p class="total" id="totalPrice"></p>
 <form id="checkoutForm" method="post" action="checkout.php">
  <input type="hidden" name="cartData" id="cartData" />
  <button type="submit" class="btn">Proceed to Checkout</button>
</form>

<script>
  document.getElementById('checkoutForm').addEventListener('submit', function (e) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
      e.preventDefault();
      alert("❌ Your cart is empty.");
      return;
    }
    document.getElementById('cartData').value = JSON.stringify(cart);
  });
</script>


  <script src="carts.js"></script>
</body>
</html>
