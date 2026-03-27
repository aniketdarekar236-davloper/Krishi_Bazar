<?php
require_once 'config.php';

if (!isset($_GET['farmer_id'])) {
    header("Location: index.php");
    exit();
}

$farmer_id = $_GET['farmer_id'];

// Get farmer details
$farmer_sql = "SELECT * FROM farmers WHERE id = $farmer_id";
$farmer_result = mysqli_query($conn, $farmer_sql);
$farmer = mysqli_fetch_assoc($farmer_result);

// Get products by category (from all shopkeepers in the farmer's location)
$categories_sql = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard - Krishi Bazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --dark-green: #1b5e20;
            --accent-orange: #ff9800;
            --accent-blue: #2196f3;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .navbar {
            background: linear-gradient(to right, var(--primary-green), var(--dark-green)) !important;
            padding: 1rem 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            color: #ffd700;
        }
        
        .nav-link {
            color: white !important;
            margin: 0 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 5px;
            padding: 8px 15px !important;
        }
        
        .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        .nav-link i {
            margin-right: 5px;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .welcome-section h2 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .welcome-section p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .category-header {
            background: linear-gradient(135deg, var(--primary-green), var(--light-green));
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin: 30px 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .category-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .category-header i {
            font-size: 2rem;
            opacity: 0.8;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            cursor: pointer;
            position: relative;
            border: 2px solid transparent;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .product-card.selected {
            border: 2px solid var(--primary-green);
            background-color: #f0f9f0;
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
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.1);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent-orange);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .product-details {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 10px;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .shop-location {
            background: #e8f5e9;
            color: var(--primary-green);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
        }
        
        .shop-location i {
            margin-right: 5px;
        }
        
        .cart-toggle {
            position: fixed;
            right: 20px;
            bottom: 20px;
            background: var(--primary-green);
            color: white;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(46, 125, 50, 0.4);
            z-index: 1001;
            transition: all 0.3s ease;
            border: 3px solid white;
        }
        
        .cart-toggle:hover {
            transform: scale(1.1);
            background: var(--dark-green);
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-orange);
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            border: 2px solid white;
        }
        
        .cart-sidebar {
            position: fixed;
            right: -400px;
            top: 0;
            width: 380px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 30px rgba(0,0,0,0.15);
            transition: right 0.3s ease;
            z-index: 1000;
            padding: 25px;
            overflow-y: auto;
        }
        
        .cart-sidebar.open {
            right: 0;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 20px;
        }
        
        .cart-header h4 {
            margin: 0;
            color: var(--dark-green);
            font-weight: 600;
        }
        
        .cart-header i {
            font-size: 1.5rem;
            color: var(--primary-green);
        }
        
        .close-cart {
            cursor: pointer;
            font-size: 1.2rem;
            color: #999;
            transition: color 0.3s ease;
        }
        
        .close-cart:hover {
            color: var(--accent-red);
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .cart-item-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            overflow: hidden;
            margin-right: 15px;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        
        .cart-item-price {
            color: var(--primary-green);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: var(--light-green);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .quantity-btn:hover {
            background: var(--dark-green);
            transform: scale(1.1);
        }
        
        .quantity-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .cart-total {
            margin-top: 20px;
            padding: 20px 0;
            border-top: 2px solid #f0f0f0;
        }
        
        .cart-total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .cart-total-row.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark-green);
        }
        
        .btn-place-order {
            background: linear-gradient(to right, var(--primary-green), var(--light-green));
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-place-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.3);
        }
        
        .btn-place-order:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
        }
        
        .empty-cart i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-cart h5 {
            color: #666;
            margin-bottom: 10px;
        }
        
        .empty-cart p {
            color: #999;
        }
        
        /* Toast Notification */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 10px;
            padding: 15px 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 15px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 2000;
            border-left: 4px solid var(--primary-green);
        }
        
        .toast-notification.show {
            transform: translateX(0);
        }
        
        .toast-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e8f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-green);
            font-size: 1.2rem;
        }
        
        .toast-content {
            flex: 1;
        }
        
        .toast-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .toast-message {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Loading Spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .cart-sidebar {
                width: 100%;
                right: -100%;
            }
            
            .product-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-leaf"></i> Krishi Bazar - Farmer Dashboard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="farmer_dashboard.php?farmer_id=<?php echo $farmer_id; ?>">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="farmer_orders.php?farmer_id=<?php echo $farmer_id; ?>">
                            <i class="fas fa-shopping-bag"></i> My Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="farmer_profile.php?farmer_id=<?php echo $farmer_id; ?>">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2>Welcome, <?php echo $farmer['name']; ?>! 🌾</h2>
                    <p>Browse products from shops in <?php echo ucfirst($farmer['location']); ?> and add to cart</p>
                </div>
                <div class="col-md-4 text-end">
                    <i class="fas fa-shopping-basket fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        <!-- Products by Category -->
        <?php 
        mysqli_data_seek($categories_result, 0);
        while ($category = mysqli_fetch_assoc($categories_result)): 
        ?>
            <div class="category-header">
                <h3><i class="fas fa-tag me-2"></i><?php echo $category['name']; ?></h3>
                <i class="fas fa-<?php echo strtolower($category['name']) == 'seed' ? 'seedling' : (strtolower($category['name']) == 'fertilizer' ? 'flask' : (strtolower($category['name']) == 'kitaknashk' ? 'bug' : 'leaf')); ?>"></i>
            </div>
            
            <div class="row g-4">
                <?php
                // Get products from this category that are available in the farmer's location
                $products_sql = "SELECT p.*, c.name as category_name 
                                FROM products p 
                                JOIN categories c ON p.category_id = c.id 
                                WHERE p.category_id = " . $category['id'] . " 
                                AND p.shopkeeper_location = '" . $farmer['location'] . "'
                                ORDER BY p.created_at DESC";
                $products_result = mysqli_query($conn, $products_sql);
                
                if (mysqli_num_rows($products_result) > 0):
                    while ($product = mysqli_fetch_assoc($products_result)):
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product-card" onclick="toggleProduct(<?php echo $product['id']; ?>, event)">
                            <div class="product-image">
                                <?php if($product['photo']): ?>
                                    <?php if(file_exists("uploads/products/" . $product['photo'])): ?>
                                        <img src="uploads/products/<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                                    <?php elseif(strpos($product['photo'], 'http') === 0): ?>
                                        <img src="<?php echo $product['photo']; ?>" alt="<?php echo $product['name']; ?>">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="product-badge"><?php echo $category['name']; ?></span>
                            </div>
                            <div class="product-details">
                                <h5 class="product-title"><?php echo $product['name']; ?></h5>
                                <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                                <p class="product-description"><?php echo substr($product['description'], 0, 60); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="shop-location">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo ucfirst($product['shopkeeper_location']); ?>
                                    </span>
                                    <i class="fas fa-plus-circle text-success" style="font-size: 1.2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile;
                else:
                ?>
                    <div class="col-12">
                        <div class="text-center py-5 bg-light rounded">
                            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No products available in this category</h5>
                            <p class="text-muted">Check back later for updates</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Cart Toggle Button -->
    <div class="cart-toggle" onclick="toggleCart()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count" id="cartCount">0</span>
    </div>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <div>
                <i class="fas fa-shopping-cart me-2"></i>
                <h4 style="display: inline;">Your Cart</h4>
            </div>
            <i class="fas fa-times close-cart" onclick="toggleCart()"></i>
        </div>
        
        <div id="cartItems"></div>
        
        <div class="cart-total">
            <div class="cart-total-row">
                <span>Subtotal:</span>
                <span id="cartSubtotal">₹0</span>
            </div>
            <div class="cart-total-row">
                <span>Delivery:</span>
                <span class="text-success">Free</span>
            </div>
            <div class="cart-total-row total">
                <span>Total:</span>
                <span id="cartTotal">₹0</span>
            </div>
        </div>
        
        <button class="btn-place-order" onclick="placeOrder()" id="placeOrderBtn">
            <i class="fas fa-check-circle me-2"></i>Place Order
        </button>
    </div>

    <!-- Toast Notification -->
    <div class="toast-notification" id="toastNotification">
        <div class="toast-icon">
            <i class="fas fa-check"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title" id="toastTitle">Success</div>
            <div class="toast-message" id="toastMessage">Item added to cart</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let cart = [];
        let farmerLocation = '<?php echo $farmer['location']; ?>';
        let farmerId = <?php echo $farmer_id; ?>;

        // Load cart from localStorage
        function loadCart() {
            const savedCart = localStorage.getItem('krishiCart_' + farmerId);
            if (savedCart) {
                cart = JSON.parse(savedCart);
                updateCart();
            }
        }

        // Save cart to localStorage
        function saveCart() {
            localStorage.setItem('krishiCart_' + farmerId, JSON.stringify(cart));
        }

        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('open');
        }

        function toggleProduct(productId, event) {
            let productCard = event.currentTarget;
            let productTitle = productCard.querySelector('.product-title').textContent;
            let productPrice = parseFloat(productCard.querySelector('.product-price').textContent.replace('₹', ''));
            
            // Get product image
            let productImage = '';
            let imgElement = productCard.querySelector('img');
            if (imgElement) {
                productImage = imgElement.src;
            }
            
            // Check if product already in cart
            let existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                // Remove from cart if already selected
                cart = cart.filter(item => item.id !== productId);
                productCard.classList.remove('selected');
                showToast('Removed from cart', productTitle + ' removed from your cart');
            } else {
                // Add to cart
                cart.push({
                    id: productId,
                    name: productTitle,
                    price: productPrice,
                    quantity: 1,
                    image: productImage
                });
                productCard.classList.add('selected');
                showToast('Added to cart', productTitle + ' added to your cart');
            }
            
            updateCart();
            saveCart();
        }

        function updateQuantity(productId, change) {
            let item = cart.find(item => item.id === productId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => i.id !== productId);
                    // Remove selected class from product card
                    let productCards = document.querySelectorAll('.product-card');
                    productCards.forEach(card => {
                        let title = card.querySelector('.product-title').textContent;
                        if (title === item.name) {
                            card.classList.remove('selected');
                        }
                    });
                }
                updateCart();
                saveCart();
            }
        }

        function updateCart() {
            let cartHtml = '';
            let subtotal = 0;
            let count = 0;

            cart.forEach(item => {
                subtotal += item.price * item.quantity;
                count += item.quantity;
                
                cartHtml += `
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="${item.image || 'https://via.placeholder.com/60'}" alt="${item.name}">
                        </div>
                        <div class="cart-item-details">
                            <div class="cart-item-title">${item.name}</div>
                            <div class="cart-item-price">₹${item.price.toFixed(2)}</div>
                            <div class="cart-item-quantity">
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                                <span>${item.quantity}</span>
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                            </div>
                        </div>
                    </div>
                `;
            });

            document.getElementById('cartItems').innerHTML = cartHtml || `
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h5>Your cart is empty</h5>
                    <p>Browse products and add items to your cart</p>
                </div>
            `;
            
            document.getElementById('cartSubtotal').textContent = '₹' + subtotal.toFixed(2);
            document.getElementById('cartTotal').textContent = '₹' + subtotal.toFixed(2);
            document.getElementById('cartCount').textContent = count;
            
            // Enable/disable place order button
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            if (cart.length === 0) {
                placeOrderBtn.disabled = true;
            } else {
                placeOrderBtn.disabled = false;
            }
        }

        function placeOrder() {
            if (cart.length === 0) {
                showToast('Error', 'Your cart is empty!', 'error');
                return;
            }

            // Show loading state
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            const originalText = placeOrderBtn.innerHTML;
            placeOrderBtn.innerHTML = '<span class="loading-spinner me-2"></span>Placing Order...';
            placeOrderBtn.disabled = true;

            // Send order to server
            let formData = new FormData();
            formData.append('farmer_id', farmerId);
            formData.append('location', farmerLocation);
            formData.append('cart', JSON.stringify(cart));

            fetch('place_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                showToast('Success', 'Order placed successfully!', 'success');
                cart = [];
                updateCart();
                saveCart();
                toggleCart();
                
                // Remove selected class from all products
                document.querySelectorAll('.product-card').forEach(card => {
                    card.classList.remove('selected');
                });
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error', 'Error placing order. Please try again.', 'error');
            })
            .finally(() => {
                placeOrderBtn.innerHTML = originalText;
                placeOrderBtn.disabled = false;
            });
        }

        function showToast(title, message, type = 'success') {
            const toast = document.getElementById('toastNotification');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');
            const toastIcon = toast.querySelector('.toast-icon i');
            
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            if (type === 'success') {
                toast.style.borderLeftColor = '#2e7d32';
                toastIcon.className = 'fas fa-check';
                toastIcon.style.color = '#2e7d32';
            } else {
                toast.style.borderLeftColor = '#f44336';
                toastIcon.className = 'fas fa-exclamation-triangle';
                toastIcon.style.color = '#f44336';
            }
            
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Load cart on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadCart();
            
            // Mark selected products
            cart.forEach(item => {
                let productCards = document.querySelectorAll('.product-card');
                productCards.forEach(card => {
                    let title = card.querySelector('.product-title').textContent;
                    if (title === item.name) {
                        card.classList.add('selected');
                    }
                });
            });
        });

        // Close cart when clicking outside
        document.addEventListener('click', function(event) {
            const cartSidebar = document.getElementById('cartSidebar');
            const cartToggle = document.querySelector('.cart-toggle');
            
            if (!cartSidebar.contains(event.target) && !cartToggle.contains(event.target) && cartSidebar.classList.contains('open')) {
                cartSidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>