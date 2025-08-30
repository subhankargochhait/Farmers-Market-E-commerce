<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Farmers - FreshHarvest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        secondary: {
                            50: '#fef7ff',
                            100: '#feeeff',
                            200: '#fce7ff',
                            300: '#f8c8ff',
                            400: '#f199ff',
                            500: '#e879f9',
                            600: '#d946ef',
                            700: '#c026d3',
                            800: '#a21caf',
                            900: '#86198f',
                        }
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.8s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                        'slide-in': 'slideIn 0.5s ease-out',
                        'bounce-slow': 'bounce 3s infinite',
                        'pulse-slow': 'pulse 3s infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'scale-in': 'scaleIn 0.5s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'wiggle': 'wiggle 1s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideIn: {
                            '0%': { transform: 'translateX(100%)' },
                            '100%': { transform: 'translateX(0)' }
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.9)' },
                            '100%': { opacity: '1', transform: 'scale(1)' }
                        },
                        slideDown: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        wiggle: {
                            '0%, 100%': { transform: 'rotate(-3deg)' },
                            '50%': { transform: 'rotate(3deg)' }
                        }
                    },
                    fontFamily: {
                        'display': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        'inner-lg': 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.1)',
                        'glow': '0 0 20px rgba(34, 197, 94, 0.3)',
                        'glow-lg': '0 0 40px rgba(34, 197, 94, 0.4)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        /* Enhanced scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #22c55e, #16a34a);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #16a34a, #15803d);
        }

        /* Enhanced glass morphism */
        .glass {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .glass-dark {
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Enhanced gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #22c55e, #16a34a, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Enhanced button effects */
        .btn-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .btn-hover:hover::before {
            left: 100%;
        }

        .btn-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(34, 197, 94, 0.4);
        }

        /* Card hover effects */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Mobile menu improvements */
        .mobile-menu {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mobile-menu.open {
            max-height: 600px;
            opacity: 1;
        }

        /* Hero background pattern */
        .hero-bg {
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(217, 70, 239, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, #f0fdf4 0%, #ffffff 50%, #fef7ff 100%);
        }

        /* Loading animation */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
            animation: loading 2s infinite;
        }

        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Focus states for accessibility */
        .focus-visible {
            outline: 2px solid #22c55e;
            outline-offset: 2px;
        }

        /* Farmer of the month badge */
        .featured-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            z-index: 10;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body class="bg-gray-50 font-display">
    <?php include 'includes/header.php'; ?>>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden hero-bg">
        <!-- Floating Elements -->
        <div class="absolute top-20 left-4 sm:left-20 w-12 h-12 sm:w-16 sm:h-16 bg-primary-300 rounded-full opacity-20 animate-float"></div>
        <div class="absolute top-32 right-4 sm:right-32 w-8 h-8 sm:w-12 sm:h-12 bg-secondary-300 rounded-full opacity-20 animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-32 left-8 sm:left-32 w-16 h-16 sm:w-20 sm:h-20 bg-primary-200 rounded-full opacity-20 animate-float" style="animation-delay: 2s;"></div>

        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-4 sm:mb-6 animate-fade-in-up">
                <span class="gradient-text">Meet Our Farmers</span>
            </h1>
            <p class="text-lg sm:text-xl text-gray-600 max-w-4xl mx-auto px-4 animate-fade-in-up leading-relaxed" style="animation-delay: 0.2s;">
                Get to know the passionate local farmers who grow your food with care and sustainable practices. Each farmer brings unique expertise and dedication to our community.
            </p>
        </div>
    </section>

    <!-- Farmers Filter Section -->
    <section class="py-8 relative z-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto">
                <div class="glass p-6 sm:p-8 rounded-3xl shadow-2xl">
                    <h3 class="text-xl sm:text-2xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Find Farmers Near You</h3>
                    <div class="flex flex-col lg:flex-row gap-3 sm:gap-4">
                        <div class="flex-1">
                            <input type="text" 
                                   id="farmerSearch" 
                                   placeholder="Search by farmer name, farm, or location..." 
                                   class="w-full px-4 sm:px-6 py-3 sm:py-4 rounded-full border-2 border-gray-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-100 outline-none transition-all duration-300 text-gray-700 bg-white shadow-lg text-sm sm:text-base">
                        </div>
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2 lg:gap-0 lg:flex lg:space-x-4">
                            <select id="specialtyFilter" class="px-3 sm:px-6 py-3 sm:py-4 rounded-full border-2 border-gray-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-100 outline-none bg-white shadow-lg text-gray-700 cursor-pointer text-sm sm:text-base">
                                <option value="all">All Specialties</option>
                                <option value="vegetables">Vegetables</option>
                                <option value="fruits">Fruits</option>
                                <option value="dairy">Dairy</option>
                                <option value="organic">Organic</option>
                                <option value="herbs">Herbs & Spices</option>
                            </select>
                            <select id="locationFilter" class="px-3 sm:px-6 py-3 sm:py-4 rounded-full border-2 border-gray-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-100 outline-none bg-white shadow-lg text-gray-700 cursor-pointer text-sm sm:text-base">
                                <option value="all">All Locations</option>
                                <option value="north">North Region</option>
                                <option value="south">South Region</option>
                                <option value="east">East Region</option>
                                <option value="west">West Region</option>
                            </select>
                            <button onclick="filterFarmers()" class="col-span-2 lg:col-span-1 px-4 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-full font-semibold hover:from-primary-600 hover:to-primary-700 transition-all duration-300 btn-hover shadow-lg flex items-center justify-center space-x-2 text-sm sm:text-base">
                                <i class="fas fa-search"></i>
                                <span>Search</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Farmers Section -->
    <section class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6">
                    <span class="gradient-text">Farmer of the Month</span>
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 max-w-4xl mx-auto px-4">Each month we recognize one of our outstanding farmers for their dedication to sustainable agriculture and community support</p>
            </div>
      
            
            <div class="text-center mb-12">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6">
                    <span class="gradient-text">All Farmers</span>
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 max-w-4xl mx-auto px-4">Browse our complete directory of local farmers and discover their unique stories and specialties</p>
            </div>
            
   
            
            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                <nav class="flex items-center space-x-2">
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-primary-500 text-white">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-primary-100 text-primary-600 font-bold">1</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-primary-100 hover:text-primary-600 transition-colors duration-300">2</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-primary-100 hover:text-primary-600 transition-colors duration-300">3</a>
                    <span class="px-2 text-gray-500">...</span>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-primary-100 hover:text-primary-600 transition-colors duration-300">8</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-primary-100 text-primary-600 hover:bg-primary-500 hover:text-white transition-colors duration-300">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </nav>
            </div>
        </div>
    </section>

    <!-- Become a Farmer Section -->
    <section class="py-16 bg-primary-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto text-center">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
                    <span class="gradient-text">Join Our Farming Community</span>
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                    Are you a local farmer looking to connect with customers who value fresh, sustainably grown food? Join FreshHarvest to reach new customers and grow your business.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                        <div class="w-14 h-14 bg-primary-100 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <i class="fas fa-users text-2xl text-primary-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Reach More Customers</h3>
                        <p class="text-gray-600">Connect with thousands of customers looking for fresh, local produce.</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                        <div class="w-14 h-14 bg-primary-100 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <i class="fas fa-chart-line text-2xl text-primary-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Grow Your Business</h3>
                        <p class="text-gray-600">Increase sales with our marketing tools and customer reach.</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                        <div class="w-14 h-14 bg-primary-100 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <i class="fas fa-hand-holding-heart text-2xl text-primary-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Community Support</h3>
                        <p class="text-gray-600">Join a network of farmers supporting each other and sharing knowledge.</p>
                    </div>
                </div>
                <button class="px-8 py-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-full font-bold text-lg hover:from-primary-600 hover:to-primary-700 transition-all duration-300 btn-hover shadow-xl">
                    <i class="fas fa-seedling mr-2"></i> Apply to Become a Farmer
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-gray-800 to-gray-900 text-white py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8 sm:mb-12">
                <!-- Company Info -->
                <div class="space-y-4 text-center sm:text-left">
                    <div class="flex items-center justify-center sm:justify-start space-x-3">
                        <i class="fas fa-seedling text-2xl sm:text-3xl text-primary-400"></i>
                        <span class="text-xl sm:text-2xl font-bold">FreshHarvest</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed text-sm sm:text-base">Connecting local farmers with conscious consumers for a sustainable future.</p>
                    <div class="flex justify-center sm:justify-start space-x-4">
                        <a href="#" class="w-8 h-8 sm:w-10 sm:h-10 bg-primary-600 hover:bg-primary-700 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-facebook text-sm sm:text-base"></i>
                        </a>
                        <a href="#" class="w-8 h-8 sm:w-10 sm:h-10 bg-primary-600 hover:bg-primary-700 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-twitter text-sm sm:text-base"></i>
                        </a>
                        <a href="#" class="w-8 h-8 sm:w-10 sm:h-10 bg-primary-600 hover:bg-primary-700 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-instagram text-sm sm:text-base"></i>
                        </a>
                        <a href="#" class="w-8 h-8 sm:w-10 sm:h-10 bg-primary-600 hover:bg-primary-700 rounded-full flex items-center justify-center transition-colors duration-300">
                            <i class="fab fa-linkedin text-sm sm:text-base"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="text-center sm:text-left">
                    <h4 class="text-base sm:text-lg font-semibold mb-4 sm:mb-6 text-primary-400">Quick Links</h4>
                    <ul class="space-y-2 sm:space-y-3">
                        <li><a href="index.html" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Home</a></li>
                        <li><a href="farmers.html" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Our Farmers</a></li>
                        <li><a href="products.html" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Fresh Produce</a></li>
                        <li><a href="delivery.html" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Delivery Info</a></li>
                        <li><a href="about.html" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">About Us</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="text-center sm:text-left">
                    <h4 class="text-base sm:text-lg font-semibold mb-4 sm:mb-6 text-primary-400">Support</h4>
                    <ul class="space-y-2 sm:space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Delivery Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Return Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Contact Support</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">FAQ</a></li>
                    </ul>
                </div>

                <!-- For Farmers -->
                <div class="text-center sm:text-left">
                    <h4 class="text-base sm:text-lg font-semibold mb-4 sm:mb-6 text-primary-400">For Farmers</h4>
                    <ul class="space-y-2 sm:space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Join Our Platform</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Seller Dashboard</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Pricing & Fees</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Marketing Tools</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 text-sm sm:text-base">Farmer Resources</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="border-t border-gray-700 pt-6 sm:pt-8 text-center">
                <p class="text-gray-400 text-sm sm:text-base">&copy; 2025 FreshHarvest. All rights reserved. | Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </footer>

</body>
</html>