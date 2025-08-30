<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Fields Market - Local Farmers E-commerce Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .seasonal-badge {
            animation: pulse 2s infinite;
        }
        .product-card:hover {
            transform: translateY(-4px);
            transition: all 0.3s ease;
        }
        .chat-bubble {
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .notification {
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-seedling text-green-600 text-2xl"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Fresh Fields Market</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="showSection('marketplace')" class="nav-btn text-gray-600 hover:text-green-600 font-medium">Marketplace</button>
                    <button onclick="showSection('vendors')" class="nav-btn text-gray-600 hover:text-green-600 font-medium">Farmers</button>
                    <button onclick="showSection('orders')" class="nav-btn text-gray-600 hover:text-green-600 font-medium">My Orders</button>
                    <button onclick="showSection('admin')" class="nav-btn text-gray-600 hover:text-green-600 font-medium">Admin</button>
                    <div class="relative">
                        <button onclick="toggleCart()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 flex items-center space-x-2">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="cartCount" class="bg-red-500 text-white rounded-full px-2 py-1 text-xs">0</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Marketplace Section -->
    <div id="marketplace" class="section active">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl text-white p-8 mb-8">
                <h2 class="text-4xl font-bold mb-4">Fresh from Local Farms</h2>
                <p class="text-xl mb-6">Connect directly with local farmers and get the freshest seasonal produce delivered to your door</p>
                <div class="flex flex-wrap gap-4">
                    <div class="bg-white/20 rounded-lg px-4 py-2">
                        <i class="fas fa-truck text-yellow-300"></i>
                        <span class="ml-2">Same-day delivery</span>
                    </div>
                    <div class="bg-white/20 rounded-lg px-4 py-2">
                        <i class="fas fa-leaf text-green-300"></i>
                        <span class="ml-2">100% Organic</span>
                    </div>
                    <div class="bg-white/20 rounded-lg px-4 py-2">
                        <i class="fas fa-handshake text-blue-300"></i>
                        <span class="ml-2">Direct from farmers</span>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <div class="flex flex-wrap gap-4 items-center">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Season</label>
                        <select id="seasonFilter" onchange="filterProducts()" class="border border-gray-300 rounded-lg px-3 py-2">
                            <option value="">All Seasons</option>
                            <option value="spring">Spring</option>
                            <option value="summer">Summer</option>
                            <option value="fall">Fall</option>
                            <option value="winter">Winter</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select id="categoryFilter" onchange="filterProducts()" class="border border-gray-300 rounded-lg px-3 py-2">
                            <option value="">All Categories</option>
                            <option value="vegetables">Vegetables</option>
                            <option value="fruits">Fruits</option>
                            <option value="herbs">Herbs</option>
                            <option value="dairy">Dairy</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Farmer</label>
                        <select id="farmerFilter" onchange="filterProducts()" class="border border-gray-300 rounded-lg px-3 py-2">
                            <option value="">All Farmers</option>
                            <option value="green-valley">Green Valley Farm</option>
                            <option value="sunrise">Sunrise Organics</option>
                            <option value="meadow">Meadow Fresh</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <input type="text" id="searchInput" onkeyup="filterProducts()" placeholder="Search products..." class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="productsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <!-- Products will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Vendors Section -->
    <div id="vendors" class="section hidden">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Meet Our Local Farmers</h2>
            <div id="vendorsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Vendors will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Orders Section -->
    <div id="orders" class="section hidden">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">My Orders</h2>
            <div id="ordersContainer">
                <!-- Orders will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Admin Panel -->
    <div id="admin" class="section hidden">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Admin Dashboard</h2>
            
            <!-- Admin Navigation -->
            <div class="bg-white rounded-lg shadow-md mb-8">
                <div class="flex border-b">
                    <button onclick="showAdminTab('products')" class="admin-tab-btn px-6 py-4 font-medium text-gray-600 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600">Products</button>
                    <button onclick="showAdminTab('vendors')" class="admin-tab-btn px-6 py-4 font-medium text-gray-600 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600">Vendors</button>
                    <button onclick="showAdminTab('orders')" class="admin-tab-btn px-6 py-4 font-medium text-gray-600 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600">Orders</button>
                    <button onclick="showAdminTab('analytics')" class="admin-tab-btn px-6 py-4 font-medium text-gray-600 hover:text-blue-600 border-b-2 border-transparent hover:border-blue-600">Analytics</button>
                </div>
            </div>

            <!-- Admin Products Tab -->
            <div id="adminProducts" class="admin-tab active">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800">Product Management</h3>
                        <button onclick="showAddProductForm()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add Product
                        </button>
                    </div>
                    
                    <!-- Add Product Form -->
                    <div id="addProductForm" class="hidden bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-lg font-semibold mb-4">Add New Product</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" id="productName" placeholder="Product Name" class="border border-gray-300 rounded-lg px-3 py-2">
                            <select id="productCategory" class="border border-gray-300 rounded-lg px-3 py-2">
                                <option value="">Select Category</option>
                                <option value="vegetables">Vegetables</option>
                                <option value="fruits">Fruits</option>
                                <option value="herbs">Herbs</option>
                                <option value="dairy">Dairy</option>
                            </select>
                            <input type="number" id="productPrice" placeholder="Price per unit" step="0.01" class="border border-gray-300 rounded-lg px-3 py-2">
                            <select id="productSeason" class="border border-gray-300 rounded-lg px-3 py-2">
                                <option value="">Select Season</option>
                                <option value="spring">Spring</option>
                                <option value="summer">Summer</option>
                                <option value="fall">Fall</option>
                                <option value="winter">Winter</option>
                            </select>
                            <select id="productFarmer" class="border border-gray-300 rounded-lg px-3 py-2">
                                <option value="">Select Farmer</option>
                                <option value="green-valley">Green Valley Farm</option>
                                <option value="sunrise">Sunrise Organics</option>
                                <option value="meadow">Meadow Fresh</option>
                            </select>
                            <input type="number" id="productStock" placeholder="Stock Quantity" class="border border-gray-300 rounded-lg px-3 py-2">
                        </div>
                        <textarea id="productDescription" placeholder="Product Description" class="w-full mt-4 border border-gray-300 rounded-lg px-3 py-2 h-24"></textarea>
                        <div class="flex gap-4 mt-4">
                            <button onclick="addProduct()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Add Product</button>
                            <button onclick="hideAddProductForm()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</button>
                        </div>
                    </div>

                    <!-- Products Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Product</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Category</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Farmer</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Price</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Stock</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Season</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="adminProductsTable">
                                <!-- Products will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Admin Vendors Tab -->
            <div id="adminVendors" class="admin-tab hidden">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800">Vendor Management</h3>
                        <button onclick="showAddVendorForm()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add Vendor
                        </button>
                    </div>

                    <!-- Add Vendor Form -->
                    <div id="addVendorForm" class="hidden bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-lg font-semibold mb-4">Add New Vendor</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" id="vendorName" placeholder="Farm Name" class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="text" id="vendorOwner" placeholder="Owner Name" class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="email" id="vendorEmail" placeholder="Email" class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="tel" id="vendorPhone" placeholder="Phone" class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="text" id="vendorLocation" placeholder="Location" class="border border-gray-300 rounded-lg px-3 py-2">
                            <select id="vendorStatus" class="border border-gray-300 rounded-lg px-3 py-2">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <textarea id="vendorDescription" placeholder="Farm Description" class="w-full mt-4 border border-gray-300 rounded-lg px-3 py-2 h-24"></textarea>
                        <div class="flex gap-4 mt-4">
                            <button onclick="addVendor()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Add Vendor</button>
                            <button onclick="hideAddVendorForm()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Cancel</button>
                        </div>
                    </div>

                    <!-- Vendors Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Farm Name</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Owner</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Contact</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Location</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="adminVendorsTable">
                                <!-- Vendors will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Admin Orders Tab -->
            <div id="adminOrders" class="admin-tab hidden">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Order Management</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Order ID</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Customer</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Items</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Total</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Date</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="adminOrdersTable">
                                <!-- Orders will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Admin Analytics Tab -->
            <div id="adminAnalytics" class="admin-tab hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Sales</p>
                                <p class="text-2xl font-bold text-green-600">$12,450</p>
                            </div>
                            <i class="fas fa-dollar-sign text-green-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Orders</p>
                                <p class="text-2xl font-bold text-blue-600">156</p>
                            </div>
                            <i class="fas fa-shopping-cart text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Active Vendors</p>
                                <p class="text-2xl font-bold text-purple-600">12</p>
                            </div>
                            <i class="fas fa-users text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Products</p>
                                <p class="text-2xl font-bold text-orange-600">89</p>
                            </div>
                            <i class="fas fa-box text-orange-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Sales Analytics</h3>
                    <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                        <p class="text-gray-500">Sales chart would be displayed here with a charting library</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shopping Cart Sidebar -->
    <div id="cartSidebar" class="fixed right-0 top-0 h-full w-96 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Shopping Cart</h3>
                <button onclick="toggleCart()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div id="cartItems" class="flex-1 overflow-y-auto p-6">
            <!-- Cart items will be loaded here -->
        </div>
        <div class="border-t p-6">
            <div class="flex justify-between items-center mb-4">
                <span class="text-lg font-semibold">Total:</span>
                <span id="cartTotal" class="text-xl font-bold text-green-600">$0.00</span>
            </div>
            <button onclick="checkout()" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                Proceed to Checkout
            </button>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">Checkout</h3>
                    <button onclick="closeCheckout()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <form id="checkoutForm" class="space-y-6">
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Delivery Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" placeholder="First Name" required class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="text" placeholder="Last Name" required class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="email" placeholder="Email" required class="border border-gray-300 rounded-lg px-3 py-2">
                            <input type="tel" placeholder="Phone" required class="border border-gray-300 rounded-lg px-3 py-2">
                        </div>
                        <textarea placeholder="Delivery Address" required class="w-full mt-4 border border-gray-300 rounded-lg px-3 py-2 h-24"></textarea>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Delivery Options</h4>
                        <div class="space-y-3">
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="delivery" value="same-day" class="text-green-600">
                                <span>Same-day delivery (+$5.00)</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="delivery" value="next-day" class="text-green-600" checked>
                                <span>Next-day delivery (+$2.00)</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="delivery" value="pickup" class="text-green-600">
                                <span>Farm pickup (Free)</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-4">Order Summary</h4>
                        <div id="checkoutSummary" class="bg-gray-50 rounded-lg p-4">
                            <!-- Order summary will be loaded here -->
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                            Place Order
                        </button>
                        <button type="button" onclick="closeCheckout()" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Communication Modal -->
    <div id="communicationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg max-w-lg w-full mx-4 max-h-screen overflow-y-auto">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">Message Farmer</h3>
                    <button onclick="closeCommunication()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div id="chatMessages" class="h-64 overflow-y-auto border border-gray-200 rounded-lg p-4 mb-4 space-y-3">
                    <!-- Chat messages will appear here -->
                </div>
                <div class="flex gap-2">
                    <input type="text" id="messageInput" placeholder="Type your message..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2">
                    <button onclick="sendMessage()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="fixed top-20 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg hidden notification z-50">
        <div class="flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span id="notificationText"></span>
        </div>
    </div>

    <script>
        // Sample data (in a real application, this would come from a database)
        let products = [
            {
                id: 1,
                name: "Organic Tomatoes",
                category: "vegetables",
                farmer: "green-valley",
                farmerName: "Green Valley Farm",
                price: 4.99,
                season: "summer",
                stock: 25,
                description: "Fresh, juicy organic tomatoes perfect for salads and cooking",
                image: "🍅"
            },
            {
                id: 2,
                name: "Fresh Strawberries",
                category: "fruits",
                farmer: "sunrise",
                farmerName: "Sunrise Organics",
                price: 6.99,
                season: "spring",
                stock: 15,
                description: "Sweet, locally grown strawberries picked fresh this morning",
                image: "🍓"
            },
            {
                id: 3,
                name: "Organic Spinach",
                category: "vegetables",
                farmer: "meadow",
                farmerName: "Meadow Fresh",
                price: 3.49,
                season: "spring",
                stock: 30,
                description: "Tender baby spinach leaves, perfect for salads",
                image: "🥬"
            },
            {
                id: 4,
                name: "Farm Fresh Eggs",
                category: "dairy",
                farmer: "green-valley",
                farmerName: "Green Valley Farm",
                price: 5.99,
                season: "all",
                stock: 20,
                description: "Free-range eggs from happy hens",
                image: "🥚"
            },
            {
                id: 5,
                name: "Sweet Corn",
                category: "vegetables",
                farmer: "sunrise",
                farmerName: "Sunrise Organics",
                price: 2.99,
                season: "summer",
                stock: 40,
                description: "Sweet, crispy corn on the cob",
                image: "🌽"
            },
            {
                id: 6,
                name: "Fresh Basil",
                category: "herbs",
                farmer: "meadow",
                farmerName: "Meadow Fresh",
                price: 2.49,
                season: "summer",
                stock: 12,
                description: "Aromatic fresh basil for cooking",
                image: "🌿"
            }
        ];

        let vendors = [
            {
                id: "green-valley",
                name: "Green Valley Farm",
                owner: "John Smith",
                email: "john@greenvalley.com",
                phone: "(555) 123-4567",
                location: "Valley Springs, CA",
                description: "Family-owned organic farm specializing in vegetables and free-range eggs",
                status: "active",
                rating: 4.8,
                products: 15
            },
            {
                id: "sunrise",
                name: "Sunrise Organics",
                owner: "Maria Garcia",
                email: "maria@sunriseorganics.com",
                phone: "(555) 234-5678",
                location: "Hillside, CA",
                description: "Certified organic farm focusing on seasonal fruits and vegetables",
                status: "active",
                rating: 4.9,
                products: 22
            },
            {
                id: "meadow",
                name: "Meadow Fresh",
                owner: "David Johnson",
                email: "david@meadowfresh.com",
                phone: "(555) 345-6789",
                location: "Meadowbrook, CA",
                description: "Sustainable farming practices with a focus on leafy greens and herbs",
                status: "active",
                rating: 4.7,
                products: 18
            }
        ];

        let orders = [
            {
                id: "ORD001",
                customer: "Alice Johnson",
                email: "alice@email.com",
                items: [
                    { name: "Organic Tomatoes", quantity: 2, price: 4.99 },
                    { name: "Fresh Basil", quantity: 1, price: 2.49 }
                ],
                total: 12.47,
                status: "delivered",
                date: "2024-01-15",
                delivery: "next-day"
            },
            {
                id: "ORD002",
                customer: "Bob Wilson",
                email: "bob@email.com",
                items: [
                    { name: "Fresh Strawberries", quantity: 3, price: 6.99 },
                    { name: "Farm Fresh Eggs", quantity: 1, price: 5.99 }
                ],
                total: 26.96,
                status: "processing",
                date: "2024-01-16",
                delivery: "same-day"
            }
        ];

        let cart = [];
        let currentFarmer = null;

        // Navigation functions
        function showSection(sectionName) {
            document.querySelectorAll('.section').forEach(section => {
                section.classList.add('hidden');
                section.classList.remove('active');
            });
            document.getElementById(sectionName).classList.remove('hidden');
            document.getElementById(sectionName).classList.add('active');

            // Update nav buttons
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('text-green-600', 'font-bold');
                btn.classList.add('text-gray-600');
            });
            event.target.classList.remove('text-gray-600');
            event.target.classList.add('text-green-600', 'font-bold');

            // Load section content
            if (sectionName === 'marketplace') {
                loadProducts();
            } else if (sectionName === 'vendors') {
                loadVendors();
            } else if (sectionName === 'orders') {
                loadOrders();
            } else if (sectionName === 'admin') {
                loadAdminData();
            }
        }

        // Product functions
        function loadProducts() {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '';

            const filteredProducts = filterProductsData();

            filteredProducts.forEach(product => {
                const productCard = createProductCard(product);
                grid.appendChild(productCard);
            });
        }

        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'product-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300';
            
            const seasonBadge = product.season !== 'all' ? 
                `<span class="seasonal-badge bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">${product.season}</span>` : '';

            card.innerHTML = `
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="text-4xl">${product.image}</div>
                        ${seasonBadge}
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">${product.name}</h3>
                    <p class="text-sm text-gray-600 mb-2">by ${product.farmerName}</p>
                    <p class="text-sm text-gray-500 mb-4">${product.description}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-green-600">$${product.price}</span>
                        <span class="text-sm text-gray-500">${product.stock} available</span>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="addToCart(${product.id})" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                        </button>
                        <button onclick="contactFarmer('${product.farmer}')" class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-comment"></i>
                        </button>
                    </div>
                </div>
            `;

            return card;
        }

        function filterProducts() {
            loadProducts();
        }

        function filterProductsData() {
            const seasonFilter = document.getElementById('seasonFilter').value;
            const categoryFilter = document.getElementById('categoryFilter').value;
            const farmerFilter = document.getElementById('farmerFilter').value;
            const searchInput = document.getElementById('searchInput').value.toLowerCase();

            return products.filter(product => {
                const matchesSeason = !seasonFilter || product.season === seasonFilter || product.season === 'all';
                const matchesCategory = !categoryFilter || product.category === categoryFilter;
                const matchesFarmer = !farmerFilter || product.farmer === farmerFilter;
                const matchesSearch = !searchInput || 
                    product.name.toLowerCase().includes(searchInput) ||
                    product.description.toLowerCase().includes(searchInput) ||
                    product.farmerName.toLowerCase().includes(searchInput);

                return matchesSeason && matchesCategory && matchesFarmer && matchesSearch;
            });
        }

        // Vendor functions
        function loadVendors() {
            const grid = document.getElementById('vendorsGrid');
            grid.innerHTML = '';

            vendors.forEach(vendor => {
                const vendorCard = createVendorCard(vendor);
                grid.appendChild(vendorCard);
            });
        }

        function createVendorCard(vendor) {
            const card = document.createElement('div');
            card.className = 'bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300';

            const stars = '★'.repeat(Math.floor(vendor.rating)) + '☆'.repeat(5 - Math.floor(vendor.rating));

            card.innerHTML = `
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-2xl">
                            🚜
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-800">${vendor.name}</h3>
                            <p class="text-gray-600">by ${vendor.owner}</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4">${vendor.description}</p>
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt w-4"></i>
                            <span class="ml-2">${vendor.location}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-phone w-4"></i>
                            <span class="ml-2">${vendor.phone}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-envelope w-4"></i>
                            <span class="ml-2">${vendor.email}</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-yellow-500">${stars} (${vendor.rating})</div>
                        <div class="text-sm text-gray-600">${vendor.products} products</div>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="viewVendorProducts('${vendor.id}')" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700">
                            View Products
                        </button>
                        <button onclick="contactFarmer('${vendor.id}')" class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-comment"></i>
                        </button>
                    </div>
                </div>
            `;

            return card;
        }

        function viewVendorProducts(vendorId) {
            document.getElementById('farmerFilter').value = vendorId;
            showSection('marketplace');
            filterProducts();
        }

        // Cart functions
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product || product.stock <= 0) {
                showNotification('Product not available', 'error');
                return;
            }

            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                if (existingItem.quantity < product.stock) {
                    existingItem.quantity++;
                } else {
                    showNotification('Maximum stock reached', 'error');
                    return;
                }
            } else {
                cart.push({
                    id: productId,
                    name: product.name,
                    price: product.price,
                    farmer: product.farmerName,
                    quantity: 1,
                    image: product.image
                });
            }

            updateCartDisplay();
            showNotification('Added to cart!');
        }

        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCartDisplay();
            showNotification('Removed from cart');
        }

        function updateCartQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (item) {
                const product = products.find(p => p.id === productId);
                const newQuantity = item.quantity + change;
                
                if (newQuantity <= 0) {
                    removeFromCart(productId);
                } else if (newQuantity <= product.stock) {
                    item.quantity = newQuantity;
                    updateCartDisplay();
                } else {
                    showNotification('Maximum stock reached', 'error');
                }
            }
        }

        function updateCartDisplay() {
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');

            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            cartCount.textContent = totalItems;
            cartTotal.textContent = `$${totalPrice.toFixed(2)}`;

            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="text-gray-500 text-center">Your cart is empty</p>';
            } else {
                cartItems.innerHTML = cart.map(item => `
                    <div class="flex items-center justify-between border-b pb-4 mb-4">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">${item.image}</span>
                            <div>
                                <h4 class="font-semibold">${item.name}</h4>
                                <p class="text-sm text-gray-600">${item.farmer}</p>
                                <p class="text-green-600 font-semibold">$${item.price}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick="updateCartQuantity(${item.id}, -1)" class="bg-gray-200 text-gray-700 w-8 h-8 rounded-full hover:bg-gray-300">-</button>
                            <span class="font-semibold">${item.quantity}</span>
                            <button onclick="updateCartQuantity(${item.id}, 1)" class="bg-gray-200 text-gray-700 w-8 h-8 rounded-full hover:bg-gray-300">+</button>
                            <button onclick="removeFromCart(${item.id})" class="text-red-500 hover:text-red-700 ml-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `).join('');
            }
        }

        function toggleCart() {
            const sidebar = document.getElementById('cartSidebar');
            sidebar.classList.toggle('translate-x-full');
        }

        // Checkout functions
        function checkout() {
            if (cart.length === 0) {
                showNotification('Your cart is empty', 'error');
                return;
            }

            const modal = document.getElementById('checkoutModal');
            const summary = document.getElementById('checkoutSummary');
            
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            summary.innerHTML = `
                <div class="space-y-2">
                    ${cart.map(item => `
                        <div class="flex justify-between">
                            <span>${item.name} x ${item.quantity}</span>
                            <span>$${(item.price * item.quantity).toFixed(2)}</span>
                        </div>
                    `).join('')}
                    <hr class="my-2">
                    <div class="flex justify-between font-semibold">
                        <span>Subtotal:</span>
                        <span>$${subtotal.toFixed(2)}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery:</span>
                        <span id="deliveryFee">$2.00</span>
                    </div>
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total:</span>
                        <span id="finalTotal">$${(subtotal + 2).toFixed(2)}</span>
                    </div>
                </div>
            `;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCheckout() {
            document.getElementById('checkoutModal').classList.add('hidden');
            document.getElementById('checkoutModal').classList.remove('flex');
        }

        // Order functions
        function loadOrders() {
            const container = document.getElementById('ordersContainer');
            
            if (orders.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center">No orders found</p>';
                return;
            }

            container.innerHTML = orders.map(order => `
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold">Order ${order.id}</h3>
                            <p class="text-gray-600">${order.date}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-medium ${
                            order.status === 'delivered' ? 'bg-green-100 text-green-800' :
                            order.status === 'processing' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-gray-100 text-gray-800'
                        }">${order.status}</span>
                    </div>
                    <div class="space-y-2 mb-4">
                        ${order.items.map(item => `
                            <div class="flex justify-between">
                                <span>${item.name} x ${item.quantity}</span>
                                <span>$${(item.price * item.quantity).toFixed(2)}</span>
                            </div>
                        `).join('')}
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t">
                        <span class="font-semibold">Total: $${order.total.toFixed(2)}</span>
                        <div class="space-x-2">
                            <button onclick="trackOrder('${order.id}')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Track Order
                            </button>
                            <button onclick="reorder('${order.id}')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                Reorder
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function trackOrder(orderId) {
            showNotification(`Tracking order ${orderId}...`);
        }

        function reorder(orderId) {
            const order = orders.find(o => o.id === orderId);
            if (order) {
                order.items.forEach(item => {
                    const product = products.find(p => p.name === item.name);
                    if (product) {
                        addToCart(product.id);
                    }
                });
                showNotification('Items added to cart!');
            }
        }

        // Communication functions
        function contactFarmer(farmerId) {
            currentFarmer = vendors.find(v => v.id === farmerId);
            if (currentFarmer) {
                document.getElementById('communicationModal').classList.remove('hidden');
                document.getElementById('communicationModal').classList.add('flex');
                loadChatMessages();
            }
        }

        function closeCommunication() {
            document.getElementById('communicationModal').classList.add('hidden');
            document.getElementById('communicationModal').classList.remove('flex');
        }

        function loadChatMessages() {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.innerHTML = `
                <div class="chat-bubble bg-gray-100 rounded-lg p-3 max-w-xs">
                    <p class="text-sm">Hello! I'm ${currentFarmer.owner} from ${currentFarmer.name}. How can I help you today?</p>
                    <span class="text-xs text-gray-500">2 minutes ago</span>
                </div>
            `;
        }

        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (message) {
                const chatMessages = document.getElementById('chatMessages');
                const messageDiv = document.createElement('div');
                messageDiv.className = 'chat-bubble bg-green-100 rounded-lg p-3 max-w-xs ml-auto';
                messageDiv.innerHTML = `
                    <p class="text-sm">${message}</p>
                    <span class="text-xs text-gray-500">Just now</span>
                `;
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                input.value = '';

                // Simulate farmer response
                setTimeout(() => {
                    const responseDiv = document.createElement('div');
                    responseDiv.className = 'chat-bubble bg-gray-100 rounded-lg p-3 max-w-xs';
                    responseDiv.innerHTML = `
                        <p class="text-sm">Thanks for your message! I'll get back to you shortly with more information.</p>
                        <span class="text-xs text-gray-500">Just now</span>
                    `;
                    chatMessages.appendChild(responseDiv);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }, 1000);
            }
        }

        // Admin functions
        function showAdminTab(tabName) {
            document.querySelectorAll('.admin-tab').forEach(tab => {
                tab.classList.add('hidden');
                tab.classList.remove('active');
            });
            document.getElementById(`admin${tabName.charAt(0).toUpperCase() + tabName.slice(1)}`).classList.remove('hidden');
            document.getElementById(`admin${tabName.charAt(0).toUpperCase() + tabName.slice(1)}`).classList.add('active');

            document.querySelectorAll('.admin-tab-btn').forEach(btn => {
                btn.classList.remove('text-blue-600', 'border-blue-600');
                btn.classList.add('text-gray-600', 'border-transparent');
            });
            event.target.classList.remove('text-gray-600', 'border-transparent');
            event.target.classList.add('text-blue-600', 'border-blue-600');

            if (tabName === 'products') {
                loadAdminProducts();
            } else if (tabName === 'vendors') {
                loadAdminVendors();
            } else if (tabName === 'orders') {
                loadAdminOrders();
            }
        }

        function loadAdminData() {
            loadAdminProducts();
        }

        function loadAdminProducts() {
            const table = document.getElementById('adminProductsTable');
            table.innerHTML = products.map(product => `
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">${product.image}</span>
                            <span class="font-medium">${product.name}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 capitalize">${product.category}</td>
                    <td class="px-4 py-3">${product.farmerName}</td>
                    <td class="px-4 py-3">$${product.price}</td>
                    <td class="px-4 py-3">${product.stock}</td>
                    <td class="px-4 py-3 capitalize">${product.season}</td>
                    <td class="px-4 py-3">
                        <div class="flex space-x-2">
                            <button onclick="editProduct(${product.id})" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteProduct(${product.id})" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function loadAdminVendors() {
            const table = document.getElementById('adminVendorsTable');
            table.innerHTML = vendors.map(vendor => `
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">${vendor.name}</td>
                    <td class="px-4 py-3">${vendor.owner}</td>
                    <td class="px-4 py-3">
                        <div class="text-sm">
                            <div>${vendor.email}</div>
                            <div class="text-gray-500">${vendor.phone}</div>
                        </div>
                    </td>
                    <td class="px-4 py-3">${vendor.location}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium ${
                            vendor.status === 'active' ? 'bg-green-100 text-green-800' :
                            vendor.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-red-100 text-red-800'
                        }">${vendor.status}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex space-x-2">
                            <button onclick="editVendor('${vendor.id}')" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteVendor('${vendor.id}')" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function loadAdminOrders() {
            const table = document.getElementById('adminOrdersTable');
            table.innerHTML = orders.map(order => `
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">${order.id}</td>
                    <td class="px-4 py-3">
                        <div class="text-sm">
                            <div>${order.customer}</div>
                            <div class="text-gray-500">${order.email}</div>
                        </div>
                    </td>
                    <td class="px-4 py-3">${order.items.length} items</td>
                    <td class="px-4 py-3">$${order.total.toFixed(2)}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium ${
                            order.status === 'delivered' ? 'bg-green-100 text-green-800' :
                            order.status === 'processing' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-gray-100 text-gray-800'
                        }">${order.status}</span>
                    </td>
                    <td class="px-4 py-3">${order.date}</td>
                    <td class="px-4 py-3">
                        <select onchange="updateOrderStatus('${order.id}', this.value)" class="text-sm border border-gray-300 rounded px-2 py-1">
                            <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="processing" ${order.status === 'processing' ? 'selected' : ''}>Processing</option>
                            <option value="shipped" ${order.status === 'shipped' ? 'selected' : ''}>Shipped</option>
                            <option value="delivered" ${order.status === 'delivered' ? 'selected' : ''}>Delivered</option>
                        </select>
                    </td>
                </tr>
            `).join('');
        }

        function showAddProductForm() {
            document.getElementById('addProductForm').classList.remove('hidden');
        }

        function hideAddProductForm() {
            document.getElementById('addProductForm').classList.add('hidden');
            clearProductForm();
        }

        function showAddVendorForm() {
            document.getElementById('addVendorForm').classList.remove('hidden');
        }

        function hideAddVendorForm() {
            document.getElementById('addVendorForm').classList.add('hidden');
            clearVendorForm();
        }

        function addProduct() {
            const name = document.getElementById('productName').value;
            const category = document.getElementById('productCategory').value;
            const price = parseFloat(document.getElementById('productPrice').value);
            const season = document.getElementById('productSeason').value;
            const farmer = document.getElementById('productFarmer').value;
            const stock = parseInt(document.getElementById('productStock').value);
            const description = document.getElementById('productDescription').value;

            if (!name || !category || !price || !season || !farmer || !stock || !description) {
                showNotification('Please fill all fields', 'error');
                return;
            }

            const farmerData = vendors.find(v => v.id === farmer);
            const newProduct = {
                id: products.length + 1,
                name,
                category,
                farmer,
                farmerName: farmerData.name,
                price,
                season,
                stock,
                description,
                image: getCategoryEmoji(category)
            };

            products.push(newProduct);
            loadAdminProducts();
            hideAddProductForm();
            showNotification('Product added successfully!');
        }

        function addVendor() {
            const name = document.getElementById('vendorName').value;
            const owner = document.getElementById('vendorOwner').value;
            const email = document.getElementById('vendorEmail').value;
            const phone = document.getElementById('vendorPhone').value;
            const location = document.getElementById('vendorLocation').value;
            const status = document.getElementById('vendorStatus').value;
            const description = document.getElementById('vendorDescription').value;

            if (!name || !owner || !email || !phone || !location || !description) {
                showNotification('Please fill all fields', 'error');
                return;
            }

            const newVendor = {
                id: `vendor-${vendors.length + 1}`,
                name,
                owner,
                email,
                phone,
                location,
                description,
                status,
                rating: 4.5,
                products: 0
            };

            vendors.push(newVendor);
            loadAdminVendors();
            hideAddVendorForm();
            showNotification('Vendor added successfully!');
        }

        function getCategoryEmoji(category) {
            const emojis = {
                vegetables: '🥬',
                fruits: '🍎',
                herbs: '🌿',
                dairy: '🥛'
            };
            return emojis[category] || '🥕';
        }

        function clearProductForm() {
            document.getElementById('productName').value = '';
            document.getElementById('productCategory').value = '';
            document.getElementById('productPrice').value = '';
            document.getElementById('productSeason').value = '';
            document.getElementById('productFarmer').value = '';
            document.getElementById('productStock').value = '';
            document.getElementById('productDescription').value = '';
        }

        function clearVendorForm() {
            document.getElementById('vendorName').value = '';
            document.getElementById('vendorOwner').value = '';
            document.getElementById('vendorEmail').value = '';
            document.getElementById('vendorPhone').value = '';
            document.getElementById('vendorLocation').value = '';
            document.getElementById('vendorStatus').value = 'active';
            document.getElementById('vendorDescription').value = '';
        }

        function editProduct(productId) {
            showNotification('Edit functionality would open a modal with product details');
        }

        function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product?')) {
                products = products.filter(p => p.id !== productId);
                loadAdminProducts();
                showNotification('Product deleted successfully');
            }
        }

        function editVendor(vendorId) {
            showNotification('Edit functionality would open a modal with vendor details');
        }

        function deleteVendor(vendorId) {
            if (confirm('Are you sure you want to delete this vendor?')) {
                vendors = vendors.filter(v => v.id !== vendorId);
                loadAdminVendors();
                showNotification('Vendor deleted successfully');
            }
        }

        function updateOrderStatus(orderId, newStatus) {
            const order = orders.find(o => o.id === orderId);
            if (order) {
                order.status = newStatus;
                showNotification(`Order ${orderId} status updated to ${newStatus}`);
            }
        }

        // Utility functions
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            
            if (type === 'error') {
                notification.className = notification.className.replace('bg-green-600', 'bg-red-600');
            } else {
                notification.className = notification.className.replace('bg-red-600', 'bg-green-600');
            }
            
            notification.classList.remove('hidden');
            
            setTimeout(() => {
                notification.classList.add('hidden');
            }, 3000);
        }

        // Event listeners
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simulate order processing
            const newOrder = {
                id: `ORD${String(orders.length + 1).padStart(3, '0')}`,
                customer: e.target[0].value + ' ' + e.target[1].value,
                email: e.target[2].value,
                items: [...cart],
                total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) + 2,
                status: 'processing',
                date: new Date().toISOString().split('T')[0],
                delivery: document.querySelector('input[name="delivery"]:checked').value
            };

            orders.push(newOrder);
            
            // Update product stock
            cart.forEach(item => {
                const product = products.find(p => p.id === item.id);
                if (product) {
                    product.stock -= item.quantity;
                }
            });

            cart = [];
            updateCartDisplay();
            closeCheckout();
            toggleCart();
            showNotification('Order placed successfully!');
        });

        document.getElementById('messageInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            updateCartDisplay();
            
            // Set default admin tab
            document.querySelector('.admin-tab-btn').click();
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'976a555bf7cc8fb6',t:'MTc1NjQ1MjUyNS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
