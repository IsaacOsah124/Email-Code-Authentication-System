<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user info
$conn = getDB();
$stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($email);
$stmt->fetch();
$stmt->close();
$conn->close();

// Check if this is a new login
$is_new_login = !isset($_SESSION['login_welcomed']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container { 
            background: white;
            border: 1px solid #ddd; 
            padding: 40px; 
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .welcome { 
            font-size: 28px; 
            margin-bottom: 20px; 
            color: #333;
            text-align: center;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid #c3e6cb;
            animation: fadeIn 0.5s;
        }
        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 18px;
            color: #333;
        }
        .logout { 
            background: #dc3545; 
            color: white; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .logout:hover { 
            background: #c82333;
            text-decoration: none;
        }
        .actions {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #eee;
            text-align: center;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="welcome">Welcome to Your Dashboard</h1>
        
        <?php if ($is_new_login): ?>
            <div class="success-message" id="welcomeMessage">
                <strong>🎉 Welcome back!</strong> You have successfully logged in.
                <?php $_SESSION['login_welcomed'] = true; ?>
            </div>
            <script>
                // Fade out welcome message after 3 seconds
                setTimeout(function() {
                    const message = document.getElementById('welcomeMessage');
                    message.style.animation = 'fadeOut 0.5s';
                    setTimeout(function() {
                        message.style.display = 'none';
                    }, 500);
                }, 3000);
            </script>
        <?php endif; ?>
        
        <div class="user-info">
            <div style="margin-bottom: 15px;">
                <div class="info-label">Your Email:</div>
                <div class="info-value"><?php echo htmlspecialchars($email); ?></div>
            </div>
            
            <div style="margin-bottom: 15px;">
                <div class="info-label">Account Status:</div>
                <div class="info-value" style="color: #28a745;">
                    ✓ Verified Account
                </div>
            </div>
            
            <div>
                <div class="info-label">Member Since:</div>
                <div class="info-value"><?php echo date('F j, Y'); ?></div>
            </div>
        </div>
        
        <div style="background: #e7f3ff; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="color: #0056b3; margin-top: 0;">What's Next?</h3>
            <p>Now that you're logged in, you can:</p>
            <ul style="line-height: 1.8;">
                <li>Access all features of your account</li>
                <li>Update your profile information</li>
                <li>Manage your account settings</li>
                <li>Explore premium features</li>
            </ul>
        </div>
        
        <div class="actions">
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</body>
</html>