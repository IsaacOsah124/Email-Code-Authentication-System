<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'auth_system');

// Email configuration (using your SMTP settings)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'isaacosah124@gmail.com');
define('SMTP_PASS', 'qsmcmfmrrwzoikka');
define('SMTP_SECURE', 'tls');
define('SMTP_PORT', 587);

// Start session
session_start();

// Create database connection
function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// Send verification email function
function sendVerificationEmail($email, $code) {
    require_once 'vendor/autoload.php'; // For PHPMailer
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        $mail->Timeout = 30; // 30 seconds timeout
        
        // Recipients
        $mail->setFrom(SMTP_USER, 'Auth System');
        $mail->addAddress($email);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Email Verification Code';
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #333; text-align: center;'>Verify Your Email Address</h2>
                <p style='color: #666;'>Hello,</p>
                <p style='color: #666;'>Thank you for registering. Please use the verification code below to complete your registration:</p>
                
                <div style='background: #f8f9fa; padding: 20px; text-align: center; border-radius: 8px; margin: 20px 0;'>
                    <div style='font-size: 32px; font-weight: bold; letter-spacing: 10px; color: #007bff;'>$code</div>
                </div>
                
                <p style='color: #666;'>Enter this 6-digit code on the verification page to activate your account.</p>
                <p style='color: #666; font-size: 14px;'><strong>Note:</strong> This code will expire in 10 minutes.</p>
                
                <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #999; font-size: 12px;'>
                    <p>If you didn't request this code, please ignore this email.</p>
                </div>
            </div>
        ";
        
        $mail->AltBody = "Your verification code is: $code\n\nEnter this 6-digit code on the verification page to activate your account.\n\nThis code will expire in 10 minutes.";
        
        return $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>