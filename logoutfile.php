<?php

$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

$databaseConnection = new PDO($servername, $username, $password);
$databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* we clear all cookies*/
if (isset($_SERVER['HTTP_COOKIE'])) {
    $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
    foreach ($cookies as $cookie) {
        $segments = explode('=', trim($cookie), 2); // Limit to 2 parts
        $user = $segments[0];
        
        /*we delete with same parameters as the original cookie*/
        setcookie($user, '', [
            'expires' => time() - 3600,
            'path' => '/',   
            'domain' => $_SERVER['HTTP_HOST'], 
            'secure' => isset($_SERVER['HTTPS']), 
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    
}

echo '<meta http-equiv="refresh" content="0;url=./login.php">';
header('Location: ./fornow.php');/*we get redirected to fornow.php*/
exit;

?>