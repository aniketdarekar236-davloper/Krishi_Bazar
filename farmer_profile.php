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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Krishi Bazar</title>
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
        
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .profile-icon {
            font-size: 80px;
            color: var(--primary-green);
            margin-bottom: 20px;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
        }
        
        .info-value {
            color: #333;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="farmer_dashboard.php?farmer_id=<?php echo $farmer_id; ?>">
                <i class="fas fa-leaf"></i> Krishi Bazar - My Profile
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="farmer_dashboard.php?farmer_id=<?php echo $farmer_id; ?>">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="profile-card">
                    <div class="profile-header">
                        <i class="fas fa-user-circle profile-icon"></i>
                        <h3><?php echo $farmer['name']; ?></h3>
                        <p class="text-muted">@<?php echo $farmer['username']; ?></p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">Mobile Number</div>
                            <div class="info-value"><?php echo $farmer['mobile']; ?></div>
                            
                            <div class="info-label">Email</div>
                            <div class="info-value"><?php echo $farmer['email']; ?></div>
                            
                            <div class="info-label">Date of Birth</div>
                            <div class="info-value"><?php echo date('d-m-Y', strtotime($farmer['date_of_birth'])); ?></div>
                            
                            <div class="info-label">Age</div>
                            <div class="info-value"><?php echo $farmer['age']; ?> years</div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-label">Location</div>
                            <div class="info-value"><?php echo ucfirst($farmer['location']); ?></div>
                            
                            <div class="info-label">Village</div>
                            <div class="info-value"><?php echo $farmer['village']; ?></div>
                            
                            <div class="info-label">Address</div>
                            <div class="info-value"><?php echo $farmer['address']; ?></div>
                            
                            <div class="info-label">Member Since</div>
                            <div class="info-value"><?php echo date('d-m-Y', strtotime($farmer['created_at'])); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>