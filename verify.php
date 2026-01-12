<?php
require_once 'config.php';

if (!isset($_SESSION['temp_email'])) {
    header("Location: signup.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'];
    $email = $_SESSION['temp_email'];
    
    $conn = getDB();
    $stmt = $conn->prepare("SELECT verification_code FROM users WHERE email = ? AND is_verified = 0");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_code);
        $stmt->fetch();
        
        if ($db_code === $code) {
            // Verify user
            $update = $conn->prepare("UPDATE users SET is_verified = 1, verification_code = NULL WHERE email = ?");
            $update->bind_param("s", $email);
            
            if ($update->execute()) {
                // Store success message
                $_SESSION['verification_success'] = "Account verified successfully! Redirecting to login...";
                
                // Wait 2 seconds before redirecting
                sleep(2);
                
                unset($_SESSION['temp_email']);
                header("Location: login.php");
                exit();
            } else {
                $error = "Verification failed. Please try again.";
            }
        } else {
            $error = "Invalid verification code. Please check and try again.";
        }
    } else {
        $error = "No pending verification found for this email. <a href='signup.php' style='color: #007bff;'>Please sign up again</a>";
    }
    
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 400px; 
            margin: 50px auto; 
            padding: 20px; 
            background-color: #f5f5f5;
        }
        .container { 
            background: white;
            border: 1px solid #ddd; 
            padding: 30px; 
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input { 
            width: 100%; 
            padding: 12px; 
            font-size: 16px; 
            text-align: center; 
            letter-spacing: 5px;
            border: 2px solid #ddd; 
            border-radius: 6px; 
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #007bff;
        }
        button { 
            background: #28a745; 
            color: white; 
            border: none; 
            padding: 12px 20px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }
        button:hover { 
            background: #218838; 
        }
        .error { 
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        .success { 
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .info { 
            background: #d1ecf1; 
            color: #0c5460;
            padding: 15px; 
            border-radius: 6px; 
            margin-bottom: 25px; 
            border: 1px solid #bee5eb;
        }
        .resend-link {
            text-align: center;
            margin-top: 20px;
        }
        .resend-link a {
            color: #007bff;
            text-decoration: none;
        }
        .resend-link a:hover {
            text-decoration: underline;
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #28a745;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; color: #333; margin-bottom: 10px;">Verify Your Email</h2>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">Enter the 6-digit code sent to your email</p>
        
        <div class="info">
            <p style="margin: 0 0 8px 0;"><strong>Verification Code Sent To:</strong></p>
            <p style="margin: 0; font-weight: bold; color: #007bff;">
                <?php echo htmlspecialchars($_SESSION['temp_email']); ?>
            </p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" id="verificationForm">
            <div class="form-group">
                <label for="code">Enter 6-digit Code:</label>
                <input type="text" id="code" name="code" maxlength="6" required 
                       pattern="[0-9]{6}" title="Enter 6-digit code"
                       placeholder="123456"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            </div>
            
            <button type="submit" id="verifyBtn">
                Verify Account
            </button>
        </form>
        
        <div class="resend-link">
            <p>Didn't receive the code? <a href="resend.php">Resend verification code</a></p>
            <p style="margin-top: 10px;"><a href="signup.php">Use different email</a></p>
        </div>
    </div>

    <script>
        // Auto-focus on code input
        document.getElementById('code').focus();
        
        // Auto-move to next input (if using separate inputs)
        const codeInput = document.getElementById('code');
        const verifyBtn = document.getElementById('verifyBtn');
        
        if (codeInput) {
            codeInput.addEventListener('input', function() {
                if (this.value.length === 6) {
                    verifyBtn.focus();
                }
            });
        }
        
        // Handle form submission with loading state
        const form = document.getElementById('verificationForm');
        
        if (form) {
            form.addEventListener('submit', function() {
                verifyBtn.innerHTML = '<div class="spinner"></div> Verifying...';
                verifyBtn.disabled = true;
            });
        }
    </script>
</body>
</html>