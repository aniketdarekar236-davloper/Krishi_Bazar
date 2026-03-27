<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = md5($_POST['password']);
    
    $sql = "SELECT * FROM shopkeepers WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $shopkeeper = mysqli_fetch_assoc($result);
        // Redirect to shopkeeper dashboard with shopkeeper ID
        header("Location: shopkeeper_dashboard.php?shopkeeper_id=" . $shopkeeper['id']);
    } else {
        header("Location: shopkeeper_login.php?error=1");
    }
}
?>