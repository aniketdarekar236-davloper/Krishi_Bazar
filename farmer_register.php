<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $mobile = sanitize($_POST['mobile']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $password = md5($_POST['password']);
    $date_of_birth = $_POST['date_of_birth'];
    $age = calculateAge($date_of_birth);
    $address = sanitize($_POST['address']);
    $location = sanitize($_POST['location']);
    $village = sanitize($_POST['village']);
    
    // Validate mobile number
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        die("Invalid mobile number. Please enter 10 digits.");
    }
    
    // Validate username (only lowercase)
    if (!preg_match('/^[a-z]+$/', $username)) {
        die("Username must contain only lowercase letters.");
    }
    
    $sql = "INSERT INTO farmers (name, mobile, email, username, password, date_of_birth, age, address, location, village) 
            VALUES ('$name', '$mobile', '$email', '$username', '$password', '$date_of_birth', $age, '$address', '$location', '$village')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration successful! Please login.');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>