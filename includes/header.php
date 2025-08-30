<!-- Navigation -->
<nav class="bg-white shadow-sm fixed w-full top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      
      <!-- Logo -->
      <div class="flex items-center">
        <div class="text-2xl font-bold text-green-600">🌾 Agrina</div>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden md:flex items-center space-x-8">
        <a href="index.php" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Home</a>
        <a href="about.php" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">About</a>
        <a href="services.php" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Services</a>
        <a href="#" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Shop</a>
        <a href="#" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Pages</a>
        <a href="#" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Contact</a>
      </div>

      <!-- Desktop Buttons -->
      <div class="hidden md:flex space-x-4">
        <a href="login.php" class="bg-yellow-400 hover:bg-yellow-500 text-black px-5 py-2 rounded-lg font-medium transition">
          Login
        </a>
        <a href="login.php" class="bg-yellow-400 hover:bg-yellow-500 text-black px-5 py-2 rounded-lg font-medium transition">
          Register
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-green-600 focus:outline-none">
          <!-- Hamburger icon -->
          <i id="menu-icon" data-lucide="menu" class="w-6 h-6"></i>
          <!-- Close icon (hidden initially) -->
          <i id="close-icon" data-lucide="x" class="w-6 h-6 hidden"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile menu -->
  <div id="mobile-menu" 
       class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-white border-t md:hidden">
    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
      <a href="index.php" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-base font-medium">Home</a>
      <a href="about.php" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-base font-medium">About</a>
      <a href="services.php" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-base font-medium">Services</a>
      <a href="#" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-base font-medium">Shop</a>
      <a href="#" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-base font-medium">Pages</a>
      <a href="#" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-base font-medium">Contact</a>

      <a href="login.php" class="block w-full text-center bg-yellow-400 hover:bg-yellow-500 text-black px-6 py-2 rounded-lg font-medium mt-4">
        Login
      </a>
      <a href="login.php" class="block w-full text-center bg-yellow-400 hover:bg-yellow-500 text-black px-6 py-2 rounded-lg font-medium mt-2">
        Register
      </a>
    </div>
  </div>
</nav>

<script>
  function toggleMobileMenu() {
    const menu = document.getElementById("mobile-menu");
    const menuIcon = document.getElementById("menu-icon");
    const closeIcon = document.getElementById("close-icon");

    // Slide toggle
    if (menu.classList.contains("max-h-0")) {
      menu.classList.remove("max-h-0");
      menu.classList.add("max-h-[500px]"); // enough height to show content
    } else {
      menu.classList.add("max-h-0");
      menu.classList.remove("max-h-[500px]");
    }

    // Icon toggle
    menuIcon.classList.toggle("hidden");
    closeIcon.classList.toggle("hidden");
  }

  // load lucide icons
  lucide.createIcons();
</script>
