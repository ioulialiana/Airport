<?php

error_reporting(0);

/*we connect to the database*/
$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

try {
    $conn = new PDO($servername, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}


/*we check if the the cookie exists and then we assign it to 'user'*/
$user = isset($_COOKIE['user']) ? $_COOKIE['user'] : '';
$cookie = isset($_COOKIE['user']) ? 'true' : 'false';

if(empty($user)) {
    die("User not logged in");
}

/*we retrieve the data we need from reservations*/
$stmt = $conn->prepare("SELECT * FROM reservations WHERE username = :user ORDER BY airdate");
$stmt->execute([':user' => $user]);

$allFlights = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*we fetch the info we need from users*/
$stmt = $conn->prepare("SELECT first,last FROM users WHERE user = :user");
$stmt->execute([':user' => $user]);

$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if ($userData) {/*if useData exists we store the data and sanitize it*/
    $firstName = htmlspecialchars($userData['first']);
    $lastName = htmlspecialchars($userData['last']);
} else {
    echo "User not found"; /*else we send this message*/
}

$flightOptions = []; /*we create the array flightOptios[]*/
foreach ($allFlights as $index => $flight) {/*for each flight we create a 'uniquekey' and a label to display th einfo we need*/ 
    $uniqueKey = htmlspecialchars(json_encode([
        'date' => $flight['airdate'],
        'start' => $flight['airstart'],
        'end' => $flight['airend'],
        'numtickets' => $flight['numtickets'],
        'flight_cost' => $flight['flight_cost']
    ]));
    
    $flightOptions[] = [/*we store the data in flightOptions[]*/
        'uniqueKey' => $uniqueKey,
        'label' => "Flight " . ($index + 1) . ": " . $flight['airstart'] . " to " . $flight['airend'] . " (" . date('M j, Y', strtotime($flight['airdate'])) . ")"
    ];
}

?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    </head>
    <body onload="airports()">
        <nav>
            <ul class="sidebar">
                <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
                <li><a href="./mytrips.php">My Trips</a></li>
                <li><a href="./Interface1.php">Home</a></li>
                <li><a href="./Interface2.php">Login/Register</a></li>
                <li><a href="./logoutfile.php">Logout</a></li>
            </ul>
            <ul class="navbar">
                <li><a href="./mytrips.php">My Trips</a></li>
                <li class="hideOnMobile"><a href="./Interface1.php">Home</a></li>
                <li class="hideOnMobile"><a href="./Interface2.php">Login/Register</a></li>
                <li class="hideOnMobile"><a href="./logoutfile.php">Logout</a></li>
                <li class="menu-button" onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>
            </ul>
        </nav>
        <br>
        <main>
            <h1>My Flight Reservations</h1>
            
            <div class="welcome-message"><!-- we create a welcome message with user's name -->
                <p>Welcome, <?= $firstName ?> <?= $lastName ?>!</p>
            </div>

            <div class="cancellation-section"><!--we create a select option, so that the user can choose which flight he wants to cancel-->
                <h2>Cancel a Flight</h2>
                <div class="cancellation-controls">
                    <select id="flightSelect" class="flight-select">
                        <option value="" selected disabled>Select a flight to cancel:</option>
                        <?php foreach ($flightOptions as $option): ?>
                        <option value="<?= $option['uniqueKey'] ?>">
                        <?= $option['label'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button id="cancelBtn" class="cancel-button" disabled>Cancel Flight</button>
                </div>

                <div id="confirmationMsg" class="confirmation-message warning"><!--we also create a confirmation button in ccase the user changed their minds-->
                    Are you sure you want to cancel this flight? This action cannot be undone.
                </div>

            </div>
            

            <!--we display all of the users' flights--->
            <?php if(empty($allFlights)): ?>
                <div class="no-flights"><!-- if allflights is empty we display this message: -->
                    <p>You don't have any flight reservations yet.</p>
                    <a href="./Interface1.php" class="button">Book a Flight</a>
                </div>
            <?php else: ?> <!-- if allflights isn't empty for every flight we generate the information we need -->
                <?php foreach($allFlights as $index => $flight): ?>
                    <div class="flight-card" id="flight-<?= $flight['id'] ?>">
                        <div class="flight-header">
                            <h2>Flight <?= $index + 1 ?>: <?= htmlspecialchars($flight['airstart']) ?> to <?= htmlspecialchars($flight['airend']) ?></h2>
                            <span class="flight-date"><?= date('F j, Y', strtotime($flight['airdate'])) ?></span>
                        </div>
                        <div class="flight-details">
                            <div class="detail-group">
                                <span class="detail-label">Departure:</span>
                                <span><?= htmlspecialchars($flight['airstart']) ?></span>
                            </div>
                            <div class="detail-group">
                                <span class="detail-label">Arrival:</span>
                                <span><?= htmlspecialchars($flight['airend']) ?></span>
                            </div>
                            <div class="detail-group">
                                <span class="detail-label">Tickets:</span>
                                <span><?= htmlspecialchars($flight['numtickets']) ?></span>
                            </div>
                            <div class="detail-group">
                                <span class="detail-label">Flight Cost:</span>
                                <span>$<?= number_format($flight['flight_cost'], 2) ?></span>
                            </div>
                            <div class="detail-group">
                                <span class="detail-label">Ticket Cost:</span>
                                <span>$<?= number_format($flight['ticket_cost'], 2) ?></span>
                            </div>
                            <div class="detail-group">
                                <span class="detail-label">Taxes:</span>
                                <span>$<?= number_format($flight['tax'], 2) ?></span>
                            </div>
                            <div class="detail-group">
                                <span class="detail-label">Total Cost:</span>
                                <span>$<?= number_format($flight['fin_cost'], 2) ?></span>
                            </div>
                        </div>
                        
                        <?php if(!empty($flight['extraname'])): ?>
                            <div class="passengers-list">
                                <h3>Passengers</h3>
                                <?php 
                                    $passengers = json_decode($flight['extraname'], true);
                                    if(json_last_error() === JSON_ERROR_NONE && is_array($passengers)):
                                ?>
                                    <ul>
                                        <?php foreach($passengers as $passenger): ?>
                                            <li>
                                                <?= htmlspecialchars($passenger['first_name'] ?? '') ?> 
                                                <?= htmlspecialchars($passenger['last_name'] ?? '') ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>Passenger information not available</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>

        <footer>
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d77656.07099835583!2d23.94233376955233!3d37.92790109326397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14a1901ad9e75c61%3A0x38b215df0aeeb3aa!2zzpTOuc61zrjOvc6uz4IgzpHOtc-Bzr_Ou865zrzOrc69zrHPgiDOkc64zrfOvc-Ozr0gzpXOu861z4XOuM6tz4HOuc6_z4IgzpLOtc69zrnOts6tzrvOv8-C!5e0!3m2!1sel!2sgr!4v1747514852200!5m2!1sel!2sgr" width="1000" height="170" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p class="info" >You can contact us at <a href="email@email.com">email@email.com</a> or call <a href="tel:123-456-7890">123-456-7890</a></p>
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
            document.addEventListener('DOMContentLoaded', function() {
                const flightSelect = document.getElementById('flightSelect');
                const cancelBtn = document.getElementById('cancelBtn');
                const confirmationMsg = document.getElementById('confirmationMsg');
                let selectedFlightId = null;
                
            /*enables or disables the button based on the selection*/
            flightSelect.addEventListener('change', function() {
                    selectedFlightId = this.value;
                    cancelBtn.disabled = !selectedFlightId;
                    confirmationMsg.style.display = 'none';
            });
                
            cancelBtn.addEventListener('click', function() {
                if (!selectedFlightId) return;
    
                /*we show the confirmation message*/
                confirmationMsg.style.display = 'block';
    
                /*we confirm the cancellation*/
                if (confirm('Are you sure you want to cancel this flight? This action cannot be undone.')) {
                    cancelFlight(selectedFlightId);
                }
            });
                
                function cancelFlight(flightUniqueKey) {
                    try {

                    const flightData = JSON.parse(flightUniqueKey);
        
                    /*we create a hidden form*/
                    var form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'cancel.php';
                    form.style.display = 'none';

                    /*we store all of the flight details as hidden inputs*/
                    for (var key in flightData) {
                        if (flightData.hasOwnProperty(key)) {
                            var input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = key;
                            input.value = flightData[key];
                            form.appendChild(input);
                        }
                    }

                    /*we add username*/
                    var userInput = document.createElement('input');
                    userInput.type = 'hidden';
                    input.name = 'username';
                    input.value = '<?= $user ?>';
                    form.appendChild(userInput);

                    /* the form is submitted*/
                    document.body.appendChild(form);
                    form.submit();
                    } catch (e) {
                        console.error('Error processing flight cancellation:', e);
                        alert('An error occurred while processing your cancellation.');
                    }
                }  
            });
        </script>
        
    </body>
</html>