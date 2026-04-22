<?php

$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

$databaseConnection = new PDO($servername, $username, $password);
$databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_COOKIE['user'])) { /*if the user COOKIE exists we get redirected to interface2, else we get redirected to interfac1*/
    header('location: ./Interface2.php');
    exit;
} else {
    header('location: ./Interface1.php');
    exit;
}

?>