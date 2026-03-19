<?php
session_start(); 
if (!isset($_SESSION['email'])) {
  header("Location: index.php");
  exit();
}

$name = $_SESSION['name'] ?? '';
$gender = $_SESSION['gender'] ?? '';
$birthday = $_SESSION['birthday'] ?? '';
$phone = $_SESSION['phone'] ?? '';
$email = $_SESSION['email'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>My Account</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
 
</head>
<body>
  <style>
    body {
      background: url('pur.jpg') no-repeat center center fixed;
       background-size: cover;
    }

    header {
  background: rgba(0, 0, 0, 0.6);
  padding: 5px 5px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: fixed; /* Also fix header to top */
  top: 0;
  left: 0;
  width: 100%;
  z-index: 999;
}

    .nav-left {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .nav-left a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .nav-left a:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .site-title {
      font-size: 1.8rem;
      font-weight: bold;
      color: #00ffff;
      text-shadow: 0 0 10px #00ffff;
    }

    .account-container {
      background-color: rgba(185, 167, 186, 0.95);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      width: 90%;
      max-width: 500px;
      margin: 50px auto;
    }

    h2 {
      text-align: center;
      color: rgb(0, 0, 0);
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-top: 20px;
      font-weight: 600;
      text-align: center;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      border-radius: 8px;
      border: 1px solid #ccc;
      text-align: center;
      font-size: 16px;
    }

    button {
      margin-top: 30px;
      background: #28a745;
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      width: 100%;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #218838;
    }

    /* Responsive */
    @media (max-width: 600px) {
      .account-container {
        margin: 30px 15px;
        padding: 20px;
      }

      header {
        flex-direction: column;
        align-items: flex-start;
      }

      .site-title {
        align-self: flex-end;
        margin-top: 10px;
      }
    }
    </style>


<!-- ✅ HEADER -->
<header>
  <div class="site-title">🚀 Gadget Galaxy</div>
  <nav class="nav-left">
    <a href="homepage.php">Home</a>
    <a href="cart.php">Cart</a>
    <?php if (isset($_SESSION['name'])): ?>
      <a href="account.php">👤 <?= htmlspecialchars($_SESSION['name']) ?></a>
      <a href="logout.php" class="logout-btn">Logout</a>
    <?php else: ?>
      <a href="index.php" class="login-btn">👤 Login</a>
    <?php endif; ?>
  </nav>
</header>


<!-- ✅ ACCOUNT FORM -->
<div class="account-container">
  <h2>👤 My Account</h2>
  <form method="post" action="update_account.php">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">

    <label>Gender</label>
    <select name="gender">
      <option value="">Select</option>
      <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
      <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
    </select>

    <label>Birthday</label>
    <input type="date" name="birthday" value="<?= htmlspecialchars($birthday) ?>">

    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" readonly>

    <button type="submit">💾 Save Changes</button>
  </form>
</div>

</body>
</html>
