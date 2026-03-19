<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gadget Galaxy</title>
  <link rel="stylesheet" href="style.css" />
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

       <form action="search.php" method="GET" class="search-bar">
    <input type="text" name="query" placeholder="Search products..." required>
    <button type="submit">🔍</button>
  </form>
  
</nav>
  </div>
  <?php
if (isset($_SESSION['search_error'])) {
  echo "<p style='color: white; font-weight: bold; margin-top: 5px;'>" . $_SESSION['search_error'] . "</p>";
  unset($_SESSION['search_error']);
}
?>

</header>

<section class="hero">
  <h2 class="welcome-text">Explore the Future of Technology</h2>
  <a href="surprise.php" class="shop-now">🎁 Discover Gadget</a>
</section>

<section class="features">
  <h3>Why Choose Us?</h3>
  <div class="feature-boxes">
    <div class="feature">⚡ Latest Gadgets</div>
    <div class="feature">🚚 Fast Delivery</div>
    <div class="feature">💬 24/7 Support</div>
  </div>
</section>

</body>
</html>
