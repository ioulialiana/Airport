<?php
/*we connect to the datbase*/
$servername = "mysql:host=localhost;dbname=air_ds";
$username = "root";
$password = "";

try {
    $databaseConnection = new PDO($servername, $username, $password);
    $databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    /*we retrieve the passenger's data*/
    $fromair = $_POST['fromair'] ?? '';
    $toair = $_POST['toair'] ?? '';
    $dateair = $_POST['dateair'] ?? '';
    $numtickair = $_POST['numtickair'] ?? '';

    $passengers = []; /*we create the array passsengers[]*/

    /* we loop through all of the possible passenger fields*/
    for ($i = 1; $i <= $numtickair; $i++) {
        $fnameKey = "passenger_{$i}_fname";
        $lnameKey = "passenger_{$i}_lname";
    
        if (isset($_POST[$fnameKey]) && isset($_POST[$lnameKey])) {
            /*we sanitize the data before storing it in the array*/
            $fname = htmlspecialchars($_POST[$fnameKey]);
            $lname = htmlspecialchars($_POST[$lnameKey]);
        
            /*we store the data in the passenger[] array*/
            $passengers[] = [
                'first_name' => $fname,
                'last_name' => $lname
            ];
        }
    }

    /* we get the already reserved seats*/
    $stmt = $databaseConnection->prepare("SELECT takenseats FROM reservations WHERE airdate = :dateair AND airstart = :fromair AND airend = :toair");
    $stmt->execute([
        ':dateair' => $dateair,
        ':fromair' => $fromair,
        ':toair' => $toair
    ]);
    
    $reservedSeats = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $seats = json_decode($row['takenseats'], true);
        if (is_array($seats)) {
            $reservedSeats = array_merge($reservedSeats, $seats);
        }
    }
    
    $reservedSeatsJson = json_encode($reservedSeats);
    
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="seatmap_style.css"><!--we connect to seatmap_style.css-->
    <title>Airplane Seat Map</title>
</head>
<body class="bodyseat">
        <p class="tick"> SEAT MAP<br><br>Number of tickets that you have selected:<?php echo $numtickair?> </p>
        <div class="seat-map">
            <form id="seatForm" action="./prices.php" method="POST"><!--after submitting the info we get redirected to prices.php-->
                <div id="seat-container"></div>
                <div id="selected-seats">Selected seats: None</div>

                <!-- we use hidden inputs to preserve the info for prices.php-->
                <input type="hidden" name="fromair" value="<?= $fromair?>">
                <input type="hidden" name="toair" value="<?= $toair?>">
                <input type="hidden" name="dateair" value="<?= $dateair?>">
                <input type="hidden" name="numtickair" value="<?= $numtickair?>">
                <input type="hidden" name="passengers" value="<?= htmlspecialchars(json_encode($passengers)) ?>">

                <button type="submit" id="submit-btn" class="submit-btn" disabled>Submit Selection</button>

            </form>
        </div>


    <script>

        const seatContainer = document.getElementById('seat-container');
        const selectedSeatsDisplay = document.getElementById('selected-seats');
        const submitBtn = document.getElementById('submit-btn');
        const form = document.getElementById('seatForm');
        const maxSeats = <?php echo $numtickair; ?>;
    
        /*we get the reserved seats from before*/
        const reservedSeats = <?php echo $reservedSeatsJson ?? '[]'; ?>;
    
        function createSeatMap() {
            /*we create the airplane's seat map dynamically*/
            /*we create 31 rows with 6 seats each*/

            for (let row = 1; row <= 31; row++) {
                const rowDiv = document.createElement('div');
                rowDiv.className = 'row';

                const rowNumber = document.createElement('div');
                rowNumber.className = 'row-number';
                rowNumber.textContent = row;
                rowDiv.appendChild(rowNumber);

                const leftSeats = document.createElement('div');/*we create the A,B,C side first*/
                leftSeats.className = 'seats';
                'ABC'.split('').forEach(letter => {
                    leftSeats.appendChild(createSeatElement(row, letter));
                });
                rowDiv.appendChild(leftSeats);

                const aisle = document.createElement('div');/*we create a gap between seats A,B,C and D,E,F*/
                aisle.className = 'aisle';
                rowDiv.appendChild(aisle);

                const rightSeats = document.createElement('div');/*and now we create the D,E,F side*/
                rightSeats.className = 'seats';
                'DEF'.split('').forEach(letter => {
                    rightSeats.appendChild(createSeatElement(row, letter));
                });

                rowDiv.appendChild(rightSeats);

            seatContainer.appendChild(rowDiv);
            }
        }

        function createSeatElement(row, letter) { /*we make the seat map interactive*/
            const seat = document.createElement('div');
            seat.className = 'seat';
        
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'seats[]';
            checkbox.value = `${row}${letter}`;
            checkbox.id = `${row}${letter}`;
        
            /* we check if the seat is reserved*/
            const seatId = `${row}${letter}`;
            if (reservedSeats.includes(seatId)) {
                checkbox.disabled = true;
                seat.classList.add('reserved-seat');
                checkbox.title = 'This seat is already reserved';
            }


            /*we set the prices for every seat*/
            if ([1, 11, 12].includes(row)) {
                checkbox.dataset.price = '20';
            } else if (row >= 2 && row <= 10) {
                checkbox.dataset.price = '10';
            } else {
                checkbox.dataset.price = '0';
            }
        
            const label = document.createElement('label');
            label.htmlFor = checkbox.id;
            label.textContent = letter;
        
            checkbox.addEventListener('change', (e) => {
                const checkedCheckboxes = document.querySelectorAll('input[name="seats[]"]:checked');
    
                /*we allow unchecking*/
                if (!e.target.checked) {
                    submitBtn.disabled = checkedCheckboxes.length !== maxSeats;
                    updateSelectedSeatsDisplay();
                    return;
                }
    
                /*we prevent users from selecting more than the number of tickets they've picked*/
                if (checkedCheckboxes.length > maxSeats) {
                    e.target.checked = false;
                    alert(`You can only select ${maxSeats} seat(s) for your ${maxSeats} ticket(s)`);/*sends an alert if he number is bigger*/
                    return;
                }
    
                submitBtn.disabled = checkedCheckboxes.length !== maxSeats;/*when the number of tickets is max the button is enabled again*/
                updateSelectedSeatsDisplay();
            });

            seat.appendChild(checkbox);
            seat.appendChild(label);
            return seat;
        }

        function updateSelectedSeatsDisplay() {/*we display on the screen which seats the user has selected*/
            const seats = Array.from(document.querySelectorAll('input[name="seats[]"]:checked'))
                .map(checkbox => checkbox.value)
                .sort((a, b) => {
                    const rowA = parseInt(a.match(/\d+/)[0]);
                    const rowB = parseInt(b.match(/\d+/)[0]);
                    return rowA - rowB || a.localeCompare(b);
                });
            
            selectedSeatsDisplay.textContent = `Selected seats: ${seats.join(', ') || 'None'}`;
        }

        function handleSubmission(event) {
            event.preventDefault();
            const seats = Array.from(document.querySelectorAll('input[name="seats[]"]:checked'))
                            .map(checkbox => checkbox.value);
            
            if (seats.length !== maxSeats) { /*we validate the seat count*/
                alert(`Please select exactly ${maxSeats} seat(s) for your ${maxSeats} ticket(s)`);
                return false;
            }

            const seatElements = document.querySelectorAll('input[name="seats[]"]:checked');
            let totalPrice = 0;/*we calculate the total price*/
            seatElements.forEach(seat => {
                totalPrice += parseInt(seat.dataset.price);
            });
            
            const priceInput = document.createElement('input');
            priceInput.type = 'hidden';
            priceInput.name = 'total_price';
            priceInput.value = totalPrice;
            form.appendChild(priceInput);

            /*we add hidden inputs for each seat's price*/
            seatElements.forEach((seat, index) => {
                const seatPriceInput = document.createElement('input');
                seatPriceInput.type = 'hidden';
                seatPriceInput.name = `seat_prices[${index}]`;
                seatPriceInput.value = seat.dataset.price;
                form.appendChild(seatPriceInput);
            });

            alert(`Successfully submitted seats: ${seats.join(', ')}`);
            
            form.submit();
        }

        form.addEventListener('submit', handleSubmission);

        createSeatMap();
    </script>
</body>
</html>