<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h1>Welcome to the Site</h1>

<p>Please login or signup to continue.</p>

<a href="login.php">
    <button>Login</button>
</a>

<a href="signup.php">
    <button>Signup</button>
</a>

</body>
</html>