<?php
session_start();
require 'config.php';

// ===== REGISTER LOGIC =====
if (isset($_POST['register'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $raw_password = $_POST['password']; // Store the plain password (not recommended for real systems)
  $role = $_POST['role'];

  $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows > 0) {
    $_SESSION['error'] = "Email already registered";
    $_SESSION['active_form'] = "register";
  } else {
    // ✅ Add raw_password column into insert
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, raw_password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $password, $role, $raw_password);
    $stmt->execute();

    $_SESSION['error'] = "✅ Registered successfully. Please log in.";
    $_SESSION['active_form'] = "login";
  }

  header("Location: index.php");
  exit();
}

// ===== LOGIN LOGIC =====
if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
      // Store user info in session
      $_SESSION['name'] = $user['name'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['email'] = $user['email'];
      $_SESSION['gender'] = $user['gender'] ?? '';
      $_SESSION['birthday'] = $user['birthday'] ?? '';
      $_SESSION['phone'] = $user['phone'] ?? '';

      // Redirect admin
      if ($user['role'] === 'admin') {
        header("Location: admin_page.php");
        exit();
      }

      // If user came from Buy Now
      if (isset($_SESSION['checkout_product'])) {
        $query = http_build_query($_SESSION['checkout_product']);
        unset($_SESSION['checkout_product']);
        header("Location: checkout.php?$query");
        exit();
      }

      // Normal login
      header("Location: homepage.php");
      exit();
    }
  }

  // If login failed
  $_SESSION['error'] = "Incorrect email or password";
  $_SESSION['active_form'] = "login";
  header("Location: index.php");
  exit();
}
?>
