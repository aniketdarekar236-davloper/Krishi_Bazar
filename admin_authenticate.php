<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = md5($_POST['password']);
    
    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        header("Location: admin_dashboard.php?admin_logged_in=true");
    } else {
        echo "<script>
                alert('Invalid username or password!');
                window.location.href = 'admin_login.php';
              </script>";
    }
}
?>