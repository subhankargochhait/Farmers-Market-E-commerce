<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Services - Farmers Market</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">

<!-- Navbar -->
    <?php include '../includes/user_header.php'; ?>>


<!-- Services Section -->
<section class="max-w-7xl mx-auto px-4 py-12">
  <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Our Services</h2>
  
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    
    <!-- Service Card -->
    <div class="bg-white shadow-md rounded-xl p-6 text-center hover:shadow-lg transition">
      <i class="fas fa-leaf text-green-600 text-4xl mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">Fresh Farm Produce</h3>
      <p class="text-gray-600 text-sm">
        We deliver fresh vegetables, fruits, and herbs directly from trusted farmers to your table.
      </p>
    </div>
    
    <!-- Service Card -->
    <div class="bg-white shadow-md rounded-xl p-6 text-center hover:shadow-lg transition">
      <i class="fas fa-truck text-blue-600 text-4xl mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">Fast Delivery</h3>
      <p class="text-gray-600 text-sm">
        Get your orders delivered quickly and safely with our reliable logistics network.
      </p>
    </div>
    
    <!-- Service Card -->
    <div class="bg-white shadow-md rounded-xl p-6 text-center hover:shadow-lg transition">
      <i class="fas fa-handshake text-yellow-600 text-4xl mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">Farmer Partnerships</h3>
      <p class="text-gray-600 text-sm">
        We support local farmers by offering them a platform to sell their fresh produce fairly.
      </p>
    </div>
    
    <!-- Service Card -->
    <div class="bg-white shadow-md rounded-xl p-6 text-center hover:shadow-lg transition">
      <i class="fas fa-seedling text-purple-600 text-4xl mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">Organic Products</h3>
      <p class="text-gray-600 text-sm">
        Enjoy 100% organic products grown with care and without harmful chemicals.
      </p>
    </div>
    
    <!-- Service Card -->
    <div class="bg-white shadow-md rounded-xl p-6 text-center hover:shadow-lg transition">
      <i class="fas fa-credit-card text-pink-600 text-4xl mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">Secure Payments</h3>
      <p class="text-gray-600 text-sm">
        Multiple secure payment options available for a hassle-free shopping experience.
      </p>
    </div>
    
    <!-- Service Card -->
    <div class="bg-white shadow-md rounded-xl p-6 text-center hover:shadow-lg transition">
      <i class="fas fa-headset text-indigo-600 text-4xl mb-4"></i>
      <h3 class="text-xl font-semibold text-gray-800 mb-2">Customer Support</h3>
      <p class="text-gray-600 text-sm">
        Our friendly support team is here to help you with any queries 24/7.
      </p>
    </div>
    
  </div>
</section>

<!-- Footer -->
<?php include('../includes/footer.php') ?>


</body>
</html>
