<?php
session_start();

// Only allow admins
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$name = $_SESSION['name'] ?? 'Admin';
$email = $_SESSION['email'];

// Connect to database
$conn = new mysqli("localhost", "root", "", "users_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$orders = [];
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Gadget Galaxy</title>
  <link rel="stylesheet" href="admin.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>

<header>
  <div class="nav-container">
    <h1 class="site-title">🚀 Gadget Galaxy Admin</h1>
    <nav class="nav-right">
      <a href="homepage.php">Home</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </div>
</header>

<main class="admin-wrapper">
  <section class="admin-info">
    <h2>Welcome, <?= htmlspecialchars($name) ?> 👑</h2>
    <p>Email: <?= htmlspecialchars($email) ?></p>
  </section>

  <section class="orders-section">
    <h3>📦 Recent Orders</h3>
    <table>
      <thead>
        <tr>
          <th>Order ID</th>
          <th>User</th>
          <th>Product</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="6">No orders found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td><?= $order['id'] ?></td>
              <td><?= htmlspecialchars($order['email']) ?></td>
              <td><?= htmlspecialchars($order['product_name']) ?></td>
              <td><?= $order['quantity'] ?></td>
              <td>RM<?= number_format($order['total'], 2) ?></td>
              <td><?= $order['created_at'] ?></td>

            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
</main>

</body>
</html>
