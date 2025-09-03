<?php
session_start();
include("config/db.php");

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// =====================
// Process Order
// =====================
if (isset($_POST['place_order'])) {
    $customer_name = mysqli_real_escape_string($con, $_POST['customer_name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $postal_code = mysqli_real_escape_string($con, $_POST['postal_code']);
    $payment_method = mysqli_real_escape_string($con, $_POST['payment_method']);
    $special_instructions = mysqli_real_escape_string($con, $_POST['special_instructions']);
    
    // Calculate totals
    $cart_items = [];
    $subtotal = 0;
    
    if (!empty($_SESSION['cart'])) {
        $ids = implode(",", array_keys($_SESSION['cart']));
        $result = mysqli_query($con, "SELECT * FROM products WHERE id IN ($ids)");
        
        while ($row = mysqli_fetch_assoc($result)) {
            $row['quantity'] = $_SESSION['cart'][$row['id']];
            $row['subtotal'] = $row['price'] * $row['quantity'];
            $subtotal += $row['subtotal'];
            $cart_items[] = $row;
        }
    }
    
    $delivery_fee = $subtotal > 500 ? 0 : 50;
    $tax = $subtotal * 0.05;
    $total_amount = $subtotal + $delivery_fee + $tax;
    
    // Insert order
    $order_number = 'FM' . date('Ymd') . rand(1000, 9999);
    
    $order_query = "INSERT INTO orders (order_number, customer_name, email, phone, address, city, postal_code, payment_method, special_instructions, subtotal, delivery_fee, tax, total_amount, status, created_at) 
                    VALUES ('$order_number', '$customer_name', '$email', '$phone', '$address', '$city', '$postal_code', '$payment_method', '$special_instructions', '$subtotal', '$delivery_fee', '$tax', '$total_amount', 'pending', NOW())";
    
    if (mysqli_query($con, $order_query)) {
        $order_id = mysqli_insert_id($con);
        
        // Insert order items
        foreach ($cart_items as $item) {
            $item_query = "INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) 
                          VALUES ('$order_id', '{$item['id']}', '{$item['name']}', '{$item['price']}', '{$item['quantity']}', '{$item['subtotal']}')";
            mysqli_query($con, $item_query);
            
            // Update stock
            $new_stock = $item['stock'] - $item['quantity'];
            mysqli_query($con, "UPDATE products SET stock = '$new_stock' WHERE id = '{$item['id']}'");
        }
        
        // Clear cart
        $_SESSION['cart'] = [];
        
        // Redirect to success page
        header("Location: order-success.php?order=$order_number");
        exit;
    } else {
        $error = "There was an error processing your order. Please try again.";
    }
}

// =====================
// Fetch Cart Data
// =====================
$cart_items = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = mysqli_query($con, "SELECT p.*, v.name as farmer FROM products p LEFT JOIN vendors v ON p.vendor_id = v.id WHERE p.id IN ($ids)");

    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $subtotal += $row['subtotal'];
        $cart_items[] = $row;
    }
}

$delivery_fee = $subtotal > 500 ? 0 : 50;
$tax = $subtotal * 0.05;
$total_amount = $subtotal + $delivery_fee + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Farmers Market</title>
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
                        'pulse-slow': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite'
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
        .gradient-bg {
            background: linear-gradient(135deg, #15803d 0%, #22c55e 100%);
        }
        .form-input:focus {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px -3px rgba(34, 197, 94, 0.1), 0 4px 6px -2px rgba(34, 197, 94, 0.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-50 font-sans min-h-screen">

<!-- Header -->
<header class="gradient-bg text-white shadow-2xl">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-full">
                    <i class="fas fa-seedling text-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">Farmers Market</h1>
                    <p class="text-green-100 text-sm">Fresh • Local • Organic</p>
                </div>
            </div>
            
            <!-- Checkout Steps -->
            <div class="hidden md:flex items-center space-x-4 text-sm">
                <div class="flex items-center space-x-2 text-white/60">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                </div>
                <i class="fas fa-chevron-right text-white/40"></i>
                <div class="flex items-center space-x-2 bg-white/20 px-3 py-1 rounded-full">
                    <i class="fas fa-credit-card"></i>
                    <span>Checkout</span>
                </div>
                <i class="fas fa-chevron-right text-white/40"></i>
                <div class="flex items-center space-x-2 text-white/60">
                    <i class="fas fa-check-circle"></i>
                    <span>Complete</span>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Error Alert -->
<?php if (isset($error)): ?>
<div class="max-w-7xl mx-auto px-4 mt-6 animate-slide-up">
    <div class="bg-gradient-to-r from-red-100 to-pink-100 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-lg shadow-md">
        <div class="flex items-center space-x-3">
            <i class="fas fa-exclamation-triangle text-red-500"></i>
            <div>
                <p class="font-semibold">Order Error</p>
                <p class="text-sm"><?= $error ?></p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="text-center">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Complete Your Order</h2>
        <p class="text-gray-600 text-lg">Almost there! Fill in your details to complete your purchase</p>
    </div>
</div>

<!-- Checkout Content -->
<div class="max-w-7xl mx-auto px-4 pb-12">
    <form method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8" id="checkoutForm">
        <!-- Customer Information & Payment -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Customer Information -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 px-6 py-4 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-user"></i>
                        <span>Customer Information</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user mr-1 text-blue-500"></i>
                                Full Name *
                            </label>
                            <input type="text" name="customer_name" required 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input"
                                   placeholder="Enter your full name">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-envelope mr-1 text-blue-500"></i>
                                Email Address *
                            </label>
                            <input type="email" name="email" required 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input"
                                   placeholder="your.email@example.com">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone mr-1 text-blue-500"></i>
                            Phone Number *
                        </label>
                        <input type="tel" name="phone" required 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input"
                               placeholder="+91 98765 43210">
                    </div>
                </div>
            </div>

            <!-- Delivery Address -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.1s">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-6 py-4 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Delivery Address</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-home mr-1 text-purple-500"></i>
                            Street Address *
                        </label>
                        <textarea name="address" required rows="3"
                                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input resize-none"
                                  placeholder="Enter your complete address"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-city mr-1 text-purple-500"></i>
                                City *
                            </label>
                            <input type="text" name="city" required 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input"
                                   placeholder="Enter your city">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-mail-bulk mr-1 text-purple-500"></i>
                                Postal Code *
                            </label>
                            <input type="text" name="postal_code" required 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input"
                                   placeholder="123456">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.2s">
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-6 py-4 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-credit-card"></i>
                        <span>Payment Method</span>
                    </h3>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" checked 
                                   class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-green-500 peer-checked:bg-green-50 transition-all duration-300 hover:border-green-300">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                                    <div>
                                        <h4 class="font-semibold text-gray-800">Cash on Delivery</h4>
                                        <p class="text-sm text-gray-600">Pay when you receive your order</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                        
                        <label class="relative cursor-pointer">
                            <input type="radio" name="payment_method" value="online" 
                                   class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-green-500 peer-checked:bg-green-50 transition-all duration-300 hover:border-green-300">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-mobile-alt text-2xl text-blue-600"></i>
                                    <div>
                                        <h4 class="font-semibold text-gray-800">Online Payment</h4>
                                        <p class="text-sm text-gray-600">UPI, Cards, Net Banking</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Special Instructions -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in" style="animation-delay: 0.3s">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-sticky-note"></i>
                        <span>Special Instructions</span>
                    </h3>
                </div>
                
                <div class="p-6">
                    <textarea name="special_instructions" rows="4"
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 form-input resize-none"
                              placeholder="Any special delivery instructions, preferred time, etc. (Optional)"></textarea>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden sticky top-8 animate-fade-in" style="animation-delay: 0.4s">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4 text-white">
                    <h3 class="text-xl font-bold flex items-center space-x-2">
                        <i class="fas fa-receipt"></i>
                        <span>Order Summary</span>
                    </h3>
                </div>

                <!-- Order Items -->
                <div class="p-6 space-y-4 max-h-64 overflow-y-auto">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="flex items-center space-x-3 py-2 border-b border-gray-100 last:border-b-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-leaf text-green-500"></i>
                        </div>
                        <div class="flex-grow min-w-0">
                            <h4 class="font-semibold text-gray-800 text-sm truncate"><?= htmlspecialchars($item['name']) ?></h4>
                            <p class="text-xs text-gray-600">by <?= htmlspecialchars($item['farmer']) ?></p>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-sm text-gray-600">Qty: <?= $item['quantity'] ?></span>
                                <span class="font-semibold text-green-600">₹<?= number_format($item['subtotal'], 2) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Price Breakdown -->
                <div class="p-6 border-t bg-gray-50 space-y-3">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal (<?= count($cart_items) ?> items)</span>
                        <span class="font-semibold">₹<?= number_format($subtotal, 2) ?></span>
                    </div>
                    
                    <div class="flex justify-between text-gray-700">
                        <span class="flex items-center space-x-1">
                            <span>Delivery Fee</span>
                            <?php if($delivery_fee == 0): ?>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">FREE</span>
                            <?php endif; ?>
                        </span>
                        <span class="font-semibold <?= $delivery_fee == 0 ? 'text-green-600 line-through' : '' ?>">
                            ₹<?= number_format($delivery_fee, 2) ?>
                        </span>
                    </div>
                    
                    <div class="flex justify-between text-gray-700">
                        <span>Tax (5%)</span>
                        <span class="font-semibold">₹<?= number_format($tax, 2) ?></span>
                    </div>
                    
                    <hr class="border-gray-300">
                    
                    <div class="flex justify-between text-xl font-bold text-gray-800">
                        <span>Total</span>
                        <span class="text-green-600">₹<?= number_format($total_amount, 2) ?></span>
                    </div>
                </div>

                <!-- Place Order Button -->
                <div class="p-6 bg-gradient-to-r from-green-600 to-emerald-600">
                    <button type="submit" name="place_order" 
                            class="w-full bg-white text-green-600 py-4 rounded-lg hover:bg-gray-50 transition-all duration-300 flex items-center justify-center space-x-2 font-bold text-lg shadow-lg hover:shadow-xl transform hover:scale-105"
                            id="placeOrderBtn">
                        <i class="fas fa-check-circle"></i>
                        <span>Place Order</span>
                    </button>
                </div>
                
                <!-- Back to Cart -->
                <div class="p-4 text-center border-t">
                    <a href="cart.php" class="text-gray-600 hover:text-green-600 transition-colors inline-flex items-center space-x-2 text-sm">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Cart</span>
                    </a>
                </div>
            </div>
        </div>
    </form>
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
// Form validation and submission
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const button = document.getElementById('placeOrderBtn');
    const originalContent = button.innerHTML;
    
    // Add loading state
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Processing Order...</span>';
    button.disabled = true;
    
    // Validate required fields
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('border-red-500');
            isValid = false;
        } else {
            field.classList.remove('border-red-500');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        button.innerHTML = originalContent;
        button.disabled = false;
        
        // Show error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'max-w-7xl mx-auto px-4 mt-4 animate-slide-up';
        errorDiv.innerHTML = `
            <div class="bg-gradient-to-r from-red-100 to-pink-100 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-lg shadow-md">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-exclamation-triangle text-red-500"></i>
                    <div>
                        <p class="font-semibold">Please fill in all required fields</p>
                        <p class="text-sm">All fields marked with * are required</p>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertBefore(errorDiv, document.body.firstChild);
        
        // Auto-remove error after 5 seconds
        setTimeout(() => {
            errorDiv.remove();
        }, 5000);
        
        // Scroll to first error field
        const firstError = this.querySelector('.border-red-500');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    }
});

// Phone number formatting
document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 10) {
        value = value.substring(0, 10);
    }
    e.target.value = value;
});

// Postal code validation
document.querySelector('input[name="postal_code"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 6) {
        value = value.substring(0, 6);
    }
    e.target.value = value;
});

// Form field animations
document.querySelectorAll('.form-input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('animate-pulse-slow');
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.classList.remove('animate-pulse-slow');
    });
});
</script>

</body>
</html>