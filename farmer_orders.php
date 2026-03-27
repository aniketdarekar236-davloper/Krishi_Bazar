<?php
require_once 'config.php';

if (!isset($_GET['farmer_id'])) {
    header("Location: index.php");
    exit();
}

$farmer_id = $_GET['farmer_id'];

// Get farmer orders
$orders_sql = "SELECT o.*, p.name as product_name, p.photo 
               FROM orders o 
               JOIN products p ON o.product_id = p.id 
               WHERE o.farmer_id = $farmer_id 
               ORDER BY o.order_date DESC";
$orders_result = mysqli_query($conn, $orders_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Krishi Bazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --dark-green: #1b5e20;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .navbar {
            background: linear-gradient(to right, var(--primary-green), var(--dark-green)) !important;
        }
        
        .order-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="farmer_dashboard.php?farmer_id=<?php echo $farmer_id; ?>">
                <i class="fas fa-leaf"></i> Krishi Bazar - My Orders
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="farmer_dashboard.php?farmer_id=<?php echo $farmer_id; ?>">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">My Orders</h2>
        
        <?php if (mysqli_num_rows($orders_result) > 0): ?>
            <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                <div class="order-card">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="<?php echo $order['photo']; ?>" class="img-fluid rounded" alt="<?php echo $order['product_name']; ?>">
                        </div>
                        <div class="col-md-3">
                            <h5><?php echo $order['product_name']; ?></h5>
                            <p class="text-muted mb-0">Order #<?php echo $order['id']; ?></p>
                        </div>
                        <div class="col-md-2">
                            <p class="mb-0">Quantity: <strong><?php echo $order['quantity']; ?></strong></p>
                            <p class="mb-0">Total: <strong class="text-success">₹<?php echo $order['total_price']; ?></strong></p>
                        </div>
                        <div class="col-md-2">
                            <p class="mb-0">Date: <?php echo date('d-m-Y', strtotime($order['order_date'])); ?></p>
                        </div>
                        <div class="col-md-3">
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                <h4>No orders yet</h4>
                <p class="text-muted">Start shopping to see your orders here</p>
                <a href="farmer_dashboard.php?farmer_id=<?php echo $farmer_id; ?>" class="btn btn-custom">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>