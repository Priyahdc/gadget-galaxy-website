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
  <h1>Gaming Consoles</h1>
</div>
    <div class="details-grid">

      <div class="product-card">
        <img src="images/ps5.png" alt="PlayStation 5">
        <h2>PlayStation 5</h2>
        <p>Product Code: PS5-001</p>
        <p>Price: RM2499</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'PlayStation 5', code: 'PS5-001', price: 2499 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="PlayStation 5">
          <input type="hidden" name="code" value="PS5-001">
          <input type="hidden" name="price" value="2499">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/xbox.png" alt="Xbox Series X">
        <h2>Xbox Series X</h2>
        <p>Product Code: XBX-002</p>
        <p>Price: RM2399</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Xbox Series X', code: 'XBX-002', price: 2399 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Xbox Series X">
          <input type="hidden" name="code" value="XBX-002">
          <input type="hidden" name="price" value="2399">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="nintendo switch.jpg" alt="Nintendo Switch">
        <h2>Nintendo Switch</h2>
        <p>Product Code: NSW-003</p>
        <p>Price: RM1299</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="LENOVO-LEGION-GO-S.jpg" alt="Nintendo Switch">
        <h2>Legion Go S </h2>
        <p>Product Code: LGS-003</p>
        <p>Price: RM2799</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="PS5 Pro.jpg" alt="Nintendo Switch">
        <h2> PlayStation 5 Pro Console </h2>
        <p>Product Code: PS-013</p>
        <p>Price: RM3849</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="PS slim.jpg" alt="Nintendo Switch">
        <h2>PlayStation 5 Slim (Digital)</h2>
        <p>Product Code: PSS-903</p>
        <p>Price: RM2799</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="Nintendo-Switch-OLED.jpg" alt="Nintendo Switch">
        <h2>Nintendo Switch OLED</h2>
        <p>Product Code: NSWO-223</p>
        <p>Price: RM1899</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="Steam-Deck-OLED-white.jpeg" alt="Nintendo Switch">
        <h2>Steam Deck OLED</h2>
        <p>Product Code: SDO-314</p>
        <p>Price: RM2096</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="asus-rog-ally.jpg" alt="Nintendo Switch">
        <h2>Asus ROG Ally </h2>
        <p>Product Code: ROG-414</p>
        <p>Price: RM2785</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="xbox s.jpg" alt="Nintendo Switch">
        <h2>Xbox Series S</h2>
        <p>Product Code: XBS-976</p>
        <p>Price: RM1899</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="nintendo lite.jpg" alt="Nintendo Switch">
        <h2>Nintendo Switch Lite</h2>
        <p>Product Code: NSL-563</p>
        <p>Price: RM800</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="psp.jpg" alt="Nintendo Switch">
        <h2>Playstation Portable</h2>
        <p>Product Code: PSP-222</p>
        <p>Price: RM599</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Nintendo Switch', code: 'NSW-003', price: 1299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Nintendo Switch">
          <input type="hidden" name="code" value="NSW-003">
          <input type="hidden" name="price" value="1299">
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
