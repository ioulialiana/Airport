<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css"> <!-- we link interface1.php to style.css-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    </head>
    <body onload="airports()">
        <nav> <!-- we create the navbar and the sidebar-->
            <ul class="sidebar"> <!-- if the screen size is less than the navbar is visible and the options in the navbar disappear-->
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
        <br>
        <main>
            <h1>You have already booked a flight at this date.</h1>
            <p class="logReg">Click<a href="./Interface1.php"> here </a>to <plank>return to the Home Page.</plank></p><!-- if the user tries to boon in a date he has chosen before, he can go back to interface1.php-->

        </main>

        <footer> <!-- we create the footer, with the contact info(email and telephone number) and the map-->
            <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d77656.07099835583!2d23.94233376955233!3d37.92790109326397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14a1901ad9e75c61%3A0x38b215df0aeeb3aa!2zzpTOuc61zrjOvc6uz4IgzpHOtc-Bzr_Ou865zrzOrc69zrHPgiDOkc64zrfOvc-Ozr0gzpXOu861z4XOuM6tz4HOuc6_z4IgzpLOtc69zrnOts6tzrvOv8-C!5e0!3m2!1sel!2sgr!4v1747514852200!5m2!1sel!2sgr" width="1000" height="170" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p class="info" >You can contact us at <a href="email@email.com">email@email.com</a> or call <a href="tel:123-456-7890">123-456-7890</a></p>
        </footer>

    </body>

    <script> /* we insert the javascript functions for interface1 */

        $(function offbutton(){ /* keeps the submit button disabled in the beginning*/
            document.getElementById("submit").disabled = true;
        });

        function showSidebar(){ /* shows the sidebar */
            const sidebar = document.querySelector('.sidebar');
            sidebar.style.display = 'flex';
        }

        function hideSidebar(){ /* hides the sidebar */
            const sidebar = document.querySelector('.sidebar');
            sidebar.style.display = 'none';
        }

    </script>

</html>
