<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fresh Vegetables & Farm Services - Fresh Farm Market</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .product-card { transition: all 0.3s ease; }
    .product-card:hover { transform: translateY(-4px); }
    .quantity-btn { transition: transform 0.2s ease; }
    .quantity-btn:hover { transform: scale(1.1); }
    .order-btn { transition: all 0.3s ease; }
    .order-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3); }
    .hero { background: url('assets/images/background-image.jpg') no-repeat center/cover; }
    .toast {
      position: fixed;
      top: 1rem; right: 1rem;
      background: #10b981; color: white;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      font-weight: bold;
      display: none;
      z-index: 9999;
    }
  </style>
</head>
<body class="bg-gray-50">

  <?php include('includes/header.php') ?>

  <main>
    <!-- Hero Section -->
    <section class="hero relative text-white py-24">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-6">Fresh Farm Vegetables</h1>
        <p class="text-xl text-green-100 max-w-3xl mx-auto">
          Order fresh, organic vegetables directly from local farmers. 
          Choose your quantity and get them delivered to your doorstep!
        </p>
      </div>
    </section>

    <!-- Featured Vegetables -->
    <section class="py-16">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold text-gray-900 mb-4">Fresh Vegetables Available</h2>
          <p class="text-xl text-gray-600">Handpicked daily from our partner farms</p>
        </div>

        <div id="product-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Products will be injected here -->
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section class="bg-white py-16">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Farm Services</h2>
          <p class="text-xl text-gray-600">Complete farm-to-table solutions for fresh produce</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <div class="text-center p-8 bg-green-50 rounded-2xl">
            <div class="text-6xl mb-4">🚚</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Same-Day Delivery</h3>
            <p class="text-gray-600 mb-6">Order before 2 PM and get your fresh vegetables delivered the same day</p>
            <div class="text-lg font-bold text-green-600">Free delivery over $50</div>
          </div>

          <div class="text-center p-8 bg-blue-50 rounded-2xl">
            <div class="text-6xl mb-4">🌱</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Farm Fresh Guarantee</h3>
            <p class="text-gray-600 mb-6">All vegetables harvested within 24 hours of delivery</p>
            <div class="text-lg font-bold text-blue-600">100% Organic Certified</div>
          </div>

          <div class="text-center p-8 bg-purple-50 rounded-2xl">
            <div class="text-6xl mb-4">📦</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Weekly Veggie Box</h3>
            <p class="text-gray-600 mb-6">Subscribe & save 15% on all orders</p>
            <div class="text-lg font-bold text-purple-600">Starting $29.99/week</div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Cart Summary -->
  <div id="cart-summary" class="fixed bottom-4 right-4 bg-white rounded-lg shadow-xl p-4 border-2 border-green-200 hidden">
    <h3 class="font-bold text-lg mb-2">Cart Summary</h3>
    <div id="cart-items" class="space-y-2 mb-4"></div>
    <div class="border-t pt-2 flex justify-between font-bold text-lg">
      <span>Total:</span>
      <span id="cart-total">$0.00</span>
    </div>
    <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-bold w-full mt-3" onclick="checkout()">
      Proceed to Checkout
    </button>
  </div>

  <!-- Toast -->
  <div id="toast" class="toast"></div>

  <?php include('includes/footer.php') ?>

  <script>
    // Products Data
    const products = [
      { key: "tomatoes", name: "Fresh Tomatoes", price: 4.99, unit: "lb", desc: "Juicy, vine-ripened organic tomatoes" },
      { key: "carrots", name: "Organic Carrots", price: 3.49, unit: "lb", desc: "Sweet, crunchy organic carrots" },
      { key: "lettuce", name: "Fresh Lettuce", price: 2.99, unit: "head", desc: "Crisp, green organic lettuce heads" },
      { key: "peppers", name: "Bell Peppers", price: 5.99, unit: "lb", desc: "Colorful, sweet bell peppers" },
      { key: "broccoli", name: "Fresh Broccoli", price: 4.49, unit: "lb", desc: "Nutritious, green broccoli crowns" },
      { key: "onions", name: "Yellow Onions", price: 2.49, unit: "lb", desc: "Fresh, flavorful yellow onions" },
    ];

    let cart = JSON.parse(localStorage.getItem("cart")) || {};
    let cartCount = 0;

    const grid = document.getElementById("product-grid");

    // Render products
    products.forEach(p => {
      grid.innerHTML += `
        <div class="product-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl">
          <h3 class="text-2xl font-bold text-gray-900 mb-2">${p.name}</h3>
          <p class="text-gray-600 mb-4">${p.desc}</p>
          <div class="text-3xl font-bold text-green-600 mb-4">$${p.price}/${p.unit}</div>
          <div class="flex items-center justify-center mb-6">
            <button onclick="changeQuantity('${p.key}', -1)" class="quantity-btn bg-gray-200 hover:bg-gray-300 w-10 h-10 rounded-full flex items-center justify-center font-bold text-xl">-</button>
            <span id="${p.key}-qty" class="mx-6 text-2xl font-bold">1</span>
            <span class="text-gray-600 mr-4">${p.unit}</span>
            <button onclick="changeQuantity('${p.key}', 1)" class="quantity-btn bg-gray-200 hover:bg-gray-300 w-10 h-10 rounded-full flex items-center justify-center font-bold text-xl">+</button>
          </div>
          <button onclick="orderItem('${p.name}', '${p.key}', ${p.price})" class="order-btn bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-bold w-full text-lg">
            🛒 Order Now - $<span id="${p.key}-total">${p.price.toFixed(2)}</span>
          </button>
        </div>
      `;
    });

    // Quantity Change
    function changeQuantity(product, change) {
      const qtyElement = document.getElementById(product + "-qty");
      const totalElement = document.getElementById(product + "-total");
      let price = products.find(p => p.key === product).price;

      let currentQty = parseInt(qtyElement.textContent);
      let newQty = Math.max(1, currentQty + change);

      qtyElement.textContent = newQty;
      totalElement.textContent = (price * newQty).toFixed(2);
    }

    // Add to cart
    function orderItem(name, key, price) {
      const qty = parseInt(document.getElementById(key + "-qty").textContent);
      const total = (price * qty).toFixed(2);

      if (cart[key]) {
        cart[key].quantity += qty;
        cart[key].total = (cart[key].quantity * price).toFixed(2);
      } else {
        cart[key] = { name, quantity: qty, price, total };
      }

      saveCart();
      updateCartDisplay();
      showToast(`✅ Added ${qty} ${name} to cart!`);
    }

    // Update cart display
    function updateCartDisplay() {
      const cartItems = document.getElementById("cart-items");
      const cartTotal = document.getElementById("cart-total");
      const cartSummary = document.getElementById("cart-summary");

      cartItems.innerHTML = "";
      let total = 0;
      cartCount = 0;

      for (const [key, item] of Object.entries(cart)) {
        cartCount += item.quantity;
        total += parseFloat(item.total);

        cartItems.innerHTML += `
          <div class="flex justify-between text-sm">
            <span>${item.name} x${item.quantity}</span>
            <span>$${item.total}</span>
          </div>
        `;
      }

      cartTotal.textContent = `$${total.toFixed(2)}`;
      cartSummary.classList.toggle("hidden", cartCount === 0);
    }

    // Checkout
    function checkout() {
      if (cartCount === 0) {
        showToast("🛒 Your cart is empty!");
        return;
      }

      let orderSummary = "Order Summary:\n\n";
      let total = 0;
      for (const item of Object.values(cart)) {
        orderSummary += `${item.name} x${item.quantity} = $${item.total}\n`;
        total += parseFloat(item.total);
      }
      orderSummary += `\nTotal: $${total.toFixed(2)}\n\nConfirm your order?`;

      if (confirm(orderSummary)) {
        showToast("🎉 Order placed successfully!");
        cart = {};
        saveCart();
        updateCartDisplay();
      }
    }

    // Save cart to localStorage
    function saveCart() {
      localStorage.setItem("cart", JSON.stringify(cart));
    }

    // Toast Notification
    function showToast(message) {
      const toast = document.getElementById("toast");
      toast.textContent = message;
      toast.style.display = "block";
      setTimeout(() => toast.style.display = "none", 3000);
    }

    // Init
    updateCartDisplay();
  </script>
</body>
</html>
