<?php
require_once 'config.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $order_id = $_GET['id'];
    $status = $_GET['status'];
    
    $sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: shop_dashboard.php");
    } else {
        echo "Error updating order: " . mysqli_error($conn);
    }
}
?>