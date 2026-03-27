<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = md5($_POST['password']);
    
    $sql = "SELECT * FROM farmers WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $farmer = mysqli_fetch_assoc($result);
        // Redirect to farmer dashboard with farmer ID in URL (instead of session)
        header("Location: farmer_dashboard.php?farmer_id=" . $farmer['id']);
    } else {
        echo "<script>
                alert('Invalid username or password!');
                window.location.href = 'index.php';
              </script>";
    }
}
?>