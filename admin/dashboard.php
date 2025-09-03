<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers E-commerce Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

</head>
<body>
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <?php include('includes/sidebar.php') ?>

    <main class="main-content">
        <?php include('includes/header.php') ?>

        <div class="content">
            <!-- Dashboard Section -->
            <section id="dashboard" class="page-section active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Total Vendors</div>
                            <div class="stat-icon">
                                <i class="fas fa-store"></i>
                            </div>
                        </div>
                        <div class="stat-value" id="totalVendors">4</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12% from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Products</div>
                            <div class="stat-icon">
                                <i class="fas fa-seedling"></i>
                            </div>
                        </div>
                        <div class="stat-value" id="totalProducts">10</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+8% from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Orders</div>
                            <div class="stat-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                        <div class="stat-value" id="totalOrders">2</div>
                        <div class="stat-change negative">
                            <i class="fas fa-arrow-down"></i>
                            <span>-3% from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Revenue</div>
                            <div class="stat-icon">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                        </div>
                        <div class="stat-value" id="totalRevenue">₹310</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+15% from last month</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Vendors Section -->
           <?php include('Vendors.php') ?>

            <!-- Products Section -->
           <?php include('Products.php') ?>

            <!-- Orders Section -->
           <?php include('Orders.php') ?>

            <!-- Customers Section -->
           <?php include('Customers.php') ?>

            <!-- Analytics Section -->
              <?php include('Analytics.php') ?>
        </div>
    </main>

   <script src="../assets/js/admin.js"></script>
</body>
</html>