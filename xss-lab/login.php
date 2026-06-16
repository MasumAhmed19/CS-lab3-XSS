<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if (($user === 'victim' && $pass === '1234') || ($user === 'attacker' && $pass==='1234')) {
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crime Reporting - Login</title>
    <style>
        body { font-family: Arial; background-color: #f5f5f5; padding: 20px; }
        .container { max-width: 400px; margin: 50px auto; background: white; padding: 20px; border-radius: 5px; }
        h2 { color: #333; }
        input { padding: 8px; margin: 8px 0; width: 100%; box-sizing: border-box; }
        input[type="submit"] { background-color: #007bff; color: white; cursor: pointer; }
        input[type="submit"]:hover { background-color: #0056b3; }
        p { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Crime Reporting System</h2>
        <p>Login to view and report crimes</p>
        <form method="POST">
            Username: <input type="text" name="username" placeholder="victim or attacker"><br>
            Password: <input type="password" name="password"><br>
            <input type="submit" value="Login">
        </form>
        <?php if (isset($error)) echo "<p>$error</p>"; ?>
    </div>
</body>
</html>
