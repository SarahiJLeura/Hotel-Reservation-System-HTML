<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link href="/hotel_reservaciones/assets/css/headerAndFooter.css" rel="stylesheet" type="text/css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Header</title>
    </head>
    <body>

        <header id="navbar" class="navbar">
            <div class="logo">SERENETY BAY</div>
            <nav>
                <ul class="nav-links" id="nav-links">
                    <li><a href="/hotel_reservaciones/index.php">HOME</a></li>
                    <li><a href="/hotel_reservaciones/about.php">ABOUT</a></li>
                    <li class="dropdown" onclick="toggleDropdown(event, this)">
                        <a class="dropbtn" id="img-btn-rooms">
                            <div>ROOMS & SUITS</div>
                            <div class="icon drop-rooms"></div> 
                        </a>
                        <ul class="dropdown-content">
                            <li><a href="rooms.php#room1">Rooms 01</a></li>
                            <li><a href="rooms.php#room2">Rooms 02</a></li>
                            <li><a href="rooms.php#single">Single Room</a></li>
                        </ul>
                    </li>
                    <li><a href="/hotel_reservaciones/contact.php">CONTACT</a></li>
                    <li class="login-btn" id="login-container">
                        <!--Contenido desde el javascript-->
                    </li>
                </ul>
            </nav>
            <div class="hamburger" id="img-btn-burger" onclick="toggleMenu()">
                <img src="/hotel_reservaciones/assets/multimedia/pictures/icons/menu.svg" alt="Hamburger Menu">
            </div>
        </header>

        <script src="/hotel_reservaciones/assets/js/main.js"></script>
        <script>
            
            window.addEventListener('scroll', function() {
                var navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            /**
             * EVENTOS PARA EL MENU
             */
            function toggleMenu() {
                document.getElementById('nav-links').classList.toggle('active');
            }

            function toggleDropdown(event, element) {
                event.stopPropagation();
                element.classList.toggle('active');
            }
        </script>
        
    </body>
</html>