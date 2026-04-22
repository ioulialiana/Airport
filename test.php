<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* we connect to the database*/
$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

try {
    $databaseConnection = new PDO($servername, $username, $password);
    $databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        /*we retrieve the flight info that the user submitted*/
        $fromair = $_POST['fromair'] ?? '';
        $toair = $_POST['toair'] ?? '';
        $dateair = $_POST['dateair'] ?? '';
        $numtickair = $_POST['numtickair'] ?? '';
        $user = $_COOKIE['user'];

        /*we use the cookie to retrieve the user's first and last name from users*/
        $query = $databaseConnection->prepare("SELECT first, last FROM users WHERE user = ?");
        $query->execute([$_COOKIE['user']]);
        $userData = $query->fetch(PDO::FETCH_ASSOC);

        $fname = htmlspecialchars($userData['first'] ?? '');
        $lname = htmlspecialchars($userData['last'] ?? '');

        $stmt = $databaseConnection->prepare("SELECT * FROM reservations WHERE username = :user AND airdate = :airdate");
        $stmt->execute([':user' => $user, ':airdate' => $dateair]);

        $reservationCount = $stmt->rowCount();
         if($reservationCount > 0) {
            header('location: ./redirect.php');
            exit;
         }

    
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>

<!DOCTYPE html> <!--html:-->
<html>
     <head>
        <link rel="stylesheet" href="style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    </head>
    <body>
        <nav><!--navbar and sidebar-->
            <ul class="sidebar">
                <li onclick=hideSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></a></li>
                <li><a href="./Interface2.php">Login/Register</a></li>
                <li><a href="./Interface1.php">Home</a></li>
                <li><a href="./mytrips.php">My Trips</a></li>
                <li><a href="./Interface3.php">Logout</a></li>
            </ul>
            <ul class="navbar">
                <li><a href="Interface2.php">Login/Register</a></li>
                <li class="hideOnMobile"><a href="./Interface1.php">Home</a></li>
                <li class="hideOnMobile"><a href="./mytrips.php">My Trips</a></li>
                <li class="hideOnMobile"><a href="./Interface3.php">Logout</a></li>
                <li class="menu-button" onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>
            </ul>
        </nav>
            
    <p class="tick">Number of tickets that you have selected:<?php echo $numtickair?> </p>
    <h2 class="tick">Enter Passenger Details</h2>
    <h3 class="tick2">If you have not selected more than 1 tickets you can press "continue"<br>and proceed to the seat selection.</h3>


    <!-- if the user has selected more than 1 ticket they can input the other passengers' names and last names-->
    <!-- the user can't change their own name or last name, they are already autofilled-->
    <form id="passengerForm" method="POST" action="./seatmap.php"><!--after the input is submitted we get redirected to seatmap.php-->
        <div id="passengerContainer"></div>

        <!-- we store the hidden data: fromair, oair, dateair and numtickair -->
        <!-- the user can't see the flight info yet -->
        <input type="hidden" name="fromair" value="<?= $fromair?>">
        <input type="hidden" name="toair" value="<?= $toair?>">
        <input type="hidden" name="dateair" value="<?= $dateair?>">
        <input type="hidden" name="numtickair" value="<?= $numtickair?>">

        <button class="button" type="submit">Continue</button>

    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /*we get the number of passengers from the URL*/
            const urlParams = new URLSearchParams(window.location.search);
            const passengerCount = <?php echo $numtickair; ?> -1;
            
            const container = document.getElementById('passengerContainer');
            
            /*for every ticket the user picked, the program generates the same number of input fields minus 1(because one field belongs to the user themselves and it's already filled)*/
            /*we do the same for the name and the last name*/
            for (let i = 1; i <= passengerCount; i++) {
                if (i==1){
                    const passengerDiv = document.createElement('div');
                    passengerDiv.className = 'passenger-group';
                    passengerDiv.innerHTML = `
                    <label>First Name:
                        <input type="text" name="passenger_${i}_fname" 
                               pattern="[A-Za-z]{3,20}" 
                               title="3-20 English letters only" required
                               value="<?php echo $fname; ?>" readonly
                               >
                    </label><br><br>
                    <label>Last Name:
                        <input type="text" name="passenger_${i}_lname" 
                               pattern="[A-Za-z]{3,20}" 
                               title="3-20 English letters only" required
                               value= "<?php echo $lname; ?>" readonly
                               >
                    </label><br><br>`
                    ;
                    container.appendChild(passengerDiv);
                }


                const passengerDiv = document.createElement('div');
                passengerDiv.className = 'passenger-group';
                passengerDiv.innerHTML = `
                <br><br>
                    <h4>Passenger ${i}</h4>
                    <label>First Name:
                        <input type="text" name="passenger_${i}_fname" 
                               pattern="[A-Za-z]{3,20}" 
                               title="3-20 English letters only" required
                               >
                    </label><br><br>
                    <label>Last Name:
                        <input type="text" name="passenger_${i}_lname" 
                               pattern="[A-Za-z]{3,20}" 
                               title="3-20 English letters only" required>
                    </label><br><br>
                `;

                container.appendChild(passengerDiv);

            }
        });
        
    </script>

         <footer> <!--the footer-->
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d77656.07099835583!2d23.94233376955233!3d37.92790109326397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14a1901ad9e75c61%3A0x38b215df0aeeb3aa!2zzpTOuc61zrjOvc6uz4IgzpHOtc-Bzr_Ou865zrzOrc69zrHPgiDOkc64zrfOvc-Ozr0gzpXOu861z4XOuM6tz4HOuc6_z4IgzpLOtc69zrnOts6tzrvOv8-C!5e0!3m2!1sel!2sgr!4v1747514852200!5m2!1sel!2sgr" width="1000" height="170" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p class="info" >You can contact us at <a href="email@email.com">email@email.com</a> or call <a href="tel:123-456-7890">123-456-7890</a></p>
        </footer>

    </body>
</html>

