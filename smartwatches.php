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
  <h1>Smart Watches</h1>
    <div class="details-grid">
      <div class="product-card">
        <img src="images/applewatch.png" alt="Apple Watch Series 9">
        <h2>Apple Watch Series 9</h2>
        <p>Product Code: AWS9-101</p>
        <p>Price: RM1899</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Apple Watch Series 9', code: 'AWS9-101', price: 1899 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Apple Watch Series 9">
          <input type="hidden" name="code" value="AWS9-101">
          <input type="hidden" name="price" value="1899">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/galaxywatch.png" alt="Galaxy Watch 6">
        <h2>Galaxy Watch 6</h2>
        <p>Product Code: GW6-202</p>
        <p>Price: RM1200</p>
       <button class="add-to-cart" onclick="addToCart({ name: 'Galaxy Watch 6', code: 'GW6-202', price: 1200 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Galaxy Watch 6">
          <input type="hidden" name="code" value="GW6-202">
          <input type="hidden" name="price" value="1200">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/fitbit.png" alt="Fitbit Sense 2">
        <h2>Fitbit Sense 2</h2>
        <p>Product Code: FIT-S2-002</p>
        <p>Price: RM1100</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Fitbit Sense 2', code: 'FIT-S2-002', price: 1100 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Fitbit Sense 2">
          <input type="hidden" name="code" value="FIT-S2-002">
          <input type="hidden" name="price" value="1100">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
  <img src="xiaomi_watch_s4.jpg" alt="Xiaomi Watch S4">
  <h2>Xiaomi Watch S4</h2>
  <p>Product Code: XMWS4</p>
  <p>Price: RM599</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Xiaomi Watch S4', code: 'XMWS4', price: 599 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Xiaomi Watch S4">
    <input type="hidden" name="code" value="XMWS4">
    <input type="hidden" name="price" value="599">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="xiaomi_redmi_watch_5.jpg" alt="Redmi Watch 5">
  <h2>Redmi Watch 5</h2>
  <p>Product Code: RDW5</p>
  <p>Price: RM359</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Redmi Watch 5', code: 'RDW5', price: 359 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Redmi Watch 5">
    <input type="hidden" name="code" value="RDW5">
    <input type="hidden" name="price" value="359">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="redmi lite.jpg" alt="Redmi Watch 5 Lite">
  <h2>Redmi Watch 5 Lite</h2>
  <p>Product Code: RDW5L</p>
  <p>Price: RM199</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Redmi Watch 5 Lite', code: 'RDW5L', price: 199 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Redmi Watch 5 Lite">
    <input type="hidden" name="code" value="RDW5L">
    <input type="hidden" name="price" value="199">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="Xiaomi-Watch-2-Pro.jpg" alt="Xiaomi Watch 2 Pro">
  <h2>Xiaomi Watch 2 Pro</h2>
  <p>Product Code: XMW2P</p>
  <p>Price: RM859</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Xiaomi Watch 2 Pro', code: 'XMW2P', price: 859 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Xiaomi Watch 2 Pro">
    <input type="hidden" name="code" value="XMW2P">
    <input type="hidden" name="price" value="859">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="apple watch.jpg" alt="Apple Watch Series 10">
  <h2>Apple Watch Series 10</h2>
  <p>Product Code: APLS10</p>
  <p>Price: RM1799</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Apple Watch Series 10', code: 'APLS10', price: 1799 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Apple Watch Series 10">
    <input type="hidden" name="code" value="APLS10">
    <input type="hidden" name="price" value="1799">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="Apple-Watch-Ultra-2.jpg" alt="Apple Watch Ultra 2">
  <h2>Apple Watch Ultra 2</h2>
  <p>Product Code: APLU2</p>
  <p>Price: RM3799</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Apple Watch Ultra 2', code: 'APLU2', price: 3799 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Apple Watch Ultra 2">
    <input type="hidden" name="code" value="APLU2">
    <input type="hidden" name="price" value="3799">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="Apple-Watch-SE-2nd-Gen.jpg" alt="Apple Watch SE">
  <h2>Apple Watch SE</h2>
  <p>Product Code: APLSE</p>
  <p>Price: RM999</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'Apple Watch SE', code: ' APLSE', price: 999 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="Apple Watch SE">
    <input type="hidden" name="code" value="APLSE">
    <input type="hidden" name="price" value="999">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="honor watch 5.jpg" alt="HONOR Watch 5">
  <h2>HONOR Watch 5</h2>
  <p>Product Code: HNRW5</p>
  <p>Price: RM599</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HONOR Watch 5', code: 'HNRW5', price: 599 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HONOR Watch 5">
    <input type="hidden" name="code" value="HNRW5">
    <input type="hidden" name="price" value="599">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="honor band 10.jpg" alt="HONOR Band 10">
  <h2>HONOR Band 10</h2>
  <p>Product Code: HNRB10</p>
  <p>Price: RM149</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HONOR Band 10', code: 'HNRB10', price: 149 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HONOR Band 10">
    <input type="hidden" name="code" value="HNRB10">
    <input type="hidden" name="price" value="149">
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