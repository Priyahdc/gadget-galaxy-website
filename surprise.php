<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Gadget Galaxy</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body {
      text-align: center;
      padding: 50px;
      color: white;
    }
    
  .spotlight {
  width: 400px;
  height: 400px;
  margin: 0 auto;
  border-radius: 12px;
  padding: 15px;
  box-shadow: 0 0 30px rgba(0, 255, 255, 0.5);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  align-items: center;
  overflow: hidden;
  text-align: center;
  box-sizing: border-box;
  color: black;
  
  /* 🔥 Glowing Animated Gradient */
  background: linear-gradient(45deg, #ff00cc,rgb(138, 138, 14), #00ffff, #ff9900);
  background-size: 400% 400%;
  animation: glowingBackground 8s ease infinite;
}
@keyframes glowingBackground {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}



.spotlight img {
  width: 100%;
  max-height: 180px;
  object-fit: contain;
  border-radius: 8px;
  margin-top: 5px;
}


.spotlight h2 {
  margin: 8px 0 2px;
  font-size: 16px;
}

.spotlight p {
  margin: 2px 0;
  font-size: 12px;
}

.spotlight .buttons {
  margin-top: 6px;
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  justify-content: center;
}

.spotlight button, .spotlight a {
  padding: 6px 10px;
  font-size: 12px;
  border: none;
  border-radius: 20px;
  background-color:rgb(4, 52, 65);
  color: white;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
}

.spotlight button:hover, .spotlight a:hover {
  background-color: #0072ff;
  transform: scale(1.05);
}

.toast {
  visibility: hidden;
  min-width: 200px;
  background-color:rgb(52, 5, 50);
  color: white;
  text-align: center;
  border-radius: 20px;
  padding: 12px 20px;
  position: fixed;
  z-index: 999;
  left: 50%;
  bottom: 30px;
  font-size: 14px;
  transform: translateX(-50%);
  transition: visibility 0s, opacity 0.5s ease-in-out;
  opacity: 0;
}

.toast.show {
  visibility: visible;
  opacity: 1;
}
a {
    text-decoration: none;
    color: white; /* or your desired color */
  }

  a:hover {
    text-decoration: none;
    color: #ccc; /* optional: change color on hover */
  }

  .nav-right a {
    margin-left: 20px;
    font-weight: bold;
  }


  </style>
</head>
<body>
  <div id="toast" class="toast"></div>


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
</header>

  <h1>🎁 Your Surprise Gadget</h1>
  <div class="spotlight" id="spotlightBox">
    <!-- Gadget content will load here -->
  </div>

  <script>
    const gadgets = [
      {
        name: "Samsung Galaxy",
        code: "SGS23-002",
        price: 3999,
        image: "images/galaxy.png"
      },
      {
        name: "Apple Watch SE",
        code: "APLSE",
        price: 999,
        image: "Apple-watch-SE-2nd-Gen.jpg"
      },
      {
        name: "iPhone 15",
        code: "IP15-001",
        price: 4899,
        image: "images/iphone.png"
      },
      {
        name: "Asus Zenbook",
        code: "ASUS-ZN100",
        price: 4200,
        image: "ZBook.png"
      },
      
      {
        name: "Vivo X200",
        code: "VX200-008",
        price: 3299,
        image: "vivo x200.jpg"
      }
      // Add more products as needed
    ];

    const random = Math.floor(Math.random() * gadgets.length);
    const g = gadgets[random];

    document.getElementById('spotlightBox').innerHTML = `
      <img src="${g.image}" alt="${g.name}">
      <h2>${g.name}</h2>
      <p>Product Code: ${g.code}</p>
      <p>Price: RM${g.price}</p>
      <div class="buttons">
        <button onclick="addToCart()">🛒 Add to Cart</button>
        <form action="checkout.php" method="GET" style="display:inline;">
          <input type="hidden" name="product" value="${g.name}">
          <input type="hidden" name="code" value="${g.code}">
          <input type="hidden" name="price" value="${g.price}">
          <input type="hidden" name="quantity" value="1">
          <button type="submit">Buy Now</button>
        </form>
      </div>
    `;

    function addToCart() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.push({ name: g.name, code: g.code, price: g.price, quantity: 1 });
      localStorage.setItem("cart", JSON.stringify(cart));
      alert("✅ " + g.name + " added to cart!");
    }
  </script>

  
<!-- 🌟 Sparkling Stars for Galaxy Theme -->
<!-- 🌈 Colorful Sparkling Stars for Galaxy Effect -->
<style>
  .star {
  position: fixed;
  top: 100%;
  border-radius: 50%;
  animation: twinkle linear infinite;
  z-index: 1;
}

@keyframes twinkle {
  0% {
    transform: translateY(0) scale(1);
    opacity: 1;
  }
  50% {
    opacity: 0.5;
    transform: scale(1.5);
  }
  100% {
    transform: translateY(-120vh) scale(1);
    opacity: 1;
  }
}

</style>

<script>
  function addToCart() {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart.push({ name: g.name, code: g.code, price: g.price, quantity: 1 });
  localStorage.setItem("cart", JSON.stringify(cart));

  // Show toast instead of alert
  const toast = document.getElementById("toast");
  toast.innerText = `✅ ${g.name} added to cart successfully!`;
  toast.classList.add("show");
  setTimeout(() => {
    toast.classList.remove("show");
  }, 3000);
}
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const colors = ['#ffcc00', '#ff66cc', '#66ffcc', '#cc99ff', '#00ccff', '#ff6666'];

    for (let i = 0; i < 60; i++) {
      const star = document.createElement('div');
      star.className = 'star';
      star.style.left = Math.random() * 100 + 'vw';
      star.style.animationDuration = (4 + Math.random() * 5) + 's';
      star.style.opacity = 0.5 + Math.random() * 0.5;
      const size = 2 + Math.random() * 4;
      star.style.width = star.style.height = size + 'px';
      star.style.background = colors[Math.floor(Math.random() * colors.length)];
      document.body.appendChild(star);
    }
  });
</script>




</body>
</html>
