<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Navbar - Agrina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'farm-green': {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-down': 'slideDown 0.4s ease-out',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(34, 197, 94, 0.3); }
            to { box-shadow: 0 0 30px rgba(34, 197, 94, 0.6); }
        }
        
        .navbar-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .logo-hover:hover {
            transform: scale(1.05) rotate(5deg);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link {
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #22c55e, #16a34a);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::before {
            width: 100%;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3);
        }
        
        .mobile-menu-item {
            transform: translateX(-100%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-item.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .hamburger {
            width: 24px;
            height: 18px;
            position: relative;
            cursor: pointer;
        }
        
        .hamburger span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: #374151;
            border-radius: 2px;
            opacity: 1;
            left: 0;
            transform: rotate(0deg);
            transition: .25s ease-in-out;
        }
        
        .hamburger span:nth-child(1) { top: 0px; }
        .hamburger span:nth-child(2) { top: 7px; }
        .hamburger span:nth-child(3) { top: 14px; }
        
        .hamburger.open span:nth-child(1) {
            top: 7px;
            transform: rotate(135deg);
        }
        
        .hamburger.open span:nth-child(2) {
            opacity: 0;
            left: -60px;
        }
        
        .hamburger.open span:nth-child(3) {
            top: 7px;
            transform: rotate(-135deg);
        }
        
        .cart-badge {
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Enhanced Navigation -->
<nav class="navbar-glass fixed w-full top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Enhanced Logo -->
            <div class="flex items-center space-x-3">
                <div class="logo-hover flex items-center space-x-2 cursor-pointer">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 p-2 rounded-full shadow-lg animate-glow">
                        <i class="fas fa-seedling text-white text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                            Agrina
                        </div>
                        <div class="text-xs text-gray-500 -mt-1">Farm Fresh</div>
                    </div>
                </div>
            </div>
            
            <!-- Desktop Menu with Enhanced Styling -->
            <div class="hidden lg:flex items-center space-x-2">
                <a href="index.php" class="nav-link text-gray-700 hover:text-green-600 px-4 py-2 text-sm font-semibold transition-all duration-300 rounded-lg hover:bg-green-50">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="about.php" class="nav-link text-gray-700 hover:text-green-600 px-4 py-2 text-sm font-semibold transition-all duration-300 rounded-lg hover:bg-green-50">
                    <i class="fas fa-info-circle mr-2"></i>About
                </a>
                <a href="services.php" class="nav-link text-gray-700 hover:text-green-600 px-4 py-2 text-sm font-semibold transition-all duration-300 rounded-lg hover:bg-green-50">
                    <i class="fas fa-concierge-bell mr-2"></i>Services
                </a>
                <a href="shop.php" class="nav-link text-gray-700 hover:text-green-600 px-4 py-2 text-sm font-semibold transition-all duration-300 rounded-lg hover:bg-green-50">
                    <i class="fas fa-store mr-2"></i>Shop
                </a>
                
                <!-- Dropdown Menu Example -->
                <div class="relative group">
                    <button class="nav-link text-gray-700 hover:text-green-600 px-4 py-2 text-sm font-semibold transition-all duration-300 rounded-lg hover:bg-green-50 flex items-center">
                        <i class="fas fa-th-large mr-2"></i>Pages
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                    </button>
                    <!-- Dropdown Content -->
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                        <div class="py-2">
                            <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors">
                                <i class="fas fa-blog mr-2 text-green-500"></i>Blog
                            </a>
                            <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors">
                                <i class="fas fa-images mr-2 text-green-500"></i>Gallery
                            </a>
                            <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors">
                                <i class="fas fa-star mr-2 text-green-500"></i>Reviews
                            </a>
                            <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors">
                                <i class="fas fa-question-circle mr-2 text-green-500"></i>FAQ
                            </a>
                        </div>
                    </div>
                </div>
                
                <a href="contact.php" class="nav-link text-gray-700 hover:text-green-600 px-4 py-2 text-sm font-semibold transition-all duration-300 rounded-lg hover:bg-green-50">
                    <i class="fas fa-envelope mr-2"></i>Contact
                </a>
            </div>
            
            <!-- Desktop Action Buttons with Cart -->
            <div class="hidden lg:flex items-center space-x-3">
                <!-- Shopping Cart
                <a href="cart.php" class="relative p-3 text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all duration-300">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span class="cart-badge absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                </a> -->
                
                <!-- Login Button -->
                <a href="user/login.php" class="px-6 py-3 text-gray-700 border-2 border-gray-300 hover:border-green-500 hover:text-green-600 rounded-lg font-semibold transition-all duration-300 hover:bg-green-50">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                
                <!-- Register Button -->
                <a href="user/login.php" class="btn-gradient text-gray-800 px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl flex items-center">
                    <i class="fas fa-user-plus mr-2"></i>Register
                </a>
            </div>
            
            <!-- Mobile Menu Button with Custom Hamburger -->
            <div class="lg:hidden">
                <button onclick="toggleMobileMenu()" class="hamburger p-2 hover:bg-green-50 rounded-lg transition-colors" id="hamburger-btn">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Enhanced Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden overflow-hidden transition-all duration-500 ease-in-out bg-white/95 backdrop-blur-md border-t border-gray-100 max-h-0">
        <div class="px-4 pt-4 pb-6 space-y-2">
            <!-- Mobile Menu Items -->
            <a href="index.php" class="mobile-menu-item flex items-center text-gray-700 hover:text-green-600 hover:bg-green-50 px-4 py-3 text-base font-medium rounded-lg transition-all duration-300">
                <i class="fas fa-home mr-3 text-green-500"></i>Home
            </a>
            <a href="about.php" class="mobile-menu-item flex items-center text-gray-700 hover:text-green-600 hover:bg-green-50 px-4 py-3 text-base font-medium rounded-lg transition-all duration-300">
                <i class="fas fa-info-circle mr-3 text-green-500"></i>About
            </a>
            <a href="services.php" class="mobile-menu-item flex items-center text-gray-700 hover:text-green-600 hover:bg-green-50 px-4 py-3 text-base font-medium rounded-lg transition-all duration-300">
                <i class="fas fa-concierge-bell mr-3 text-green-500"></i>Services
            </a>
            <a href="shop.php" class="mobile-menu-item flex items-center text-gray-700 hover:text-green-600 hover:bg-green-50 px-4 py-3 text-base font-medium rounded-lg transition-all duration-300">
                <i class="fas fa-store mr-3 text-green-500"></i>Shop
            </a>
            <a href="cart.php" class="mobile-menu-item flex items-center text-gray-700 hover:text-green-600 hover:bg-green-50 px-4 py-3 text-base font-medium rounded-lg transition-all duration-300">
                <i class="fas fa-shopping-cart mr-3 text-green-500"></i>Cart
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">3</span>
            </a>
            <a href="contact.php" class="mobile-menu-item flex items-center text-gray-700 hover:text-green-600 hover:bg-green-50 px-4 py-3 text-base font-medium rounded-lg transition-all duration-300">
                <i class="fas fa-envelope mr-3 text-green-500"></i>Contact
            </a>
            
            <!-- Mobile Action Buttons -->
            <div class="pt-4 space-y-3 border-t border-gray-200">
                <a href="user/login.php" class="mobile-menu-item block w-full text-center border-2 border-green-500 text-green-600 hover:bg-green-50 px-6 py-3 rounded-lg font-semibold transition-all duration-300">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                <a href="user/login.php" class="mobile-menu-item block w-full text-center btn-gradient text-gray-800 px-6 py-3 rounded-lg font-semibold shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>Register
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer for fixed navbar -->
<div class="h-20"></div>


<script>
function toggleMobileMenu() {
    const menu = document.getElementById("mobile-menu");
    const hamburger = document.getElementById("hamburger-btn");
    const menuItems = menu.querySelectorAll('.mobile-menu-item');
    
    // Toggle menu
    if (menu.classList.contains("max-h-0")) {
        menu.classList.remove("max-h-0");
        menu.classList.add("max-h-[600px]");
        hamburger.classList.add("open");
        
        // Animate menu items with stagger effect
        menuItems.forEach((item, index) => {
            setTimeout(() => {
                item.classList.add('show');
            }, index * 50);
        });
    } else {
        menu.classList.add("max-h-0");
        menu.classList.remove("max-h-[600px]");
        hamburger.classList.remove("open");
        
        // Hide menu items
        menuItems.forEach(item => {
            item.classList.remove('show');
        });
    }
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const menu = document.getElementById("mobile-menu");
    const hamburger = document.getElementById("hamburger-btn");
    const nav = event.target.closest('nav');
    
    if (!nav && !menu.classList.contains("max-h-0")) {
        menu.classList.add("max-h-0");
        menu.classList.remove("max-h-[600px]");
        hamburger.classList.remove("open");
        
        const menuItems = menu.querySelectorAll('.mobile-menu-item');
        menuItems.forEach(item => {
            item.classList.remove('show');
        });
    }
});

// Add scroll effect to navbar
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('nav');
    if (window.scrollY > 50) {
        navbar.classList.add('shadow-xl');
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
    } else {
        navbar.classList.remove('shadow-xl');
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
    }
});

// Add active link highlighting
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('text-green-600', 'bg-green-50');
        }
    });
});
</script>

</body>
</html>