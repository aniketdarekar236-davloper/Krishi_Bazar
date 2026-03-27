<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = md5($_POST['password']);
    $name = sanitize($_POST['name']);
    $mobile = sanitize($_POST['mobile']);
    $date_of_birth = $_POST['date_of_birth'];
    $aadhar_card = sanitize($_POST['aadhar_card']);
    $address = sanitize($_POST['address']);
    $shop_name = sanitize($_POST['shop_name']);
    $shop_address = sanitize($_POST['shop_address']);
    $gst_number = sanitize($_POST['gst_number']);
    $pin_code = sanitize($_POST['pin_code']);
    $location = sanitize($_POST['location']);
    
    // Validations
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        die("Invalid mobile number");
    }
    if (!preg_match('/^[0-9]{12}$/', $aadhar_card)) {
        die("Invalid Aadhar number");
    }
    if (!preg_match('/^[0-9]{10}$/', $gst_number)) {
        die("Invalid GST number");
    }
    if (!preg_match('/^[0-9]{6}$/', $pin_code)) {
        die("Invalid PIN code");
    }
    
    $sql = "INSERT INTO shopkeepers (username, password, name, mobile, date_of_birth, aadhar_card, address, shop_name, shop_address, gst_number, pin_code, location) 
            VALUES ('$username', '$password', '$name', '$mobile', '$date_of_birth', '$aadhar_card', '$address', '$shop_name', '$shop_address', '$gst_number', '$pin_code', '$location')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?admin_logged_in=true");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>