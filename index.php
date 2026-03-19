<?php
session_start();
$activeForm = $_SESSION['active_form'] ?? 'login';
$error = $_SESSION['error'] ?? '';
session_unset();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login/Register</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

   <header>
  <div class="nav-container">
    <h1 class="site-title">🚀 Gadget Galaxy</h1>
    <nav class="nav-right">
      <a href="homepage.php">Home</a>
    </nav>
  </div>
</header>

<main class="form-wrapper">
  <div class="container">
    <?= $error ? "<p class='error'>$error</p>" : "" ?>

    <div class="form-box <?= $activeForm === 'login' ? 'active' : '' ?>" id="login-form">
      <form method="post" action="login_register.php">
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
        <p><a href="#" onclick="showForm('register-form')">Don't have an account?Register</a></p>
      </form>
    </div>

    <div class="form-box <?= $activeForm === 'register' ? 'active' : '' ?>" id="register-form">
      <form method="post" action="login_register.php">
        <h2>Register</h2>
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
          <option value="">Select Role</option>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
        <button type="submit" name="register">Register</button>
        <p><a href="#" onclick="showForm('login-form')">Already have an account?Login</a></p>
      </form>
    </div>
  </div>
  </main>
  <script src="script.js"></script>
  <!-- 🌟 Sparkling Stars for Galaxy Theme -->
<style>
  .star {
    position: fixed;
    top: 100%;
    width: 4px;
    height: 4px;
    background: white;
    border-radius: 50%;
    opacity: 0.8;
    animation: twinkle linear infinite;
    z-index: 1;
  }

  @keyframes twinkle {
    0% {
      transform: translateY(0) scale(1);
      opacity: 0.9;
    }
    50% {
      opacity: 0.3;
      transform: scale(1.5);
    }
    100% {
      transform: translateY(-120vh) scale(1);
      opacity: 0.8;
    }
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    for (let i = 0; i < 50; i++) {
      const star = document.createElement('div');
      star.className = 'star';
      star.style.left = Math.random() * 100 + 'vw';
      star.style.animationDuration = (4 + Math.random() * 5) + 's';
      star.style.opacity = 0.3 + Math.random() * 0.7;
      star.style.width = star.style.height = (2 + Math.random() * 3) + 'px';
      document.body.appendChild(star);
    }
  });
</script>


  

</body>
</html>
