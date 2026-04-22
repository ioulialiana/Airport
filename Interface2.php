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
                <li><a href="">Login/Register</a></li>
                <li><a href="./Interface1.php">Home</a></li>
                <li><a href="./mytrips.php">My Trips</a></li>
                <li><a href="./logoutfile.php">Logout</a></li>
            </ul>
            <ul class="navbar">
                <li><a href="">Login/Register</a></li>
                <li class="hideOnMobile"><a href="./Interface1.php">Home</a></li>
                <li class="hideOnMobile"><a href="./mytrips.php">My Trips</a></li>
                <li class="hideOnMobile"><a href="./logoutfile.php">Logout</a></li>
                <li class="menu-button" onclick=showSidebar()><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="red"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg></a></li>
            </ul>
        </nav>

        <main>
            <h3 class="title">Register:</h3>

            <form action="./data.php" method="post"> <!-- when the info is submitted we are redirected to data.php-->
                <!-- input fields for the name, last name, username, passcode and email of the user -->
                <label for="Name">Name:</label>
                <input required type="text" id="Name" name="first" pattern="[A-Za-z]{}" placeholder="Type here..."><br><br>
                
                <label for="Last Name">Last Name:</label>
                <input required type="text" id="Last Name" name="last" pattern="[A-Za-z]{}" placeholder="Type here..."><br><br>
                
                <label for="Username">Username:</label>
                <input required type="text" id="Username" name="user" placeholder="Type here..."><br><br>
                
                <label for="Password">Password:</label>
                <input required type="password" id="pwd" name="pwd" pattern="[A-Za-z0-9](?=.*[0-9]).{4,10}" placeholder="Type here...">
                <svg class="eye" onclick=passVisibility() xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="30px" fill="black"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>
                <br><br>

                <label for="E-mail">E-mail:</label>
                <input required type="email" id="email" name="mail" placeholder="Type here..."><br><br><br>

                <button class="regButton" required type="submit" value="submit">Register</button>
            </form>

            <p class="logReg">Are you already registed? Click<a href="./login.php"> here </a>to <plank>login menu.</plank></p> <!-- if the user is already logged in they can redirect themselves to login.php -->
            
        </main>

        <footer>
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d77656.07099835583!2d23.94233376955233!3d37.92790109326397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14a1901ad9e75c61%3A0x38b215df0aeeb3aa!2zzpTOuc61zrjOvc6uz4IgzpHOtc-Bzr_Ou865zrzOrc69zrHPgiDOkc64zrfOvc-Ozr0gzpXOu861z4XOuM6tz4HOuc6_z4IgzpLOtc69zrnOts6tzrvOv8-C!5e0!3m2!1sel!2sgr!4v1747514852200!5m2!1sel!2sgr" width="1000" height="170" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p class="info" class="info">You can contact us at <a href="email@email.com">email@email.com</a> or call <a href="tel:123-456-7890">123-456-7890</a></p>
        </footer>
        
    </body>

    <script> /* javascript: */

    /*sidebar and navbar functions as shown in interface1.php*/
        function showSidebar(){
            const sidebar = document.querySelector('.sidebar');
            sidebar.style.display = 'flex';
        }

        function hideSidebar(){
            const sidebar = document.querySelector('.sidebar');
            sidebar.style.display = 'none';
        }

        /* it makes the passcode visible or invisible when the "eye" button next to the input field is pressed*/
        function passVisibility() {
            var x = document.getElementById("pwd");
            if (x.type === "password") {
                x.type = "text";
            } else {
            x.type = "password";
            }
        }
        
    </script>
</html>

