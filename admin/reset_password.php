<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$error = '';
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Invalid request.");
}

$conn = get_db_connection();

// Verify Token
$stmt = mysqli_prepare($conn, "SELECT email FROM password_reset_tokens WHERE token = ? AND expires_at > NOW()");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$row = mysqli_fetch_assoc($result)) {
    $error = "Invalid or expired token.";
} else {
    $email = $row['email'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            // Update Password (Still plain text as per existing project style)
            $update = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE email = ?");
            mysqli_stmt_bind_param($update, "ss", $password, $email);
            
            if (mysqli_stmt_execute($update)) {
                // Delete Token
                $delete = mysqli_prepare($conn, "DELETE FROM password_reset_tokens WHERE email = ?");
                mysqli_stmt_bind_param($delete, "s", $email);
                mysqli_stmt_execute($delete);

                $message = "Password reset successfully! <a href='login.php'>Login here</a>";
            } else {
                $error = "Error updating password.";
            }
        }
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #666; }
        input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 0.75rem; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #218838; }
        .error { color: red; text-align: center; margin-bottom: 1rem; }
        .success { color: green; text-align: center; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Reset Password</h2>
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($message): ?>
            <div class="success"><?php echo $message; ?></div>
        <?php else: ?>
            <?php if(!$error): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit">Reset Password</button>
            </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
