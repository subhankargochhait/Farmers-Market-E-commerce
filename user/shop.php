<?php
session_start();
include("../config/db.php");

// =====================
// Fetch Products
// =====================
$category = $_GET['category'] ?? '';
if ($category != '') {
    $stmt = $con->prepare("SELECT p.*, v.name as farmer 
                           FROM products p 
                           LEFT JOIN vendors v ON p.vendor_id = v.id 
                           WHERE p.category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = mysqli_query($con, "SELECT p.*, v.name as farmer 
                                    FROM products p 
                                    LEFT JOIN vendors v ON p.vendor_id = v.id");
}

// =====================
// Add to Cart (session-based)
// =====================
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $qty = (int)$_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }

    header("Location: shop.php?added=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Farmers Market</title>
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
                            800: '#166534',
                            900: '#14532d'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'bounce-subtle': 'bounceSubtle 0.6s ease-in-out'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes bounceSubtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #15803d 0%, #22c55e 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-50 font-sans min-h-screen">

<!-- Header -->
    <?php include '../includes/user_header.php'; ?>>


<!-- Success Alert -->
<?php if (isset($_GET['added'])): ?>
<div class="max-w-7xl mx-auto px-4 mt-6 animate-slide-up">
    <div class="bg-gradient-to-r from-green-100 to-emerald-100 border-l-4 border-green-500 text-green-800 px-6 py-4 rounded-lg shadow-md flex items-center space-x-3">
        <div class="bg-green-500 text-white rounded-full p-1">
            <i class="fas fa-check text-sm"></i>
        </div>
        <div>
            <p class="font-semibold">Success!</p>
            <p class="text-sm">Product has been added to your cart</p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<!-- Hero Section -->
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="text-center mb-8">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Fresh From Our Local Farms</h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
            Discover the finest selection of organic produce, dairy, and herbs directly from trusted local farmers.
        </p>
    </div>
</div>

<!-- Filters Section -->
<div class="max-w-7xl mx-auto px-4 mb-8">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between space-y-4 md:space-y-0">
            <div class="flex items-center space-x-4">
                <h3 class="text-xl font-bold text-gray-800">Browse Products</h3>
                <div class="hidden md:block w-px h-6 bg-gray-300"></div>
                <span class="text-sm text-gray-500">
                    <?= mysqli_num_rows($products) ?> products available
                </span>
            </div>
            
            <div class="flex items-center space-x-4">
                <label class="text-sm font-medium text-gray-700">Filter by category:</label>
                <select onchange="window.location.href='shop.php?category='+this.value" 
                        class="border-2 border-gray-200 px-4 py-2 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300">
                    <option value="">🌟 All Categories</option>
                    <option value="vegetables" <?= $category=='vegetables'?'selected':'' ?>>🥕 Vegetables</option>
                    <option value="fruits" <?= $category=='fruits'?'selected':'' ?>>🍎 Fruits</option>
                    <option value="herbs" <?= $category=='herbs'?'selected':'' ?>>🌿 Herbs</option>
                    <option value="dairy" <?= $category=='dairy'?'selected':'' ?>>🥛 Dairy</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Product Grid -->
<div class="max-w-7xl mx-auto px-4 pb-12">
    <?php if(mysqli_num_rows($products) > 0): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <?php while($row = mysqli_fetch_assoc($products)): ?>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover transition-all duration-300 animate-fade-in">
            <!-- Product Image Placeholder -->
            <div class="h-48 bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-image text-4xl text-green-400 mb-2"></i>
                    <p class="text-green-600 text-sm font-medium"><?= ucfirst($row['category']) ?></p>
                </div>
            </div>
            
            <!-- Product Details -->
            <div class="p-6">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="text-lg font-bold text-gray-800 line-clamp-2">
                        <?= htmlspecialchars($row['name']); ?>
                    </h3>
                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                        <?= ucfirst($row['category']); ?>
                    </span>
                </div>
                
                <div class="flex items-center space-x-2 mb-3">
                    <i class="fas fa-user-circle text-green-500"></i>
                    <p class="text-sm text-gray-600">
                        by <span class="font-semibold"><?= htmlspecialchars($row['farmer']); ?></span>
                    </p>
                </div>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-2xl font-bold text-green-600">₹<?= number_format($row['price'], 2); ?></span>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Stock Available</p>
                        <span class="text-sm font-semibold <?= $row['stock'] > 10 ? 'text-green-600' : 'text-orange-500' ?>">
                            <?= $row['stock']; ?> units
                        </span>
                    </div>
                </div>
                
                <!-- Add to Cart Form -->
                <form method="POST" class="space-y-3">
                    <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                    
                    <div class="flex items-center space-x-3">
                        <label class="text-sm font-medium text-gray-700">Qty:</label>
                        <div class="flex items-center border-2 border-gray-200 rounded-lg overflow-hidden">
                            <button type="button" onclick="decrementQuantity(this)" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <input type="number" name="quantity" value="1" min="1" max="<?= $row['stock']; ?>" 
                                   class="w-16 px-2 py-1 text-center border-none focus:ring-0">
                            <button type="button" onclick="incrementQuantity(this)" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" name="add_to_cart" 
                            class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 rounded-lg hover:from-green-700 hover:to-emerald-700 transition-all duration-300 flex items-center justify-center space-x-2 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-cart-plus"></i>
                        <span>Add to Cart</span>
                    </button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <!-- Empty State -->
    <div class="text-center py-16">
        <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
            <i class="fas fa-search text-6xl text-gray-300 mb-6"></i>
            <h3 class="text-xl font-bold text-gray-800 mb-3">No products found</h3>
            <p class="text-gray-600 mb-6">
                No products match your current filter. Try browsing all categories.
            </p>
            <a href="shop.php" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors inline-flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>View All Products</span>
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<?php include('../includes/footer.php') ?>


<script>
// Quantity increment/decrement functions
function incrementQuantity(button) {
    const input = button.previousElementSibling;
    const max = parseInt(input.max);
    if (input.value < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decrementQuantity(button) {
    const input = button.nextElementSibling;
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// Auto-hide success message after 5 seconds
setTimeout(() => {
    const alert = document.querySelector('.animate-slide-up');
    if (alert) {
        alert.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 500);
    }
}, 5000);
</script>

</body>
</html>