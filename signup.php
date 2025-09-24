<?php

    include("connection.php");
    include("functions.php");

    $user_data = check_login($connection);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
</head>
<body>
    <form method="POST">
        <h2>Signup</h2>
        <input type="text" name="username"><br><br>
        <input type="password" name="password"><br><br>
        <input type="submit" value="Login"><br><br>
        <a href="login.php">Login</a> 
    </form>    
</body>
</html>
