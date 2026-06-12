<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link href="assets/css/home.css" rel="stylesheet" type="text/css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>FINAL PROJECT SISTEMA RESERVACIONES HOTEL</title>
    </head>
    <body>
        <?php include 'header.php'; ?>

        <div class="container-contenido-index">

            <div class="container-part1">
                <img id="img-home-1" src="assets/multimedia/pictures/rooms/home-page-2.jpg" width= 100%; height= 800px;>
                <div class="overlay"></div>
                <div class="contenido">
                    <div class="subPart1">THIS IS SERENETY BAY HOTEL</div>
                    <h1>SUPERIOR HOTEL IN WORLD</h1>
                    <div id="linea-division"></div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <?php session_start(); $cantidad = count($_SESSION); ?>
                    <?php if ($cantidad === 0): $rol = ""; ?>
                    <?php else: ?>
                        <?php $rol = $_SESSION["role"]; ?>
                    <?php endif; ?>
                    <?php if ($rol === "admin"): ?>
                        <div class="button Rooms-btn"><a href="/hotel_reservaciones/admin/rooms.php">Rooms & Suits</a></div>
                    <?php else: ?>
                        <div class="button Rooms-btn"><a href="/hotel_reservaciones/rooms.php">Rooms & Suits</a></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <form id="booking-form" class="booking-form" method="POST">
                <label>Check In
                    <input type="date" id="check-in" name="checkIn" required>
                </label>
        
                <label>Check Out
                    <input type="date" id="check-out" name="checkOut" required>
                </label>
        
                <label>Adult
                    <select id="adults" required name="adults">
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </label>
        
                <label>Children
                    <select id="children" name="children">
                        <option value="0" selected>0</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </label>
        
                <label id="label-rooms">Rooms
                    <select id="rooms" required name="rooms">
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </label>
        
                <button id="check-now" type="submit">Check Now</button>
            </form>

            <div class="container-part2">
                <img id="img-home-2" src="assets/multimedia/pictures/rooms/hotel-1.jpg">
                <div class="details-hotel">
                    <h4>THE BEST SERENETY BAY HOTEL</h3>
                    <h1>Find the right Apartment Hotel & Resort for you</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                    <div class="container-detail">
                        <img id="icon-lang" src="assets/multimedia/pictures/icons/language_35dp.svg">
                        <div>
                            <h3>5 Star Hotel In World</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt</p>
                        </div>
                    </div>
                    <div class="container-detail">
                        <img id="icon-home" src="assets/multimedia/pictures/icons/home_35dp.svg">
                        <div>
                            <h3>Best Enviroment</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-part3">
                <h4>HOTEL FACILITIES</h4>
                <h1>Finest And Serenety Bay Hotel In The Town</h1>
                <p>A wonderful serenety has taken posession of my entire soul, like these sweet mornings of spring which I enjoy with my whole heart</p>
                <div id="container-facilities">
                    <div class="facilitie">
                        <img src="assets/multimedia/pictures/icons/garage_40dp.svg">
                        <div class="text-facilitie">Parking</div>
                    </div>
                    <div class="facilitie">
                        <img src="assets/multimedia/pictures/icons/alarm_40dp.svg">
                        <div class="text-facilitie">Alarm</div>
                    </div>
                    <div class="facilitie">
                        <img src="assets/multimedia/pictures/icons/router_40dp.svg">
                        <div class="text-facilitie">Fast Wifi</div>
                    </div>
                    <div class="facilitie">
                        <img src="assets/multimedia/pictures/icons/coffee_40dp.svg">
                        <div class="text-facilitie">Coffee</div>
                    </div>
                    <div class="facilitie">
                        <img src="assets/multimedia/pictures/icons/speed_camera_40dp.svg">
                        <div class="text-facilitie">Security</div>
                    </div>
                    <div class="facilitie">
                        <img src="assets/multimedia/pictures/icons/pool_40dp.svg">
                        <div class="text-facilitie">Pool</div>
                    </div>
                </div>
            </div>
            
        </div>

        <?php include 'footer.php'; ?>

        <script>
            document.getElementById('booking-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const checkIn = document.getElementById('check-in').value;
                const checkOut = document.getElementById('check-out').value;
                const adults = parseInt(document.getElementById('adults').value);
                const children = parseInt(document.getElementById('children').value);
                const rooms = parseInt(document.getElementById('rooms').value);

                const response = await fetch('includes/checkAvailability.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ checkIn, checkOut, adults, children, rooms })
                });

                const data = await response.json();
                
                console.log(data);
                // Guardar en localStorage
                localStorage.setItem('availableRooms', JSON.stringify(data));

                // Redirigir a la página donde se mostrarán
                window.location.href = '/hotel_reservaciones/avaibleRooms.php';
            });
            </script>
            <script src="/hotel_reservaciones/assets/js/index.js"></script>


    </body>
</html>