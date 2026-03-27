<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = sanitize($_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = sanitize($_POST['description']);
    $shopkeeper_location = sanitize($_POST['shopkeeper_location']);
    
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
                    echo "<script>
                            alert('Error uploading file. Please try again.');
                            window.history.back();
                          </script>";
                    exit();
                }
            } else {
                echo "<script>
                        alert('File size too large. Maximum size is 5MB.');
                        window.history.back();
                      </script>";
                exit();
            }
        } else {
            echo "<script>
                    alert('Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.');
                    window.history.back();
                  </script>";
            exit();
        }
    } else {
        echo "<script>
                alert('Please select an image file.');
                window.history.back();
              </script>";
        exit();
    }
    
    // Insert into database
    $sql = "INSERT INTO products (category_id, name, price, photo, description, shopkeeper_location) 
            VALUES ($category_id, '$name', $price, '$photo_path', '$description', '$shopkeeper_location')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Product added successfully!');
                window.location.href = 'admin_dashboard.php?admin_logged_in=true&section=shopkeeperProducts';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>