<?php
require_once 'config.php';

if (!isset($_SESSION['temp_email'])) {
    header("Location: signup.php");
    exit();
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['temp_email'];
    
    // Generate new code
    $verification_code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    
    $conn = getDB();
    $stmt = $conn->prepare("UPDATE users SET verification_code = ? WHERE email = ?");
    $stmt->bind_param("ss", $verification_code, $email);
    
    if ($stmt->execute()) {
        // Use the sendVerificationEmail function from config.php
        if (sendVerificationEmail($email, $verification_code)) {
            $success = "✅ New verification code sent successfully! Check your email.";
        } else {
            $error = "Failed to send email. Please try again.";
        }
    } else {
        $error = "Failed to generate new code. Please try again.";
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
    <title>Resend Verification Code</title>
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
            text-align: center;
        }
        button { 
            background: #17a2b8; 
            color: white; 
            border: none; 
            padding: 12px 30px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
            margin: 20px 0;
        }
        button:hover { 
            background: #138496; 
        }
        .error { 
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: left;
            border: 1px solid #f5c6cb;
        }
        .success { 
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: left;
            border: 1px solid #c3e6cb;
        }
        .info { 
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .email-display {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
            color: #007bff;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #6c757d;
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            transition: all 0.3s;
        }
        .back-link:hover {
            background: #f8f9fa;
            text-decoration: none;
            color: #495057;
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #17a2b8;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #333; margin-bottom: 10px;">Resend Verification Code</h2>
        
        <div class="info">
            <p>Request a new verification code if:</p>
            <ul style="text-align: left; padding-left: 20px;">
                <li>You didn't receive the first email</li>
                <li>The code has expired</li>
                <li>The code isn't working</li>
            </ul>
        </div>
        
        <div class="email-display">
            <?php echo htmlspecialchars($_SESSION['temp_email']); ?>
        </div>
        
        <?php if ($success): ?>
            <div class="success">
                <strong>Success!</strong><br>
                <?php echo $success; ?>
                <div style="margin-top: 10px;">
                    <p><strong>Next Steps:</strong></p>
                    <ol style="margin-left: 20px; padding-left: 0;">
                        <li>Check your email inbox (and spam folder)</li>
                        <li>Enter the new 6-digit code</li>
                        <li>Complete your verification</li>
                    </ol>
                </div>
            </div>
            <a href="verify.php" class="back-link">← Back to Verification</a>
        <?php elseif ($error): ?>
            <div class="error">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$success && !$error): ?>
            <form method="POST" action="" id="resendForm">
                <p class="info">Click the button below to receive a new verification code.</p>
                
                <button type="submit" id="resendBtn">
                    Send New Verification Code
                </button>
            </form>
            
            <a href="verify.php" class="back-link">← Back to Verification</a>
        <?php endif; ?>
    </div>

    <script>
        // Handle form submission with loading state
        const resendForm = document.getElementById('resendForm');
        const resendBtn = document.getElementById('resendBtn');
        
        if (resendForm) {
            resendForm.addEventListener('submit', function() {
                resendBtn.innerHTML = '<div class="spinner"></div> Sending new code...';
                resendBtn.disabled = true;
            });
        }
    </script>
</body>
</html>