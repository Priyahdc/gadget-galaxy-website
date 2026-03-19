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
  <h1>Smartphones</h1>
    <div class="details-grid">
      <!-- Samsung -->
      <div class="product-card">
        <img src="images/galaxy.png" alt="Samsung Galaxy">
        <h2>Samsung Galaxy</h2>
        <p>Product Code: SGS23-002</p>
        <p>Price: RM3999</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Samsung Galaxy', code: 'SGS23-002', price: 3999 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Samsung Galaxy">
          <input type="hidden" name="code" value="SGS23-002">
          <input type="hidden" name="price" value="3999">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">Buy Now</button>
        </form>
      </div>

      <!-- iPhone -->
      <div class="product-card">
        <img src="images/iphone.png" alt="iPhone 15">
        <h2>iPhone 15</h2>
        <p>Product Code: IP15-001</p>
        <p>Price: RM4899</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'iPhone 15', code: 'IP15-001', price: 4899 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="iPhone 15">
          <input type="hidden" name="code" value="IP15-001">
          <input type="hidden" name="price" value="4899">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">Buy Now</button>
        </form>
      </div>

      <!-- Pixel -->
      <div class="product-card">
        <img src="images/pixel.png" alt="Google Pixel 8">
        <h2>Google Pixel 8</h2>
        <p>Product Code: GP8-003</p>
        <p>Price: RM3299</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Google Pixel 8', code: 'GP8-003', price: 3299 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Google Pixel 8">
          <input type="hidden" name="code" value="GP8-003">
          <input type="hidden" name="price" value="3299">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="Xiaomi-15-Ultra.jpg" alt="xiaomi 15 ultra">
        <h2>Xiaomi 15 Ultra</h2>
        <p>Product Code: XM15U-001</p>
        <p>Price: RM5199</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Xiaomi 15 Ultra', code: 'IP15-001', price: 5199 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Xiaomi 15 Ultra">
          <input type="hidden" name="code" value="XM15U-001">
          <input type="hidden" name="price" value="5199">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">Buy Now</button>
        </form>
      </div>

      <div class="product-card">
       <img src="Xiaomi-15.jpg" alt="Xiaomi 15">
       <h2>Xiaomi 15</h2>
       <p>Product Code: XM15-002</p>
       <p>Price: RM3299</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'Xiaomi 15', code: 'XM15-002', price: 3299 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="Xiaomi 15">
      <input type="hidden" name="code" value="XM15-002">
      <input type="hidden" name="price" value="3299">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

  <div class="product-card">
    <img src="xiaomi 14T pro.jpg" alt="Xiaomi 14T Pro">
    <h2>Xiaomi 14T Pro</h2>
    <p>Product Code: XM14T-003</p>
    <p>Price: RM2299</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'Xiaomi 14T Pro', code: 'XM14T-003', price: 2299 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="Xiaomi 14T Pro">
      <input type="hidden" name="code" value="XM14T-003">
      <input type="hidden" name="price" value="2299">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

  <div class="product-card">
    <img src="Xiaomi-14-Ultra.jpg" alt="Xiaomi 14 Ultra">
    <h2>Xiaomi 14 Ultra</h2>
    <p>Product Code: XM14U-004</p>
    <p>Price: RM4699</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'Xiaomi 14 Ultra', code: 'XM14U-004', price: 4699 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="Xiaomi 14 Ultra">
      <input type="hidden" name="code" value="XM14U-004">
      <input type="hidden" name="price" value="4699">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

   <div class="product-card">
    <img src="Honor-Magic-7-Pro.png" alt="HONOR Magic7 Pro">
    <h2>HONOR Magic7 Pro</h2>
    <p>Product Code: HNM7P-005</p>
    <p>Price: RM3999</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'HONOR Magic7 Pro', code: 'HNM7P-005', price: 3999 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="HONOR Magic7 Pro">
      <input type="hidden" name="code" value="HNM7P-005">
      <input type="hidden" name="price" value="3999">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

  <div class="product-card">
    <img src="Honor-400-Pro.jpg" alt="HONOR 400 Pro">
    <h2>HONOR 400 Pro</h2>
    <p>Product Code: HN400P-006</p>
    <p>Price: RM2699</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'HONOR 400 Pro', code: 'HN400P-006', price: 2699 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="HONOR 400 Pro">
      <input type="hidden" name="code" value="HN400P-006">
      <input type="hidden" name="price" value="2699">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

   <div class="product-card">
    <img src="Honor-400_specs.png" alt="HONOR 400">
    <h2>HONOR 400</h2>
    <p>Product Code: HN400-007</p>
    <p>Price: RM1899</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'HONOR 400', code: 'HN400-007', price: 1899 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="HONOR 400">
      <input type="hidden" name="code" value="HN400-007">
      <input type="hidden" name="price" value="1899">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

  <div class="product-card">
    <img src="vivo x200.jpg" alt="Vivo X200">
    <h2>Vivo X200</h2>
    <p>Product Code: VX200-008</p>
    <p>Price: RM3299</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'Vivo X200', code: 'VX200-008', price: 3299 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="Vivo X200">
      <input type="hidden" name="code" value="VX200-008">
      <input type="hidden" name="price" value="3299">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>

  <div class="product-card">
    <img src="vivo x200 ultra.png" alt="Vivo X200 Pro">
    <h2>Vivo X200 ultra</h2>
    <p>Product Code: VX200P-009</p>
    <p>Price: RM4699</p>
    <button class="add-to-cart" onclick="addToCart({ name: 'Vivo X200 Pro', code: 'VX200P-009', price: 4699 })">🛒 Add to Cart</button>
    <form method="GET" action="checkout.php">
      <input type="hidden" name="product" value="Vivo X200 Pro">
      <input type="hidden" name="code" value="VX200P-009">
      <input type="hidden" name="price" value="4699">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="buy-now">Buy Now</button>
    </form>
  </div>


    </div>
  </section>

  <div id="popup" class="popup">✅ Item added to cart!</div>

  <script src="carts.js"></script>
</body>
</html>

