<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $conn = getDB();
    $stmt = $conn->prepare("SELECT id, password, is_verified FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password, $is_verified);
        $stmt->fetch();
        
        if (!$is_verified) {
            $_SESSION['temp_email'] = $email;
            $error = "Please verify your email first. <a href='verify.php' style='color: #007bff; text-decoration: underline;'>Click here to verify</a>";
        } elseif (password_verify($password, $hashed_password)) {
            // Show success message before redirect
            $_SESSION['login_success'] = "Login successful! Redirecting to dashboard...";
            $_SESSION['user_id'] = $id;
            $_SESSION['user_email'] = $email;
            
            // Wait 2 seconds before redirecting
            sleep(2);
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password. Please try again.";
        }
    } else {
        $error = "No account found with this email. <a href='signup.php' style='color: #007bff; text-decoration: underline;'>Sign up here</a>";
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
    <title>Login</title>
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
            border: 2px solid #ddd; 
            border-radius: 6px; 
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #007bff;
        }
        button { 
            background: #007bff; 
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
            background: #0056b3; 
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
            background: #fff3cd;
            color: #856404;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #ffeaa7;
        }
        .links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .links a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
        }
        .links a:hover {
            text-decoration: underline;
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #007bff;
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
        <h2 style="text-align: center; color: #333; margin-bottom: 30px;">Login</h2>
        
        <?php if (isset($error)): ?>
            <div class="error">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['verification_success'])): ?>
            <div class="success" id="successMessage">
                <strong>Success!</strong> <?php echo $_SESSION['verification_success']; ?>
                <div style="margin-top: 10px;">
                    <div class="spinner"></div>
                    <span style="margin-left: 10px;">You can now login...</span>
                </div>
            </div>
            <script>
                // Clear success message after showing
                setTimeout(function() {
                    document.getElementById('successMessage').style.display = 'none';
                }, 3000);
                <?php unset($_SESSION['verification_success']); ?>
            </script>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['login_success'])): ?>
            <div class="success" id="loginSuccess">
                <strong>Success!</strong> <?php echo $_SESSION['login_success']; ?>
                <div style="margin-top: 10px;">
                    <div class="spinner"></div>
                    <span style="margin-left: 10px;">Redirecting to dashboard...</span>
                </div>
            </div>
            <script>
                // Clear success message after showing
                setTimeout(function() {
                    document.getElementById('loginSuccess').style.display = 'none';
                }, 3000);
                <?php unset($_SESSION['login_success']); ?>
            </script>
        <?php endif; ?>
        
        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo isset($_SESSION['temp_email']) ? htmlspecialchars($_SESSION['temp_email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" id="loginBtn">Login</button>
        </form>
        
        <div class="links">
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
            <p><a href="forgot-password.php">Forgot Password?</a></p>
        </div>
    </div>

    <script>
        // Handle form submission with loading state
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                loginBtn.innerHTML = '<div class="spinner" style="border-top-color: white;"></div> Logging in...';
                loginBtn.disabled = true;
            });
        }
        
        // Auto-focus on email input if empty
        const emailInput = document.getElementById('email');
        if (emailInput && !emailInput.value) {
            emailInput.focus();
        }
    </script>
</body>
</html>