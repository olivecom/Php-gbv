<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

// Only allow registration if logged in as super_admin, OR if system is empty (setup mode)
// For simplicity in this demo, we allow self-registration or public reg if no admins exist
// But let's restrict it to logged in users mostly.
$can_register = false;
$conn = get_db_connection();

// Check if any admin exists
$check_admin = mysqli_query($conn, "SELECT COUNT(*) as count FROM admins");
$row = mysqli_fetch_assoc($check_admin);
if ($row['count'] == 0) {
    $can_register = true; // Allow first admin
} elseif (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] == 'super_admin') {
    $can_register = true;
} else {
    $can_register = false; 
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $can_register) {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password']; 
    $role = sanitize_input($_POST['role']);

    // Check if username exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        $error = "Username already exists.";
    } else {
        // Insert new admin
        $insert = mysqli_prepare($conn, "INSERT INTO admins (username, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert, "ssss", $username, $email, $password, $role);
        
        if (mysqli_stmt_execute($insert)) {
            $message = "Admin registered successfully! <a href='login.php'>Login here</a>";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 8px; width: 350px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        input, select { width: 100%; margin-bottom: 1rem; padding: 0.5rem; }
        button { width: 100%; padding: 0.75rem; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Register Admin</h2>
        <?php if($message) echo "<p style='color:green'>$message</p>"; ?>
        <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
        
    <?php if ($can_register): ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Email</label>
            <input type="email" name="email" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <label>Role</label>
            <select name="role">
                <option value="moderator">Moderator</option>
                <option value="super_admin">Super Admin</option>
            </select>
            
            <button type="submit">Register</button>
        </form>
        <?php else: ?>
            <p style="text-align:center; color:#666;">Registration is restricted to Super Admins.</p>
        <?php endif; ?>
        <br>
        <a href="login.php">Back to Login</a>
    </div>
</body>
</html>
