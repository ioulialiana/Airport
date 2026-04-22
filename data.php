<?php

/* connects to the server */
$servername ="mysql:host=localhost;dbname=air_ds";
$username ="root";
$password ="";

$databaseConnection = new PDO($servername, $username, $password);
$databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if($_SERVER["REQUEST_METHOD"]=="POST"){

    /* collects the data that the user inserted in interface2.php*/
    $fname = $_POST['first'];
    $lname = $_POST['last'];
    $user = $_POST['user'];
    $pass = $_POST['pwd'];
    $email = $_POST['mail'];

    /*checks if the info already exists*/
    $query = $databaseConnection->prepare("SELECT * FROM users WHERE user = ?");
    $query->execute([$user]);
    $result=$query->rowCount();

    if ($result>0){ /* if the username exists we get redirected to Interface2.php*/
        echo "Username already exists";
        header('Location: ./Interface2?error=username_exists');
        exit;
    }


    /* if it doesn't exist the data is stored in the database as a new user*/
    $sql= "INSERT INTO users(first, last, user, pwd, mail)VALUES(:fname,:lname,:user,:pass,:email)";
    $stmt = $databaseConnection->prepare($sql);

    $stmt->bindParam(':fname', $fname);
    $stmt->bindParam(':lname', $lname);
    $stmt->bindParam(':user', $user);
    $stmt->bindParam(':pass', $pass);
    $stmt->bindParam(':email', $email);

    /* if there is any error we get redirected to login.php, else we get redirected to interface2.php*/ 
    if($stmt->execute()){
        header('Location: ./login.php');
        exit;
    }else{
        header('Location: ./Interface2.php');
        exit;
    }
}
?>