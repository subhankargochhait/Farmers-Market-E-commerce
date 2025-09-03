<?php
session_start();
include("config/db.php");

// =====================
// Remove Item
// =====================
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header("Location: cart.php?removed=1");
    exit;
}

// =====================
// Update Quantity
// =====================
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart.php?updated=1");
    exit;
}

// =====================
// Clear Cart
// =====================
if (isset($_GET['clear_cart'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php?cleared=1");
    exit;
}

// =====================
// Fetch Cart Products
// =====================
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = mysqli_query($con, "SELECT p.*, v.name as farmer FROM products p LEFT JOIN vendors v ON p.vendor_id = v.id WHERE p.id IN ($ids)");

    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$delivery_fee = $total > 500 ? 0 : 50;
$tax = $total * 0.05; // 5% tax
$final_total = $total + $delivery_fee + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Farmers Market</title>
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
                        'bounce-subtle': 'bounceSubtle 0.6s ease-in-out',
                        'scale-in': 'scaleIn 0.3s ease-out'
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
        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .gradient-bg {
            background: linear-gradient(135deg, #15803d 0%, #22c55e 100%);
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-50 font-sans min-h-screen">

<!-- Header -->
<header class="gradient-bg text-white shadow-2xl sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo Section -->
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-full">
                    <i class="fas fa-seedling text-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">Farmers Market</h1>
                    <p class="text-green-100 text-sm">Fresh • Local • Organic</p>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex items-center space-x-6">
                <a href="shop.php" class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-all duration-300">
                    <i class="fas fa-store"></i>
                    <span>Shop</span>
                </a>
                <a href="cart.php" class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-white/20 border-2 border-white/30 relative">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                    <?php if($cart_count > 0): ?>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center animate-bounce-subtle">
                        <?= $cart_count ?>
                    </span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </div>
</header>

<!-- Success/Info Alerts -->
<?php if (isset($_GET['removed'])): ?>
<div class="max-w-7xl mx-auto px-4 mt-6 animate-slide-up">
    <div class="bg-gradient-to-r from-red-100 to-pink-100 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-lg shadow-md flex items-center space-x-3">
        <div class="bg-red-500 text-white rounded-full p-1">
            <i class="fas fa-trash text-sm"></i>
        </div>
        <div>
            <p class="font-semibold">Item Removed</p>
            <p class="text-sm">Product has been removed from your cart</p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-600 hover:text-red-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php elseif (isset($_GET['updated'])): ?>
<div class="max-w-7xl mx-auto px-4 mt-6 animate-slide-up">
    <div class="bg-gradient-to-r from-blue-100 to-indigo-100 border-l-4 border-blue-500 text-blue-800 px-6 py-4 rounded-lg shadow-md flex items-center space-x-3">
        <div class="bg-blue-500 text-white rounded-full p-1">
            <i class="fas fa-sync-alt text-sm"></i>
        </div>
        <div>
            <p class="font-semibold">Cart Updated</p>
            <p class="text-sm">Your cart has been successfully updated</p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-blue-600 hover:text-blue-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php elseif (isset($_GET['cleared'])): ?>
<div class="max-w-7xl mx-auto px-4 mt-6 animate-slide-up">
    <div class="bg-gradient-to-r from-gray-100 to-slate-100 border-l-4 border-gray-500 text-gray-800 px-6 py-4 rounded-lg shadow-md flex items-center space-x-3">
        <div class="bg-gray-500 text-white rounded-full p-1">
            <i class="fas fa-broom text-sm"></i>
        </div>
        <div>
            <p class="font-semibold">Cart Cleared</p>
            <p class="text-sm">All items have been removed from your cart</p>
        </div>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-gray-600 hover:text-gray-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-4xl font-bold text-gray-800 mb-2">Shopping Cart</h2>
            <p class="text-gray-600">Review your items and proceed to checkout</p>
        </div>
        <div class="text-right">
            <p class="text-lg font-semibold text-gray-700"><?= count($cart_items) ?> Items</p>
            <p class="text-sm text-gray-500">Total: ₹<?= number_format($total, 2) ?></p>
        </div>
    </div>
</div>

<!-- Cart Content -->
<div class="max-w-7xl mx-auto px-4 pb-12">
    <?php if (!empty($cart_items)): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Cart Header -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-800">Cart Items</h3>
                        <button onclick="confirmClearCart()" class="text-red-500 hover:text-red-700 flex items-center space-x-2 text-sm">
                            <i class="fas fa-broom"></i>
                            <span>Clear All</span>
                        </button>
                    </div>
                </div>

                <!-- Cart Items List -->
                <form method="POST" id="cartForm">
                    <div class="divide-y divide-gray-100">
                        <?php foreach ($cart_items as $index => $item): ?>
                        <div class="p-6 hover:bg-gray-50 transition-colors duration-200 animate-fade-in" style="animation-delay: <?= $index * 0.1 ?>s">
                            <div class="flex items-center space-x-4">
                                <!-- Product Image Placeholder -->
                                <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-leaf text-2xl text-green-500"></i>
                                </div>

                                <!-- Product Details -->
                                <div class="flex-grow">
                                    <h4 class="text-lg font-semibold text-gray-800 mb-1">
                                        <?= htmlspecialchars($item['name']); ?>
                                    </h4>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600 mb-2">
                                        <span class="flex items-center space-x-1">
                                            <i class="fas fa-user-circle text-green-500"></i>
                                            <span>by <?= htmlspecialchars($item['farmer']); ?></span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <i class="fas fa-tag text-blue-500"></i>
                                            <span><?= ucfirst($item['category']); ?></span>
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xl font-bold text-green-600">
                                            ₹<?= number_format($item['price'], 2); ?>
                                        </span>
                                        <span class="text-lg font-semibold text-gray-800">
                                            ₹<?= number_format($item['subtotal'], 2); ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="flex flex-col items-center space-y-3">
                                    <div class="flex items-center border-2 border-gray-200 rounded-lg overflow-hidden">
                                        <button type="button" onclick="decrementQuantity(this)" 
                                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>
                                        <input type="number" name="qty[<?= $item['id']; ?>]" 
                                               value="<?= $item['quantity']; ?>" min="1" max="<?= $item['stock']; ?>"
                                               class="w-16 px-2 py-2 text-center border-none focus:ring-0 bg-white"
                                               onchange="updateSubtotal(this, <?= $item['price']; ?>)">
                                        <button type="button" onclick="incrementQuantity(this, <?= $item['stock']; ?>)" 
                                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Remove Button -->
                                    <button type="button" onclick="confirmRemove(<?= $item['id']; ?>, '<?= addslashes($item['name']); ?>')" 
                                            class="text-red-500 hover:text-red-700 flex items-center space-x-1 text-sm transition-colors">
                                        <i class="fas fa-trash"></i>
                                        <span>Remove</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Update Cart Button -->
                    <div class="p-6 bg-gray-50 border-t">
                        <button type="submit" name="update_cart" 
                                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center space-x-2 font-semibold shadow-lg">
                            <i class="fas fa-sync-alt"></i>
                            <span>Update Cart</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden sticky top-24 animate-scale-in">
                <!-- Summary Header -->
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-6 py-4 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-receipt"></i>
                        <span>Order Summary</span>
                    </h3>
                </div>

                <!-- Summary Details -->
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center text-gray-700">
                        <span>Subtotal (<?= count($cart_items) ?> items)</span>
                        <span class="font-semibold">₹<?= number_format($total, 2) ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center text-gray-700">
                        <span class="flex items-center space-x-1">
                            <span>Delivery Fee</span>
                            <?php if($total > 500): ?>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">FREE</span>
                            <?php endif; ?>
                        </span>
                        <span class="font-semibold <?= $delivery_fee == 0 ? 'text-green-600 line-through' : '' ?>">
                            ₹<?= number_format($delivery_fee, 2) ?>
                        </span>
                    </div>
                    
                    <div class="flex justify-between items-center text-gray-700">
                        <span>Tax (5%)</span>
                        <span class="font-semibold">₹<?= number_format($tax, 2) ?></span>
                    </div>
                    
                    <?php if($total <= 500): ?>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <p class="text-yellow-800 text-sm">
                            <i class="fas fa-info-circle mr-1"></i>
                            Add ₹<?= number_format(500 - $total, 2) ?> more for free delivery!
                        </p>
                    </div>
                    <?php endif; ?>
                    
                    <hr class="border-gray-200">
                    
                    <div class="flex justify-between items-center text-lg font-bold text-gray-800">
                        <span>Total Amount</span>
                        <span class="text-green-600">₹<?= number_format($final_total, 2) ?></span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="p-6 bg-gray-50 space-y-3">
                    <a href="checkout.php" 
                       class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-4 rounded-lg hover:from-green-700 hover:to-emerald-700 transition-all duration-300 flex items-center justify-center space-x-2 font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-credit-card"></i>
                        <span>Proceed to Checkout</span>
                    </a>
                    
                    <a href="shop.php" 
                       class="w-full border-2 border-gray-300 text-gray-700 py-3 rounded-lg hover:border-green-500 hover:text-green-600 transition-all duration-300 flex items-center justify-center space-x-2 font-semibold">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Continue Shopping</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- Empty Cart State -->
    <div class="text-center py-16 animate-fade-in">
        <div class="bg-white rounded-2xl shadow-lg p-16 max-w-md mx-auto">
            <div class="mb-6">
                <i class="fas fa-shopping-cart text-8xl text-gray-300 mb-4"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Your Cart is Empty</h3>
            <p class="text-gray-600 mb-8">
                Looks like you haven't added any items to your cart yet. 
                Explore our fresh produce and start shopping!
            </p>
            <a href="shop.php" 
               class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-8 py-4 rounded-lg hover:from-green-700 hover:to-emerald-700 transition-all duration-300 inline-flex items-center space-x-2 font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105">
                <i class="fas fa-store"></i>
                <span>Start Shopping</span>
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="gradient-bg text-white py-8 mt-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="flex items-center justify-center space-x-3 mb-4">
            <i class="fas fa-seedling text-2xl"></i>
            <h4 class="text-xl font-bold">Farmers Market</h4>
        </div>
        <p class="text-green-100">Supporting local farmers and bringing fresh produce to your table</p>
    </div>
</footer>

<script>
// Quantity control functions
function incrementQuantity(button, maxStock) {
    const input = button.previousElementSibling;
    const currentValue = parseInt(input.value);
    if (currentValue < maxStock) {
        input.value = currentValue + 1;
        input.onchange();
    }
}

function decrementQuantity(button) {
    const input = button.nextElementSibling;
    const currentValue = parseInt(input.value);
    if (currentValue > 1) {
        input.value = currentValue - 1;
        input.onchange();
    }
}

// Update subtotal when quantity changes
function updateSubtotal(input, price) {
    const quantity = parseInt(input.value);
    const subtotal = price * quantity;
    const subtotalElement = input.closest('.p-6').querySelector('.text-lg.font-semibold.text-gray-800');
    subtotalElement.textContent = '₹' + subtotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

// Confirmation dialogs
function confirmRemove(itemId, itemName) {
    if (confirm(`Are you sure you want to remove "${itemName}" from your cart?`)) {
        window.location.href = `cart.php?remove=${itemId}`;
    }
}

function confirmClearCart() {
    if (confirm('Are you sure you want to clear all items from your cart? This action cannot be undone.')) {
        window.location.href = 'cart.php?clear_cart=1';
    }
}

// Auto-hide alerts after 5 seconds
setTimeout(() => {
    const alerts = document.querySelectorAll('.animate-slide-up');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);

// Add loading state to form submission
document.getElementById('cartForm')?.addEventListener('submit', function(e) {
    const button = this.querySelector('button[name="update_cart"]');
    const originalContent = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Updating...</span>';
    button.disabled = true;
    
    // Re-enable after 3 seconds (in case of slow response)
    setTimeout(() => {
        button.innerHTML = originalContent;
        button.disabled = false;
    }, 3000);
});
</script>

</body>
</html>