<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Farmers Market</title>
  <script src="https://https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">


<!-- Navbar -->
   <?php include('../includes/user_header.php') ?>


<!-- Hero Section -->
<section class="bg-green-100 py-16 text-center">
  <h2 class="text-4xl font-bold text-green-700 mb-4">Get in Touch With Us</h2>
  <p class="text-gray-700 max-w-2xl mx-auto">
    Have questions about our services, products, or orders? We’d love to hear from you. 
    Our team is here to provide the information and support you need.
  </p>
</section>

<!-- Contact Section -->
<div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-2 gap-8">

  <!-- Contact Info -->
  <div class="space-y-6">
    <h3 class="text-2xl font-bold text-gray-800 mb-4">Contact Information</h3>
    <p class="text-gray-600">
      You can reach us anytime via email, phone, or by visiting our office. We also welcome farmer partnerships!
    </p>

    <div class="flex items-start gap-4">
      <i class="fas fa-map-marker-alt text-green-600 text-2xl"></i>
      <div>
        <h4 class="font-semibold text-gray-800">Address</h4>
        <p class="text-gray-600">123 Farmers Lane, Kolkata, West Bengal, India</p>
      </div>
    </div>

    <div class="flex items-start gap-4">
      <i class="fas fa-phone text-green-600 text-2xl"></i>
      <div>
        <h4 class="font-semibold text-gray-800">Phone</h4>
        <p class="text-gray-600">+91 98765 43210</p>
      </div>
    </div>

    <div class="flex items-start gap-4">
      <i class="fas fa-envelope text-green-600 text-2xl"></i>
      <div>
        <h4 class="font-semibold text-gray-800">Email</h4>
        <p class="text-gray-600">support@farmersmarket.com</p>
      </div>
    </div>

    <div class="flex items-start gap-4">
      <i class="fas fa-clock text-green-600 text-2xl"></i>
      <div>
        <h4 class="font-semibold text-gray-800">Working Hours</h4>
        <p class="text-gray-600">Mon - Sat: 9 AM - 7 PM</p>
      </div>
    </div>
  </div>

  <!-- Contact Form -->
  <div class="bg-white shadow-md rounded-xl p-6">
    <h3 class="text-2xl font-bold text-gray-800 mb-6">Send Us a Message</h3>
    <form method="POST" action="send_message.php" class="space-y-4">
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Your Name</label>
        <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Your Email</label>
        <input type="email" name="email" required class="w-full border rounded-lg px-3 py-2">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Subject</label>
        <input type="text" name="subject" required class="w-full border rounded-lg px-3 py-2">
      </div>
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Message</label>
        <textarea name="message" rows="5" required class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>
      <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
        <i class="fas fa-paper-plane mr-1"></i> Send Message
      </button>
    </form>
  </div>
</div>

<!-- Map -->
<div class="max-w-7xl mx-auto px-4 py-12">
  <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Find Us On Map</h3>
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3689.4330285725793!2d88.36389591427685!3d22.572646885177904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a0277a2d3b61c3f%3A0x6fdfc3f7c4f4d29f!2sKolkata%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1614066809820!5m2!1sen!2sin" 
    width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<!-- FAQ Section -->
<section class="bg-gray-100 py-12">
  <div class="max-w-7xl mx-auto px-4">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Frequently Asked Questions</h3>
    <div class="space-y-4">
      <details class="bg-white p-4 rounded-lg shadow">
        <summary class="font-semibold cursor-pointer">How do I place an order?</summary>
        <p class="text-gray-600 mt-2">Simply visit our Shop page, select the products you like, add them to your cart, and proceed to checkout.</p>
      </details>
      <details class="bg-white p-4 rounded-lg shadow">
        <summary class="font-semibold cursor-pointer">Do you deliver to all areas?</summary>
        <p class="text-gray-600 mt-2">We deliver across most major cities. You can check delivery availability during checkout.</p>
      </details>
      <details class="bg-white p-4 rounded-lg shadow">
        <summary class="font-semibold cursor-pointer">Can farmers join your platform?</summary>
        <p class="text-gray-600 mt-2">Yes! Farmers can partner with us by contacting our support team to register as vendors.</p>
      </details>
      <details class="bg-white p-4 rounded-lg shadow">
        <summary class="font-semibold cursor-pointer">What payment methods are supported?</summary>
        <p class="text-gray-600 mt-2">We support UPI, debit/credit cards, net banking, and cash on delivery.</p>
      </details>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include('../includes/footer.php') ?>


</body>
</html>
