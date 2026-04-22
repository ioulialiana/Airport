<?php

$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

$databaseConnection = new PDO($servername, $username, $password);
$databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if($_SERVER["REQUEST_METHOD"] == "POST") { /*if the form method was post:*/
    /*we get the user (username from login.php) and pwp (password from login.php)*/
    $user = $_POST['user'];
    $pass = $_POST['pwd'];

    /*checks if the username and password exists in the database*/
    $query = $databaseConnection->prepare("SELECT * FROM users WHERE user = ? AND pwd = ?");
    $query->execute([$user, $pass]);
    $result = $query->rowCount();

    if ($result > 0) { /*if the login is successful we set the cookie 'user' with the username*/
        $cookie_name = "user";
        $cookie_value = $user;
        $cookie_expiry = time() + (86400 * 30); /*the cookie wil be auto-deleted in 30 days */
        $cookie_path = "/";
        
        setcookie($cookie_name, $cookie_value, $cookie_expiry, $cookie_path);
        
        header('Location: ./Interface1.php'); /*we get redirected to Interface1.php*/
        exit;
    } else {
        /*if the login is unsuccessful we get redirected to login.php*/
        header('Location: ./login.php');
        exit;
    }
}
?>