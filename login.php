<?php
include 'db.php';
session_start();

$msg = "";
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Vulnerable Query: SQL Injection-এর জন্য
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['role'] = $row['role']; 
        $_SESSION['username'] = $row['username'];
        
        $msg = "<div class='success-msg'>Login Successful! Welcome " . htmlspecialchars($row['role']) . "</div>";
    } else {
        $msg = "<div class='error-msg'>Invalid Credentials!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Portal - Login</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #e9ecef; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 2.5rem; border-radius: 10px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); width: 100%; max-width: 350px; }
        h2 { text-align: center; color: #1f2937; margin-bottom: 1.5rem; font-weight: 600; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.5rem; color: #4b5563; font-size: 0.9rem; }
        input[type="text"], input[type="password"] { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; outline: none; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="password"]:focus { border-color: #3b82f6; }
        input[type="submit"] { width: 100%; padding: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; font-weight: 500; transition: background 0.3s; }
        input[type="submit"]:hover { background: #2563eb; }
        .success-msg { color: #059669; text-align: center; margin-top: 1rem; font-weight: 500; background: #d1fae5; padding: 10px; border-radius: 6px; }
        .error-msg { color: #dc2626; text-align: center; margin-top: 1rem; font-weight: 500; background: #fee2e2; padding: 10px; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Portal Login</h2>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password">
            </div>
            <input type="submit" name="login" value="Sign In">
        </form>
        <?php echo $msg; ?>
    </div>
</body>
</html>