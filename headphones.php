<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Gadget Galaxy</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .popup {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color:rgb(154, 166, 157);
      color: black;
      padding: 10px 20px;
      border-radius: 5px;
      display: none;
      z-index: 1000;
    }
  </style>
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

    <form action="search.php" method="GET" class="search-bar">
    <input type="text" name="query" placeholder="Search products..." required>
    <button type="submit">🔍</button>
  </form>
</nav>
  </div>
  <?php
if (isset($_SESSION['search_error'])) {
  echo "<p style='color: red; font-weight: bold; margin-top: 20px;'>" . $_SESSION['search_error'] . "</p>";
  unset($_SESSION['search_error']);
}
?>

  </header>

  <section class="category-section">
    <div style="text-align: center;">
  <h1>Headphones</h1>
    <div class="details-grid">
      <div class="product-card">
        <img src="images/airpods.png" alt="AirPods Pro">
        <h2>AirPods Pro</h2>
        <p>Product Code: APPRO-002</p>
        <p>Price: RM1199</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'AirPods Pro', code: 'APPRO-002', price: 1199 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="AirPods Pro">
          <input type="hidden" name="code" value="APPRO-002">
          <input type="hidden" name="price" value="1199">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/sony.png" alt="Sony WH-1000XM5">
        <h2>Sony WH-1000XM5</h2>
        <p>Product Code: SONY-HX5-204</p>
        <p>Price: RM1299</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Sony WH-1000XM5', code: 'SONY-HX5-204', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Sony WH-1000XM5">
          <input type="hidden" name="code" value="SONY-HX5-204">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/bose.png" alt="Bose QC45">
        <h2>Bose QC45</h2>
        <p>Product Code: BOSE-QC45-123</p>
        <p>Price: RM1099</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Bose QC45', code: 'BOSE-QC45-123', price: 1099 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php" >
          <input type="hidden" name="product" value="Bose QC45">
          <input type="hidden" name="code" value="BOSE-QC45-123">
          <input type="hidden" name="price" value="1099">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
  <img src="jbl quantum.jpg" alt="JBL Quantum 610">
  <h2>JBL Quantum 610</h2>
  <p>Product Code: JBLQ610</p>
  <p>Price: RM749</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'JBL Quantum 610', code: 'JBLQ610', price: 749 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="JBL Quantum 610">
    <input type="hidden" name="code" value="JBLQ610">
    <input type="hidden" name="price" value="749">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="jbl m3.jpg" alt="JBL Tour One M3">
  <h2>JBL Tour One M3</h2>
  <p>Product Code: JBLT1M3</p>
  <p>Price: RM1899</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'JBL Tour One M3', code: 'JBLT1M3', price: 1899 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="JBL Tour One M3">
    <input type="hidden" name="code" value="JBLT1M3">
    <input type="hidden" name="price" value="1899">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="jbl quantum.jpg" alt="JBL Quantum 100M2">
  <h2>JBL Quantum 100M2</h2>
  <p>Product Code: JBL100M2</p>
  <p>Price: RM249</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'JBL Quantum 100M2', code: 'JBL100M2', price: 249 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="JBL Quantum 100M2">
    <input type="hidden" name="code" value="JBL100M2">
    <input type="hidden" name="price" value="249">
    <input type="hidden" name="quantity" value="1">
    <button type="submit"class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="ULT wear.jpg" alt="ULT WEAR">
  <h2>ULT WEAR</h2>
  <p>Product Code: ULTW799</p>
  <p>Price: RM799</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'ULT WEAR', code: 'ULTW799', price: 799 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="ULT WEAR">
    <input type="hidden" name="code" value="ULTW799">
    <input type="hidden" name="price" value="799">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="sony inzone.jpg" alt="INZONE H9">
  <h2>INZONE H9</h2>
  <p>Product Code: INZH9</p>
  <p>Price: RM999</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'INZONE H9', code: 'INZH9', price: 999 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="INZONE H9">
    <input type="hidden" name="code" value="INZH9">
    <input type="hidden" name="price" value="999">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="sony wh.jpg" alt="WH-1000XM5">
  <h2>WH-1000XM5</h2>
  <p>Product Code: XM5WH</p>
  <p>Price: RM1499</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'WH-1000XM5', code: 'XM5WH', price: 1499 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="WH-1000XM5">
    <input type="hidden" name="code" value="XM5WH">
    <input type="hidden" name="price" value="1499">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="steelseries.jpg" alt="SteelSeries Arctis Nova Pro">
  <h2>Arctis Nova Pro</h2>
  <p>Product Code: SSANP</p>
  <p>Price: RM1229</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Arctis Nova Pro', code: 'SSANP', price: 1229 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Arctis Nova Pro">
    <input type="hidden" name="code" value="SSANP">
    <input type="hidden" name="price" value="1229">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="edififer.jpeg" alt="Edifier W600BT">
  <h2>Edifier W600BT</h2>
  <p>Product Code: EDF600</p>
  <p>Price: RM159</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Edifier W600BT', code: 'EDF600', price: 159 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Edifier W600BT">
    <input type="hidden" name="code" value="EDF600">
    <input type="hidden" name="price" value="159">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="JBL_Quantum_400_Product Image_Hero.png" alt="JBL Quantum 400">
  <h2>JBL Quantum 400</h2>
  <p>Product Code: JBLQ400</p>
  <p>Price: RM599</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'JBL Quantum 400', code: 'JBLQ400', price: 599 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="JBL Quantum 400">
    <input type="hidden" name="code" value="JBLQ400">
    <input type="hidden" name="price" value="599">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>


    </div>
  </section>
   <div id="popup" class="popup">✅ Item added to cart!</div>

  <script src="carts.js"></script>
</body>
</html>
