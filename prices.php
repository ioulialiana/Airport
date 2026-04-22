<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

$databaseConnection = new PDO($servername, $username, $password);
$databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* we retrieve all the data from the form*/ 
$fromair = $_POST['fromair'] ?? '';
$toair = $_POST['toair'] ?? '';
$dateair = $_POST['dateair'] ?? '';
$numtickair = $_POST['numtickair'] ?? '';
$seats = $_POST['seats'] ?? [];
$passengersJson = $_POST['passengers'] ?? '[]';
$seatPrices = $_POST['seat_prices'] ?? [];

/*we decode the passengers JSON data*/
$passengers = json_decode($passengersJson, true);
$seatsJson = json_encode($seats, true);

/*we get the user data from the cookie from before*/
$query = $databaseConnection->prepare("SELECT first, last FROM users WHERE user = ?");
$query->execute([$_COOKIE['user'] ?? '']);
$userData = $query->fetch(PDO::FETCH_ASSOC);

$fname = htmlspecialchars($userData['first'] ?? '');
$lname = htmlspecialchars($userData['last'] ?? '');

    $query = $databaseConnection->prepare("SELECT * FROM airports WHERE aircode = ?");
    $query->execute([$fromair]);
    $airdata = $query->fetch(PDO::FETCH_ASSOC);

    $airname = htmlspecialchars($airdata['airname'] ?? '');
    $aircode = htmlspecialchars($airdata['aircode'] ?? '');
    $airplatos = floatval($airdata['airplatos'] ?? 0);
    $airmikos = floatval($airdata['airmikos'] ?? 0);
    $airforos = intval($airdata['airforos'] ?? 0);

    $query = $databaseConnection->prepare("SELECT * FROM airports WHERE aircode = ?");
    $query->execute([$toair]);
    $airdata = $query->fetch(PDO::FETCH_ASSOC);

    $airnameend = htmlspecialchars($airdata['airname'] ?? '');
    $aircodeend = htmlspecialchars($airdata['aircode'] ?? '');
    $airplatosend = floatval($airdata['airplatos'] ?? 0);
    $airmikosend = floatval($airdata['airmikos'] ?? 0);
    $airforosend = intval($airdata['airforos'] ?? 0);

    $foros = $airforos + $airforosend;

    /*we calcutate the distance of the two chosen airports using the haversine formula*/
    function calculateDistance($lat1, $lon1, $lat2, $lon2, $unit = 'km') {
        
        $R = 6371;
        
        $theta1 = deg2rad($lat1);
        $theta2 = deg2rad($lat2);
        $delta_theta = deg2rad($lat2 - $lat1);
        $delta_phi = deg2rad($lon2 - $lon1);
    
        /*haversine formula*/
        $a = sin($delta_theta/2) * sin($delta_theta/2) + 
            cos($theta1) * cos($theta2) * 
            sin($delta_phi/2) * sin($delta_phi/2);
    
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $R * $c;
        return $distance;
    }

    $user = $_COOKIE['user'];


    /*we calculate the total cost of the flight*/
    $flightcost = 0;
    $fincost = 0;
    for( $i = 1; $i <= $numtickair; $i++){
        $flightcost = calculateDistance($airplatos, $airmikos, $airplatosend, $airmikosend) / 10;
        $ticketcost = $foros + $flightcost + ($seatPrices[$i] ?? 0);
        $fincost += $ticketcost;

    }

    $query = $databaseConnection->prepare("SELECT * FROM users WHERE user = ?");
    $query->execute([$user]);
    $result=$query->rowCount();

    $sql= "INSERT INTO reservations(airstart, airend, airdate, numtickets, tax, flight_cost, ticket_cost, fin_cost, extraname,takenseats , username)VALUES(:airstart, :airend, :airdate, :numtickets, :tax, :flight_cost, :ticket_cost, :fin_cost, :passengers, :seats, :username)";
    $stmt = $databaseConnection->prepare($sql);

    $stmt->bindParam(':airstart', $fromair);
    $stmt->bindParam(':airend', $toair);
    $stmt->bindParam(':airdate', $dateair);
    $stmt->bindParam(':numtickets', $numtickair);
    $stmt->bindParam(':tax', $foros);
    $stmt->bindParam(':flight_cost', $flightcost);
    $stmt->bindParam(':ticket_cost', $ticketcost);
    $stmt->bindParam(':fin_cost', $fincost);
    $stmt->bindParam(':passengers', $passengersJson);
    $stmt->bindParam(':seats', $seatsJson);
    $stmt->bindParam(':username', $user);

    try {
        $stmt->execute();
        /*we check if the insert was successful*/
        if ($stmt->rowCount() > 0) {
            $reservationId = $databaseConnection->lastInsertId();
        } else {
            throw new Exception("Failed to insert reservation");
        }
        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    </head>
    <body>
        <nav>
            <ul class="sidebar">
                <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
                <li><a href="">Home</a></li>
                <li><a href="./mytrips.php">My Trips</a></li>
                <li><a href="./Interface2.php">Login/Register</a></li>
                <li><a href="./logoutfile.php"></a>Logout</li>
            </ul>
            <ul class="navbar">
                <li><a href="">Home</a></li>
                <li class="hideOnMobile"><a href="./mytrips.php">My Trips</a></li>
                <li class="hideOnMobile"><a href="./Interface2.php">Login/Register</a></li>
                <li class="hideOnMobile"><a href="./logoutfile.php">Logout</a></li>
                <li class="menu-button" onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>
            </ul>
        </nav>

        <!--we generate a summary of all the information that is important for the reservation-->
        <main class="final">
            <h1>Booking Summary</h1>
            
            
            <div class="user-details">
                <h2>Booked By</h2>
                <p><?= $fname ?> <?= $lname ?></p>
            </div>
            
            <div class="flight-details">
                <h2>Flight Details</h2>
                <p><strong>From:</strong> <?= htmlspecialchars($fromair) ?></p>
                <p><strong>To:</strong> <?= htmlspecialchars($toair) ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($dateair) ?></p>
            </div>

            <div class="passenger-details">
                <h2>Passenger Details</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Passenger</th>
                            <th>Name</th>
                            <th>Seat</th>
                            <th>Seat Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($passengers as $index => $passenger): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($passenger['first_name']) ?> <?= htmlspecialchars($passenger['last_name']) ?></td>
                            <td><?= htmlspecialchars($seats[$index] ?? 'Not assigned') ?></td>
                            <td><?= $seatPrices[$index] ?? 0 ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="price-summary">
                <h2>Total Price: $<?= number_format($fincost, 2) ?></h2>
            </div>

            <form action="./mytrips.php" method="POST" class="conf">
         <!--        <input type="hidden" name="fromair" value="<?= htmlspecialchars($fromair) ?>">
                <input type="hidden" name="toair" value="<?= htmlspecialchars($toair) ?>">
                <input type="hidden" name="dateair" value="<?= htmlspecialchars($dateair) ?>">
                <input type="hidden" name="numtickair" value="<?= htmlspecialchars($numtickair) ?>">
                <input type="hidden" name="seats" value="<?= htmlspecialchars(json_encode($seats)) ?>">
                <input type="hidden" name="passengers" value="<?= htmlspecialchars(json_encode($passengers)) ?>">
                <input type="hidden" name="fincost" value="<?= $fincost ?>">
                 -->


                <button type="submit" class="regButton">Confirm the transaction</button>


            </form>
        </main>

        <footer>
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d77656.07099835583!2d23.94233376955233!3d37.92790109326397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14a1901ad9e75c61%3A0x38b215df0aeeb3aa!2zzpTOuc61zrjOvc6uz4IgzpHOtc-Bzr_Ou865zrzOrc69zrHPgiDOkc64zrfOvc-Ozr0gzpXOu861z4XOuM6tz4HOuc6_z4IgzpLOtc69zrnOts6tzrvOv8-C!5e0!3m2!1sel!2sgr!4v1747514852200!5m2!1sel!2sgr" width="1000" height="170" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p class="info">You can contact us at <a href="email@email.com">email@email.com</a> or call <a href="tel:123-456-7890">123-456-7890</a></p>
        </footer>
        
        <script>
            function showSidebar() {
                const sidebar = document.querySelector('.sidebar');
                sidebar.style.display = 'flex';
            }
            function hideSidebar() {
                const sidebar = document.querySelector('.sidebar');
                sidebar.style.display = 'none';
            }
        </script>
    </body>
</html>