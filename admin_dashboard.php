<?php
require_once 'config.php';

if (!isset($_GET['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle shopkeeper deletion
if (isset($_GET['delete_shopkeeper'])) {
    $id = $_GET['delete_shopkeeper'];
    mysqli_query($conn, "DELETE FROM shopkeepers WHERE id = $id");
    header("Location: admin_dashboard.php?admin_logged_in=true");
}

// Handle product deletion
if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];
    
    // Get product photo to delete file
    $photo_sql = "SELECT photo FROM products WHERE id = $id";
    $photo_result = mysqli_query($conn, $photo_sql);
    $photo_row = mysqli_fetch_assoc($photo_result);
    
    if ($photo_row && $photo_row['photo']) {
        $file_path = "uploads/products/" . $photo_row['photo'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: admin_dashboard.php?admin_logged_in=true");
}

// Get counts
$shopkeepers_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM shopkeepers"))['count'];
$farmers_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM farmers"))['count'];
$products_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$orders_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Krishi Bazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --dark-green: #1b5e20;
            --light-green: #4caf50;
            --accent-orange: #ff9800;
            --accent-blue: #2196f3;
            --accent-red: #f44336;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 5px 0 20px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header i {
            font-size: 50px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h4 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: white;
            padding-left: 35px;
        }
        
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left-color: white;
        }
        
        .sidebar-menu a i {
            width: 30px;
            font-size: 1.2rem;
            margin-right: 15px;
        }
        
        .sidebar-menu .badge {
            margin-left: auto;
            background: var(--accent-orange);
            color: white;
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 0.75rem;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s ease;
        }
        
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h2 {
            color: var(--dark-green);
            margin: 0;
            font-weight: 600;
        }
        
        .admin-badge {
            background: var(--light-green);
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-green), var(--light-green));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .stat-icon i {
            font-size: 30px;
            color: white;
        }
        
        .stat-details h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-details p {
            color: #666;
            margin-bottom: 0;
        }
        
        .section-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-header h3 {
            color: #333;
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .btn-custom {
            background: linear-gradient(to right, var(--primary-green), var(--light-green));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.4);
            color: white;
        }
        
        .btn-danger {
            background: var(--accent-red);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            overflow-x: auto;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            color: var(--dark-green);
            font-weight: 600;
            border-bottom-width: 2px;
        }
        
        .product-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .shopkeeper-badge {
            background: var(--accent-blue);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
        }
        
        .location-badge {
            background: var(--light-green);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
        }
        
        .accordion-button {
            background: #f8f9fa;
            color: var(--dark-green);
            font-weight: 600;
        }
        
        .accordion-button:not(.collapsed) {
            background: var(--primary-green);
            color: white;
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: var(--primary-green);
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .product-mini-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .product-mini-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .product-mini-image {
            height: 150px;
            overflow: hidden;
        }
        
        .product-mini-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-mini-details {
            padding: 15px;
        }
        
        .product-mini-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        
        .product-mini-price {
            color: var(--primary-green);
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .product-mini-category {
            font-size: 0.8rem;
            color: #666;
        }
        
        .image-upload-container {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }
        
        .image-upload-container:hover {
            border-color: var(--primary-green);
            background: #f0f9f0;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            margin-top: 10px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                left: -280px;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-leaf"></i>
            <h4>Krishi Bazar</h4>
            <p class="small">Admin Panel</p>
        </div>
        <div class="sidebar-menu">
            <a href="#" onclick="showSection('dashboard')" class="<?php echo (!isset($_GET['section']) || $_GET['section'] == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="#" onclick="showSection('shopkeepers')">
                <i class="fas fa-store"></i> Shopkeepers
                <span class="badge"><?php echo $shopkeepers_count; ?></span>
            </a>
            <a href="#" onclick="showSection('addShopkeeper')">
                <i class="fas fa-user-plus"></i> Add Shopkeeper
            </a>
            <a href="#" onclick="showSection('shopkeeperProducts')">
                <i class="fas fa-boxes"></i> Shopkeeper Products
                <span class="badge"><?php echo $products_count; ?></span>
            </a>
            <a href="#" onclick="showSection('products')">
                <i class="fas fa-box"></i> All Products
            </a>
            <a href="#" onclick="showSection('addProduct')">
                <i class="fas fa-plus-circle"></i> Add Product
            </a>
            <a href="#" onclick="showSection('customers')">
                <i class="fas fa-users"></i> Customers
            </a>
            <a href="#" onclick="showSection('orders')">
                <i class="fas fa-shopping-cart"></i> Orders
                <span class="badge"><?php echo $orders_count; ?></span>
            </a>
            <a href="index.php" style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 20px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h2><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h2>
            <span class="admin-badge"><i class="fas fa-user-shield me-2"></i>Administrator</span>
        </div>

        <!-- Dashboard Section -->
        <div id="dashboard-section" style="display: <?php echo (!isset($_GET['section']) || $_GET['section'] == 'dashboard') ? 'block' : 'none'; ?>;">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $shopkeepers_count; ?></h3>
                        <p>Total Shopkeepers</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $farmers_count; ?></h3>
                        <p>Total Farmers</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $products_count; ?></h3>
                        <p>Total Products</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $orders_count; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="section-card">
                <div class="section-header">
                    <h3>Recent Orders</h3>
                    <a href="#" onclick="showSection('orders')" class="btn-custom">View All</a>
                </div>
                <?php
                $recent_orders = mysqli_query($conn, "SELECT o.*, f.name as farmer_name, p.name as product_name 
                                                      FROM orders o 
                                                      JOIN farmers f ON o.farmer_id = f.id 
                                                      JOIN products p ON o.product_id = p.id 
                                                      ORDER BY o.order_date DESC LIMIT 5");
                if(mysqli_num_rows($recent_orders) > 0):
                ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Farmer</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['farmer_name']; ?></td>
                                <td><?php echo $order['product_name']; ?></td>
                                <td>₹<?php echo $order['total_price']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $order['status'] == 'pending' ? 'warning' : ($order['status'] == 'approved' ? 'success' : 'danger'); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d-m-Y', strtotime($order['order_date'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted text-center py-4">No orders yet</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Shopkeepers Section -->
        <div id="shopkeepers-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3>Manage Shopkeepers</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Shop Name</th>
                                <th>Owner</th>
                                <th>Username</th>
                                <th>Mobile</th>
                                <th>Location</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $shopkeepers = mysqli_query($conn, "SELECT s.*, 
                                                                (SELECT COUNT(*) FROM products WHERE shopkeeper_location = s.location) as product_count 
                                                                FROM shopkeepers s");
                            while ($shop = mysqli_fetch_assoc($shopkeepers)):
                            ?>
                            <tr>
                                <td><?php echo $shop['id']; ?></td>
                                <td><strong><?php echo $shop['shop_name']; ?></strong></td>
                                <td><?php echo $shop['name']; ?></td>
                                <td><?php echo $shop['username']; ?></td>
                                <td><?php echo $shop['mobile']; ?></td>
                                <td><span class="location-badge"><?php echo ucfirst($shop['location']); ?></span></td>
                                <td><span class="badge bg-info"><?php echo $shop['product_count']; ?> products</span></td>
                                <td>
                                    <a href="?delete_shopkeeper=<?php echo $shop['id']; ?>&admin_logged_in=true" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this shopkeeper?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Shopkeeper Section -->
        <div id="addShopkeeper-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3>Add New Shopkeeper</h3>
                </div>
                <form action="add_shopkeeper.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" class="form-control" name="mobile" pattern="[0-9]{10}" maxlength="10" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" name="date_of_birth" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aadhar Card Number</label>
                            <input type="text" class="form-control" name="aadhar_card" pattern="[0-9]{12}" maxlength="12" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Shop Name</label>
                            <input type="text" class="form-control" name="shop_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">GST Number</label>
                            <input type="text" class="form-control" name="gst_number" pattern="[0-9]{10}" maxlength="10" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pin Code</label>
                            <input type="text" class="form-control" name="pin_code" pattern="[0-9]{6}" maxlength="6" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location</label>
                            <select class="form-select" name="location" required>
                                <option value="">Select Location</option>
                                <option value="rahata">Rahata</option>
                                <option value="shrirampur">Shrirampur</option>
                                <option value="kopargaon">Kopargaon</option>
                                <option value="rahuri">Rahuri</option>
                                <option value="sangamner">Sangamner</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2" required></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Shop Address</label>
                            <textarea class="form-control" name="shop_address" rows="2" required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn-custom">Add Shopkeeper</button>
                </form>
            </div>
        </div>

        <!-- NEW: Shopkeeper Products Section -->
        <div id="shopkeeperProducts-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-boxes me-2"></i>Products by Shopkeeper</h3>
                </div>
                
                <?php
                // Get all shopkeepers with their product counts
                $shopkeepers_with_products = mysqli_query($conn, "SELECT s.*, 
                                                                  (SELECT COUNT(*) FROM products WHERE shopkeeper_location = s.location) as product_count 
                                                                  FROM shopkeepers s 
                                                                  ORDER BY s.location");
                
                if(mysqli_num_rows($shopkeepers_with_products) > 0):
                ?>
                <div class="accordion" id="shopkeeperProductsAccordion">
                    <?php 
                    $counter = 0;
                    while($shop = mysqli_fetch_assoc($shopkeepers_with_products)): 
                        $counter++;
                        $products = mysqli_query($conn, "SELECT p.*, c.name as category_name 
                                                        FROM products p 
                                                        JOIN categories c ON p.category_id = c.id 
                                                        WHERE p.shopkeeper_location = '" . $shop['location'] . "'
                                                        ORDER BY p.created_at DESC");
                    ?>
                    <div class="accordion-item mb-3 border-0">
                        <h2 class="accordion-header" id="heading<?php echo $counter; ?>">
                            <button class="accordion-button <?php echo $counter > 1 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $counter; ?>">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-store me-2" style="color: var(--primary-green);"></i>
                                        <strong><?php echo $shop['shop_name']; ?></strong>
                                        <span class="badge bg-secondary ms-2"><?php echo ucfirst($shop['location']); ?></span>
                                    </div>
                                    <div>
                                        <span class="badge bg-primary me-3"><?php echo $shop['product_count']; ?> Products</span>
                                        <small class="text-muted">Owner: <?php echo $shop['name']; ?></small>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $counter; ?>" class="accordion-collapse collapse <?php echo $counter == 1 ? 'show' : ''; ?>" data-bs-parent="#shopkeeperProductsAccordion">
                            <div class="accordion-body">
                                <?php if(mysqli_num_rows($products) > 0): ?>
                                    <div class="product-grid">
                                        <?php while($product = mysqli_fetch_assoc($products)): ?>
                                        <div class="product-mini-card">
                                            <div class="product-mini-image">
                                                <?php if($product['photo']): ?>
                                                    <?php if(file_exists("uploads/products/" . $product['photo'])): ?>
                                                        <img src="uploads/products/<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                                                    <?php elseif(strpos($product['photo'], 'http') === 0): ?>
                                                        <img src="<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                                                    <?php else: ?>
                                                        <div style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-image fa-2x text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <div style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-image fa-2x text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-mini-details">
                                                <div class="product-mini-title"><?php echo $product['name']; ?></div>
                                                <div class="product-mini-price">₹<?php echo number_format($product['price'], 2); ?></div>
                                                <div class="product-mini-category">
                                                    <span class="badge bg-light text-dark"><?php echo $product['category_name']; ?></span>
                                                </div>
                                                <div class="mt-2">
                                                    <a href="?delete_product=<?php echo $product['id']; ?>&admin_logged_in=true" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted text-center py-4">No products added by this shopkeeper yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-store fa-4x text-muted mb-3"></i>
                    <h5>No Shopkeepers Found</h5>
                    <p class="text-muted">Add shopkeepers to see their products</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Products Section -->
        <div id="products-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3>All Products</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Shop Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $all_products = mysqli_query($conn, "SELECT p.*, c.name as category_name 
                                                                 FROM products p 
                                                                 JOIN categories c ON p.category_id = c.id 
                                                                 ORDER BY p.created_at DESC");
                            while ($product = mysqli_fetch_assoc($all_products)):
                            ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <?php if($product['photo'] && file_exists("uploads/products/" . $product['photo'])): ?>
                                        <img src="uploads/products/<?php echo $product['photo']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                    <?php elseif(strpos($product['photo'], 'http') === 0): ?>
                                        <img src="<?php echo $product['photo']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                    <?php else: ?>
                                        <div style="width:50px; height:50px; background:#f0f0f0; border-radius:5px; display:flex; align-items:center; justify-content:center;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo $product['name']; ?></strong></td>
                                <td><span class="badge bg-info"><?php echo $product['category_name']; ?></span></td>
                                <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                <td><span class="location-badge"><?php echo ucfirst($product['shopkeeper_location']); ?></span></td>
                                <td>
                                    <a href="?delete_product=<?php echo $product['id']; ?>&admin_logged_in=true" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Product Section -->
        <div id="addProduct-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3>Add New Product</h3>
                </div>
                <form action="add_product.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php
                                $categories = mysqli_query($conn, "SELECT * FROM categories");
                                while ($cat = mysqli_fetch_assoc($categories)):
                                ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₹)</label>
                            <input type="number" step="0.01" class="form-control" name="price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Shop Location</label>
                            <select class="form-select" name="shopkeeper_location" required>
                                <option value="">Select Location</option>
                                <option value="rahata">Rahata</option>
                                <option value="shrirampur">Shrirampur</option>
                                <option value="kopargaon">Kopargaon</option>
                                <option value="rahuri">Rahuri</option>
                                <option value="sangamner">Sangamner</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <div class="image-upload-container" onclick="document.getElementById('product_image').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div class="upload-text">
                                <strong>Click to browse</strong> or drag and drop
                            </div>
                            <p class="text-muted small mb-0">PNG, JPG, GIF, WEBP (Max 5MB)</p>
                            <input type="file" class="d-none" name="product_image" id="product_image" accept="image/*" required onchange="previewImage(this)">
                        </div>
                        <div id="imagePreviewRow" style="display: none;" class="mt-3 text-center">
                            <img id="imagePreview" src="#" alt="Preview" class="preview-image">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" name="add_product" class="btn-custom">
                        <i class="fas fa-plus-circle me-2"></i>Add Product
                    </button>
                </form>
            </div>
        </div>

        <!-- Customers Section -->
        <div id="customers-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3>Customers by Location</h3>
                </div>
                
                <?php
                $locations = ['rahata', 'shrirampur', 'kopargaon', 'rahuri', 'sangamner'];
                foreach($locations as $location):
                    $farmers = mysqli_query($conn, "SELECT * FROM farmers WHERE location = '$location'");
                ?>
                <div class="mb-4">
                    <h5 class="mb-3" style="color: var(--primary-green);">
                        <i class="fas fa-map-marker-alt me-2"></i><?php echo ucfirst($location); ?>
                        <span class="badge bg-secondary ms-2"><?php echo mysqli_num_rows($farmers); ?> farmers</span>
                    </h5>
                    <?php if(mysqli_num_rows($farmers) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Village</th>
                                    <th>Orders</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($farmer = mysqli_fetch_assoc($farmers)): 
                                    $order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE farmer_id = " . $farmer['id']))['count'];
                                ?>
                                <tr>
                                    <td><?php echo $farmer['id']; ?></td>
                                    <td><?php echo $farmer['name']; ?></td>
                                    <td><?php echo $farmer['mobile']; ?></td>
                                    <td><?php echo $farmer['village']; ?></td>
                                    <td><span class="badge bg-info"><?php echo $order_count; ?> orders</span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">No farmers in this location yet.</p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Orders Section -->
        <div id="orders-section" style="display: none;">
            <div class="section-card">
                <div class="section-header">
                    <h3>All Orders</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Farmer</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Location</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = mysqli_query($conn, "SELECT o.*, f.name as farmer_name, f.mobile, p.name as product_name, p.shopkeeper_location 
                                                          FROM orders o 
                                                          JOIN farmers f ON o.farmer_id = f.id 
                                                          JOIN products p ON o.product_id = p.id 
                                                          ORDER BY o.order_date DESC");
                            while ($order = mysqli_fetch_assoc($orders)):
                            ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['farmer_name']; ?></td>
                                <td><?php echo $order['product_name']; ?></td>
                                <td><?php echo $order['quantity']; ?></td>
                                <td>₹<?php echo number_format($order['total_price'], 2); ?></td>
                                <td><span class="badge bg-secondary"><?php echo ucfirst($order['shopkeeper_location']); ?></span></td>
                                <td><?php echo date('d-m-Y', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $order['status'] == 'pending' ? 'warning' : ($order['status'] == 'approved' ? 'success' : 'danger'); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(section) {
            // Hide all sections
            document.getElementById('dashboard-section').style.display = 'none';
            document.getElementById('shopkeepers-section').style.display = 'none';
            document.getElementById('addShopkeeper-section').style.display = 'none';
            document.getElementById('shopkeeperProducts-section').style.display = 'none';
            document.getElementById('products-section').style.display = 'none';
            document.getElementById('addProduct-section').style.display = 'none';
            document.getElementById('customers-section').style.display = 'none';
            document.getElementById('orders-section').style.display = 'none';
            
            // Show selected section
            document.getElementById(section + '-section').style.display = 'block';
            
            // Update active class in sidebar
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.classList.remove('active');
            });
            
            // Find and activate the clicked link
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                if(link.getAttribute('onclick') && link.getAttribute('onclick').includes(section)) {
                    link.classList.add('active');
                }
            });
        }

        function previewImage(input) {
            const previewRow = document.getElementById('imagePreviewRow');
            const preview = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewRow.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Check URL for section parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const section = urlParams.get('section');
            if (section) {
                showSection(section);
            }
        });
    </script>
</body>
</html>