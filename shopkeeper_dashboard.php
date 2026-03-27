<?php
require_once 'config.php';

if (!isset($_GET['shopkeeper_id'])) {
    header("Location: shopkeeper_login.php");
    exit();
}

$shopkeeper_id = $_GET['shopkeeper_id'];

// Get shopkeeper details
$shopkeeper_sql = "SELECT * FROM shopkeepers WHERE id = $shopkeeper_id";
$shopkeeper_result = mysqli_query($conn, $shopkeeper_sql);
$shopkeeper = mysqli_fetch_assoc($shopkeeper_result);

// Handle product addition with file upload
if (isset($_POST['add_product'])) {
    $name = sanitize($_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = sanitize($_POST['description']);
    $shopkeeper_location = $shopkeeper['location'];
    
    // Handle file upload
    $target_dir = "uploads/products/";
    $photo_path = "";
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES["product_image"]["type"];
        $file_size = $_FILES["product_image"]["size"];
        
        // Validate file type
        if (in_array($file_type, $allowed_types)) {
            // Validate file size (max 5MB)
            if ($file_size <= 5 * 1024 * 1024) {
                // Generate unique filename
                $extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
                $filename = time() . '_' . uniqid() . '.' . $extension;
                $target_file = $target_dir . $filename;
                
                // Upload file
                if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                    $photo_path = $filename;
                } else {
                    $error = "Error uploading file. Please try again.";
                }
            } else {
                $error = "File size too large. Maximum size is 5MB.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.";
        }
    } else {
        $error = "Please select an image file.";
    }
    
    if (!isset($error) && $photo_path) {
        // Insert into database with shopkeeper location
        $sql = "INSERT INTO products (category_id, name, price, photo, description, shopkeeper_location) 
                VALUES ($category_id, '$name', $price, '$photo_path', '$description', '$shopkeeper_location')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Product added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle product deletion
if (isset($_GET['delete_product'])) {
    $product_id = $_GET['delete_product'];
    
    // Get product photo to delete file
    $photo_sql = "SELECT photo FROM products WHERE id = $product_id";
    $photo_result = mysqli_query($conn, $photo_sql);
    $photo_row = mysqli_fetch_assoc($photo_result);
    
    if ($photo_row && $photo_row['photo']) {
        $file_path = "uploads/products/" . $photo_row['photo'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    mysqli_query($conn, "DELETE FROM products WHERE id = $product_id");
    header("Location: shopkeeper_dashboard.php?shopkeeper_id=$shopkeeper_id&section=products");
}

// Handle order status update
if (isset($_GET['update_order']) && isset($_GET['status'])) {
    $order_id = $_GET['update_order'];
    $status = $_GET['status'];
    $update_sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    mysqli_query($conn, $update_sql);
    header("Location: shopkeeper_dashboard.php?shopkeeper_id=$shopkeeper_id&section=orders");
}

// Get counts
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status='pending' AND farmer_location='{$shopkeeper['location']}'"))['count'];
$approved_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status='approved' AND farmer_location='{$shopkeeper['location']}'"))['count'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT farmer_id) as count FROM orders WHERE farmer_location='{$shopkeeper['location']}'"))['count'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE shopkeeper_location='{$shopkeeper['location']}'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopkeeper Dashboard - Krishi Bazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --dark-green: #1b5e20;
            --accent-orange: #ff9800;
            --accent-blue: #2196f3;
            --accent-red: #f44336;
            --sidebar-width: 280px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f9;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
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
            background: rgba(0,0,0,0.1);
        }
        
        .sidebar-header i {
            font-size: 60px;
            background: rgba(255,255,255,0.2);
            padding: 20px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solid rgba(255,255,255,0.3);
        }
        
        .sidebar-header h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .sidebar-header p {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 0;
        }
        
        .sidebar-header .shop-badge {
            background: var(--accent-orange);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
            margin-top: 10px;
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
            font-size: 1rem;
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
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: all 0.3s ease;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title h2 {
            color: var(--dark-green);
            font-weight: 600;
            margin-bottom: 0;
            font-size: 1.5rem;
        }
        
        .page-title p {
            color: #666;
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        
        .shop-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .shop-location {
            background: #e8f5e9;
            color: var(--primary-green);
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
        }
        
        .shop-location i {
            margin-right: 8px;
        }
        
        .logout-btn {
            background: var(--accent-red);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            color: white;
        }
        
        /* Stats Cards */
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
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, var(--primary-green), var(--light-green));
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
            font-size: 0.95rem;
        }
        
        /* Section Cards */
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
        
        /* Image Upload Styles */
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
        
        .image-upload-container i {
            font-size: 48px;
            color: #999;
            margin-bottom: 10px;
        }
        
        .image-upload-container .upload-text {
            color: #666;
            font-size: 0.95rem;
        }
        
        .image-upload-container .upload-text strong {
            color: var(--primary-green);
        }
        
        .image-preview-container {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            background: #fafafa;
            margin-top: 15px;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        /* Product Cards */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-details {
            padding: 20px;
        }
        
        .product-details h5 {
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .product-price {
            color: var(--primary-green);
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn-action {
            flex: 1;
            padding: 8px;
            border-radius: 8px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-edit {
            background: var(--accent-blue);
            color: white;
        }
        
        .btn-delete {
            background: var(--accent-red);
            color: white;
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
        
        /* Order Cards */
        .order-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        
        .order-card.pending {
            border-left-color: var(--accent-orange);
        }
        
        .order-card.approved {
            border-left-color: var(--primary-green);
        }
        
        .order-card.rejected {
            border-left-color: var(--accent-red);
        }
        
        .order-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 15px;
        }
        
        .btn-approve {
            background: var(--primary-green);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
        }
        
        .btn-reject {
            background: var(--accent-red);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px;
        }
        
        .empty-state i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #666;
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }
        
        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                left: -280px;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-store"></i>
            <h3><?php echo $shopkeeper['shop_name']; ?></h3>
            <p><?php echo $shopkeeper['name']; ?></p>
            <span class="shop-badge">
                <i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($shopkeeper['location']); ?>
            </span>
        </div>
        
        <div class="sidebar-menu">
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=dashboard" class="<?php echo (!isset($_GET['section']) || $_GET['section'] == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=orders">
                <i class="fas fa-shopping-cart"></i>
                <span>Orders</span>
                <?php if($pending_orders > 0): ?>
                    <span class="badge"><?php echo $pending_orders; ?></span>
                <?php endif; ?>
            </a>
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=products">
                <i class="fas fa-box"></i>
                <span>My Products</span>
                <span class="badge"><?php echo $total_products; ?></span>
            </a>
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=add-product">
                <i class="fas fa-plus-circle"></i>
                <span>Add Product</span>
            </a>
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=customers">
                <i class="fas fa-users"></i>
                <span>My Customers</span>
                <span class="badge"><?php echo $total_customers; ?></span>
            </a>
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=profile">
                <i class="fas fa-user"></i>
                <span>Shop Profile</span>
            </a>
            <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            <a href="index.php" style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 20px;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="page-title">
                <h2>
                    <?php
                    $section = isset($_GET['section']) ? $_GET['section'] : 'dashboard';
                    switch($section) {
                        case 'dashboard':
                            echo 'Dashboard Overview';
                            break;
                        case 'orders':
                            echo 'Manage Orders';
                            break;
                        case 'products':
                            echo 'My Products';
                            break;
                        case 'add-product':
                            echo 'Add New Product';
                            break;
                        case 'customers':
                            echo 'My Customers';
                            break;
                        case 'profile':
                            echo 'Shop Profile';
                            break;
                        case 'settings':
                            echo 'Settings';
                            break;
                        default:
                            echo 'Dashboard Overview';
                    }
                    ?>
                </h2>
                <p>Welcome back, <?php echo $shopkeeper['name']; ?>!</p>
            </div>
            <div class="shop-info">
                <span class="shop-location">
                    <i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($shopkeeper['location']); ?>
                </span>
                <a href="index.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Display Messages -->
        <?php if(isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if(!isset($_GET['section']) || $_GET['section'] == 'dashboard'): ?>
            <!-- Dashboard Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $pending_orders; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $approved_orders; ?></h3>
                        <p>Approved Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $total_customers; ?></h3>
                        <p>Total Customers</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $total_products; ?></h3>
                        <p>My Products</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="section-card">
                <div class="section-header">
                    <h3>Recent Orders</h3>
                    <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=orders" class="btn-custom">View All</a>
                </div>
                
                <?php
                $recent_orders = mysqli_query($conn, "SELECT o.*, f.name as farmer_name, f.mobile, p.name as product_name 
                                                      FROM orders o 
                                                      JOIN farmers f ON o.farmer_id = f.id 
                                                      JOIN products p ON o.product_id = p.id 
                                                      WHERE o.farmer_location='{$shopkeeper['location']}' 
                                                      ORDER BY o.order_date DESC 
                                                      LIMIT 5");
                
                if(mysqli_num_rows($recent_orders) > 0):
                    while($order = mysqli_fetch_assoc($recent_orders)):
                ?>
                <div class="order-card <?php echo $order['status']; ?>">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <strong>Order #<?php echo $order['id']; ?></strong>
                        <span><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></span>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;">
                        <div><small>Customer:</small><br><strong><?php echo $order['farmer_name']; ?></strong></div>
                        <div><small>Product:</small><br><strong><?php echo $order['product_name']; ?></strong></div>
                        <div><small>Quantity:</small><br><strong><?php echo $order['quantity']; ?></strong></div>
                        <div><small>Total:</small><br><strong>₹<?php echo $order['total_price']; ?></strong></div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <h4>No Orders Yet</h4>
                    <p>When farmers place orders, they will appear here</p>
                </div>
                <?php endif; ?>
            </div>

        <?php elseif($_GET['section'] == 'orders'): ?>
            <!-- Orders Section -->
            <div class="section-card">
                <div class="section-header">
                    <h3>All Orders</h3>
                </div>
                
                <?php
                $all_orders = mysqli_query($conn, "SELECT o.*, f.name as farmer_name, f.mobile, f.village, p.name as product_name 
                                                   FROM orders o 
                                                   JOIN farmers f ON o.farmer_id = f.id 
                                                   JOIN products p ON o.product_id = p.id 
                                                   WHERE o.farmer_location='{$shopkeeper['location']}' 
                                                   ORDER BY o.order_date DESC");
                
                if(mysqli_num_rows($all_orders) > 0):
                    while($order = mysqli_fetch_assoc($all_orders)):
                ?>
                <div class="order-card <?php echo $order['status']; ?>">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <strong>Order #<?php echo $order['id']; ?></strong>
                        <span class="badge bg-<?php echo $order['status'] == 'pending' ? 'warning' : ($order['status'] == 'approved' ? 'success' : 'danger'); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 15px;">
                        <div>
                            <small class="text-muted">Customer</small>
                            <div><strong><?php echo $order['farmer_name']; ?></strong></div>
                            <div><?php echo $order['mobile']; ?></div>
                            <div><?php echo $order['village']; ?></div>
                        </div>
                        <div>
                            <small class="text-muted">Product</small>
                            <div><strong><?php echo $order['product_name']; ?></strong></div>
                            <div>Quantity: <?php echo $order['quantity']; ?></div>
                            <div>Total: <strong class="text-success">₹<?php echo $order['total_price']; ?></strong></div>
                        </div>
                        <div>
                            <small class="text-muted">Order Date</small>
                            <div><?php echo date('d-m-Y', strtotime($order['order_date'])); ?></div>
                            <div><?php echo date('h:i A', strtotime($order['order_date'])); ?></div>
                        </div>
                    </div>
                    
                    <?php if($order['status'] == 'pending'): ?>
                    <div class="order-actions">
                        <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&update_order=<?php echo $order['id']; ?>&status=approved" class="btn-approve" onclick="return confirm('Approve this order?')">
                            <i class="fas fa-check"></i> Approve
                        </a>
                        <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&update_order=<?php echo $order['id']; ?>&status=rejected" class="btn-reject" onclick="return confirm('Reject this order?')">
                            <i class="fas fa-times"></i> Reject
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <h4>No Orders Found</h4>
                    <p>There are no orders from your location yet</p>
                </div>
                <?php endif; ?>
            </div>

        <?php elseif($_GET['section'] == 'products'): ?>
            <!-- Products Section -->
            <div class="section-card">
                <div class="section-header">
                    <h3>My Products</h3>
                    <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=add-product" class="btn-custom">
                        <i class="fas fa-plus"></i> Add New
                    </a>
                </div>
                
                <?php
                $products = mysqli_query($conn, "SELECT p.*, c.name as category_name 
                                                 FROM products p 
                                                 JOIN categories c ON p.category_id = c.id 
                                                 WHERE p.shopkeeper_location='{$shopkeeper['location']}'
                                                 ORDER BY p.created_at DESC");
                
                if(mysqli_num_rows($products) > 0):
                ?>
                <div class="product-grid">
                    <?php while($product = mysqli_fetch_assoc($products)): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if($product['photo'] && file_exists("uploads/products/" . $product['photo'])): ?>
                                <img src="uploads/products/<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-details">
                            <h5><?php echo $product['name']; ?></h5>
                            <div class="product-price">₹<?php echo $product['price']; ?></div>
                            <p class="text-muted small"><?php echo $product['category_name']; ?></p>
                            <p class="small"><?php echo substr($product['description'], 0, 50); ?>...</p>
                            <div class="product-actions">
                                <a href="#" class="btn-action btn-edit" onclick="alert('Edit feature coming soon!')">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&delete_product=<?php echo $product['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this product?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h4>No Products Yet</h4>
                    <p>Start adding products to your inventory</p>
                    <a href="?shopkeeper_id=<?php echo $shopkeeper_id; ?>&section=add-product" class="btn-custom mt-3">
                        <i class="fas fa-plus"></i> Add Your First Product
                    </a>
                </div>
                <?php endif; ?>
            </div>

        <?php elseif($_GET['section'] == 'add-product'): ?>
            <!-- Add Product Section -->
            <div class="section-card">
                <div class="section-header">
                    <h3>Add New Product</h3>
                </div>
                
                <form action="shopkeeper_dashboard.php?shopkeeper_id=<?php echo $shopkeeper_id; ?>" method="POST" enctype="multipart/form-data">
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
                            <label class="form-label">Product Image</label>
                            <div class="image-upload-container" onclick="document.getElementById('product_image').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div class="upload-text">
                                    <strong>Click to browse</strong> or drag and drop
                                </div>
                                <p class="text-muted small mb-0">PNG, JPG, GIF, WEBP (Max 5MB)</p>
                                <input type="file" class="d-none" name="product_image" id="product_image" accept="image/*" required onchange="previewImage(this)">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Image Preview -->
                    <div class="row mb-3" id="imagePreviewRow" style="display: none;">
                        <div class="col-md-12">
                            <label class="form-label">Image Preview</label>
                            <div class="image-preview-container text-center">
                                <img id="imagePreview" src="#" alt="Preview" class="preview-image">
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearImage()">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Enter product description..."></textarea>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" name="add_product" class="btn-custom">
                            <i class="fas fa-plus-circle"></i> Add Product
                        </button>
                    </div>
                </form>
            </div>

        <?php elseif($_GET['section'] == 'customers'): ?>
            <!-- Customers Section -->
            <div class="section-card">
                <div class="section-header">
                    <h3>My Customers</h3>
                </div>
                
                <?php
                $customers_list = mysqli_query($conn, "SELECT f.id, f.name, f.mobile, f.village, f.location,
                                                       COUNT(o.id) as total_orders,
                                                       SUM(o.total_price) as total_spent
                                                       FROM farmers f
                                                       LEFT JOIN orders o ON f.id = o.farmer_id
                                                       WHERE f.location='{$shopkeeper['location']}'
                                                       GROUP BY f.id
                                                       ORDER BY total_orders DESC");
                
                if(mysqli_num_rows($customers_list) > 0):
                ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Mobile</th>
                                <th>Village</th>
                                <th>Total Orders</th>
                                <th>Total Spent</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($customer = mysqli_fetch_assoc($customers_list)): ?>
                            <tr>
                                <td><strong><?php echo $customer['name']; ?></strong></td>
                                <td><?php echo $customer['mobile']; ?></td>
                                <td><?php echo $customer['village']; ?></td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $customer['total_orders']; ?></span>
                                </td>
                                <td><strong class="text-success">₹<?php echo number_format($customer['total_spent'] ?? 0, 2); ?></strong></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-success" onclick="alert('Customer details: <?php echo $customer['name']; ?>\nMobile: <?php echo $customer['mobile']; ?>\nVillage: <?php echo $customer['village']; ?>')">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h4>No Customers Yet</h4>
                    <p>Customers from your area will appear here after placing orders</p>
                </div>
                <?php endif; ?>
            </div>

        <?php elseif($_GET['section'] == 'profile'): ?>
            <!-- Profile Section -->
            <div class="section-card">
                <div class="section-header">
                    <h3>Shop Profile</h3>
                </div>
                
                <div class="row">
                    <div class="col-md-8">
                        <table class="table">
                            <tr>
                                <th style="width: 200px;">Shop Name</th>
                                <td><strong><?php echo $shopkeeper['shop_name']; ?></strong></td>
                            </tr>
                            <tr>
                                <th>Owner Name</th>
                                <td><?php echo $shopkeeper['name']; ?></td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td><?php echo $shopkeeper['username']; ?></td>
                            </tr>
                            <tr>
                                <th>Mobile Number</th>
                                <td><?php echo $shopkeeper['mobile']; ?></td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td><?php echo date('d-m-Y', strtotime($shopkeeper['date_of_birth'])); ?></td>
                            </tr>
                            <tr>
                                <th>Aadhar Card</th>
                                <td>XXXXXXXX<?php echo substr($shopkeeper['aadhar_card'], -4); ?></td>
                            </tr>
                            <tr>
                                <th>GST Number</th>
                                <td><?php echo $shopkeeper['gst_number']; ?></td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td><?php echo ucfirst($shopkeeper['location']); ?></td>
                            </tr>
                            <tr>
                                <th>Pin Code</th>
                                <td><?php echo $shopkeeper['pin_code']; ?></td>
                            </tr>
                            <tr>
                                <th>Shop Address</th>
                                <td><?php echo $shopkeeper['shop_address']; ?></td>
                            </tr>
                            <tr>
                                <th>Residential Address</th>
                                <td><?php echo $shopkeeper['address']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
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
        
        function clearImage() {
            const fileInput = document.getElementById('product_image');
            const previewRow = document.getElementById('imagePreviewRow');
            const preview = document.getElementById('imagePreview');
            
            fileInput.value = '';
            preview.src = '#';
            previewRow.style.display = 'none';
        }
        
        // Mark active menu item
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const section = urlParams.get('section') || 'dashboard';
            
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                if(link.href.includes(`section=${section}`)) {
                    link.classList.add('active');
                }
            });
        });
        
        // Drag and drop functionality
        const dropZone = document.querySelector('.image-upload-container');
        
        if (dropZone) {
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight(e) {
                dropZone.style.borderColor = '#2e7d32';
                dropZone.style.background = '#f0f9f0';
            }
            
            function unhighlight(e) {
                dropZone.style.borderColor = '#ddd';
                dropZone.style.background = '#f9f9f9';
            }
            
            dropZone.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                const fileInput = document.getElementById('product_image');
                
                if (files.length > 0) {
                    fileInput.files = files;
                    previewImage(fileInput);
                }
            }
        }
    </script>
</body>
</html>