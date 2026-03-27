<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $farmer_id = $_POST['farmer_id'];
    $location = $_POST['location'];
    $cart = json_decode($_POST['cart'], true);
    
    foreach ($cart as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $total_price = $price * $quantity;
        
        $sql = "INSERT INTO orders (farmer_id, product_id, quantity, total_price, farmer_location) 
                VALUES ($farmer_id, $product_id, $quantity, $total_price, '$location')";
        
        mysqli_query($conn, $sql);
    }
    
    echo "Order placed successfully!";
}
?>