<?php

error_reporting(0);

$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

try {
    $conn = new PDO($servername, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    /* die(json_encode(['success' => false, 'message' => "Connection failed"])); */
}

/*we get all flight details from POST*/
$flight_date = $_POST['date'] ?? '';
$flight_start = $_POST['start'] ?? '';
$flight_end = $_POST['end'] ?? '';


$user = $_COOKIE['user'];

try {
    /*we delete the reservation using the fieldsairdate, airstart, airend and username*/
    $stmt = $conn->prepare("DELETE FROM reservations 
                          WHERE username = :username
                          AND airdate = :date
                          AND airstart = :start
                          AND airend = :end");
                          
    $stmt->execute([
        ':username' => $user,
        ':date' => $flight_date,
        ':start' => $flight_start,
        ':end' => $flight_end
    ]);
    
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Database error: " . $e->getMessage()]);
}

header('Location: ./mytrips.php'); /*we get redirected back to mytrips.php*/
exit();

?>