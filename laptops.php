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
  <h1>Laptops</h1>
    <div class="details-grid">

      <div class="product-card">
        <img src="images/macbook.png" alt="MacBook Air M2">
        <h2>MacBook Air M2</h2>
        <p>Product Code: MBA-M2-101</p>
        <p>Price: RM5499</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'MacBook Air M2', code: 'MBA-M2-101', price: 5499 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="MacBook Air M2">
          <input type="hidden" name="code" value="MBA-M2-101">
          <input type="hidden" name="price" value="5499">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/zenbook.png" alt="Asus Zenbook">
        <h2>Asus Zenbook</h2>
        <p>Product Code: ASUS-ZN100</p>
        <p>Price: RM4200</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Asus Zenbook', code: 'ASUS-ZN100', price: 4200 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Asus Zenbook">
          <input type="hidden" name="code" value="ASUS-ZN100">
          <input type="hidden" name="price" value="4200">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
        <img src="images/thinkpad.png" alt="Lenovo ThinkPad X1">
        <h2>Lenovo ThinkPad X1</h2>
        <p>Product Code: LTP-X1-900</p>
        <p>Price: RM6000</p>
        <button class="add-to-cart" onclick="addToCart({ name: 'Lenovo ThinkPad X1', code: 'LTP-X1-900', price: 6000 })">🛒 Add to Cart</button>
        <form method="GET" action="checkout.php">
          <input type="hidden" name="product" value="Lenovo ThinkPad X1">
          <input type="hidden" name="code" value="LTP-X1-900">
          <input type="hidden" name="price" value="6000">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="buy-now">💳 Buy Now</button>
        </form>
      </div>

      <div class="product-card">
  <img src="asus rog strix.jpg" alt="ROG Strix SCAR 18 G835">
  <h2>ROG Strix SCAR 18 G835</h2>
  <p>Product Code: ROG18-835</p>
  <p>Price: RM16999</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'ROG Strix SCAR 18 G835', code: 'ROG18-835', price: 16999 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="ROG Strix SCAR 18 G835">
    <input type="hidden" name="code" value="ROG18-835">
    <input type="hidden" name="price" value="16999">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="asus rog strix g18.jpg" alt="ROG Strix G18 G814">
  <h2>ROG Strix G18 G814</h2>
  <p>Product Code: ROG18-814</p>
  <p>Price: RM10499</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'ROG Strix G18 G814', code: 'ROG18-814', price: 10499 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="ROG Strix G18 G814">
    <input type="hidden" name="code" value="ROG18-814">
    <input type="hidden" name="price" value="10499">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="asus vivobook s16.jpg" alt="ASUS Vivobook S16">
  <h2>ASUS Vivobook S16</h2>
  <p>Product Code: ASUS-VB16</p>
  <p>Price: RM3199</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'ASUS Vivobook S16', code: 'ASUS-VB16', price: 3199 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="ASUS Vivobook S16">
    <input type="hidden" name="code" value="ASUS-VB16">
    <input type="hidden" name="price" value="3199">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="tuf-f16.png" alt="ASUS TUF Gaming F16 (2025)">
  <h2>ASUS TUF Gaming F16 (2025)</h2>
  <p>Product Code: ASUS-TUFF16</p>
  <p>Price: RM5799</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'ASUS TUF Gaming F16 (2025)', code: 'ASUS-TUFF16', price: 5799 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="ASUS TUF Gaming F16 (2025)">
    <input type="hidden" name="code" value="ASUS-TUFF16">
    <input type="hidden" name="price" value="5799">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="hp elitebook.jpg" alt="HP Elitebook 840">
  <h2>HP Elitebook 840 14inch G11</h2>
  <p>Product Code: HP-ELITE840</p>
  <p>Price: RM5799</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HP Elitebook 840 14inch G11', code: 'HP-ELITE840', price: 5799 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HP Elitebook 840 14inch G11">
    <input type="hidden" name="code" value="HP-ELITE840">
    <input type="hidden" name="price" value="5799">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="ZBook.png" alt="HP ZBook Power 16 G11">
  <h2>HP ZBook Power 16 G11</h2>
  <p>Product Code: HP-ZBOOK16</p>
  <p>Price: RM10140</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HP ZBook Power 16 G11', code: 'HP-ZBOOK16', price: 10140 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HP ZBook Power 16 G11">
    <input type="hidden" name="code" value="HP-ZBOOK16">
    <input type="hidden" name="price" value="10140">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="hp probook.jpg" alt="HP ProBook 460 16">
  <h2>HP ProBook 460 16 G11</h2>
  <p>Product Code: HP-PRO460</p>
  <p>Price: RM5099</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HP ProBook 460 16 G11', code: 'HP-PRO460', price: 5099 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HP ProBook 460 16 G11">
    <input type="hidden" name="code" value="HP-PRO460">
    <input type="hidden" name="price" value="5099">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="hp 15.6 inch laptop.jpg" alt="HP Laptop 15.6">
  <h2>HP Laptop 15.6” 15-fd0621TU</h2>
  <p>Product Code: HP15-FD</p>
  <p>Price: RM2349</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HP Laptop 15.6” 15-fd0621TU', code: 'HP15-FD', price: 2349 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HP Laptop 15.6” 15-fd0621TU">
    <input type="hidden" name="code" value="HP15-FD">
    <input type="hidden" name="price" value="2349">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="buy-now">💳 Buy Now</button>
  </form>
</div>

<div class="product-card">
  <img src="HP-Omen-Max-16-1.png" alt="HP OMEN MAX 16">
  <h2>HP OMEN MAX 16 Gaming Laptop</h2>
  <p>Product Code: OMEN-MAX16</p>
  <p>Price: RM9899</p>
  <button class="add-to-cart" onclick="addToCart({ name: 'HP OMEN MAX 16 Gaming Laptop', code: 'OMEN-MAX16', price: 9899 })">🛒 Add to Cart</button>
  <form method="GET" action="checkout.php">
    <input type="hidden" name="product" value="HP OMEN MAX 16 Gaming Laptop">
    <input type="hidden" name="code" value="OMEN-MAX16">
    <input type="hidden" name="price" value="9899">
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
