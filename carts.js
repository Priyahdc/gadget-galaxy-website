function addToCart(product) {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  const existing = cart.find(item => item.code === product.code);

  if (existing) {
    if (existing.quantity >= 100) {
      alert("❌ Cannot add more than 100 items!");
      return;
    }
    existing.quantity += 1;
  } else {
    product.quantity = 1;
    cart.push(product);
  }

  localStorage.setItem('cart', JSON.stringify(cart));
  showPopup("✅ " + product.name + " added to cart!");
}

function showPopup(message) {
  const popup = document.getElementById('popup');
  if (popup) {
    popup.textContent = message;
    popup.style.display = 'block';
    setTimeout(() => popup.style.display = 'none', 2000);
  }
}

// Load Cart on cart.html
document.addEventListener("DOMContentLoaded", function () {
  const cart = JSON.parse(localStorage.getItem('cart')) || [];
  const table = document.getElementById('cartTable');
  const emptyMsg = document.getElementById('emptyMessage');
  const totalText = document.getElementById('totalPrice');
  let total = 0;

  if (!table || !totalText) return;

  if (cart.length === 0) {
    emptyMsg.textContent = "🛍️ Your cart is empty.";
    return;
  }

  cart.forEach((item, index) => {
    const row = document.createElement('tr');
    const subtotal = item.price * item.quantity;
    total += subtotal;

    row.innerHTML = `
      <td>${item.name}</td>
      <td>${item.code}</td>
      <td>RM${item.price}</td>
      <td>${item.quantity}</td>
      <td>RM${subtotal.toFixed(2)}</td>
      <td><button class="remove-btn" onclick="removeItem(${index})">Remove</button></td>
    `;
    table.appendChild(row);
  });

  totalText.textContent = "Total: RM" + total.toFixed(2);
});

function removeItem(index) {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  cart.splice(index, 1);
  localStorage.setItem('cart', JSON.stringify(cart));
  location.reload();
}
