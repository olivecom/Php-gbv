<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize_input($_POST['email']);
    $conn = get_db_connection();

    // Check if email exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Generate Token
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Delete old tokens for this email
        $delete = mysqli_prepare($conn, "DELETE FROM password_reset_tokens WHERE email = ?");
        mysqli_stmt_bind_param($delete, "s", $email);
        mysqli_stmt_execute($delete);

        // Store Token
        $insert = mysqli_prepare($conn, "INSERT INTO password_reset_tokens (email, token, expires_at) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($insert, "sss", $email, $token, $expires);
        
        if (mysqli_stmt_execute($insert)) {
            // "Send" Email (Simulated)
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
            
            // Log to file for demo
            $log_entry = "[" . date("Y-m-d H:i:s") . "] Reset link for $email: $reset_link\n";
            file_put_contents("reset_links.log", $log_entry, FILE_APPEND);

            $message = "If that email is registered, a reset link has been sent. (Check admin/reset_links.log for the link in this demo)";
        } else {
            $error = "An error occurred. Please try again later.";
        }
    } else {
        // Obfuscate if user exists or not
        $message = "If that email is registered, a reset link has been sent.";
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #666; }
        input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 0.75rem; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #0056b3; }
        .error { color: red; text-align: center; margin-bottom: 1rem; }
        .success { color: green; text-align: center; margin-bottom: 1rem; }
        .links { text-align: center; margin-top: 1rem; font-size: 0.9rem; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Forgot Password</h2>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($message): ?>
            <div class="success"><?php echo $message; ?></div>
        <?php endif; ?>
        <p style="color:#666; font-size:0.9rem; text-align:center;">Enter your email address and we'll send you a link to reset your password.</p>
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">Send Reset Link</button>
        </form>
        <div class="links">
            <a href="login.php">Back to Login</a>
        </div>
    </div>
</body>
</html>
