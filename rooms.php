<?php
require_once 'includes/config.php';
$db = new CAD();

$checkIn = $_GET['check_in'] ?? null;
$checkOut = $_GET['check_out'] ?? null;

$availableRooms = $db->getAvailableRooms($checkIn, $checkOut);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="assets/css/headerAndFooter.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/rooms.css" rel="stylesheet" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROOMS AND SUITES PAGE</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="encabezado">
        <div class="img-encabezado"></div>
        <div class="overlay"></div>
        <div class="titulo-encab">
            <h1 style="font-weight: bold;">Rooms & Suites</h1>
        </div>
    </div>

    <div class="container-contenido">
        <h4 style="text-align: center; margin-top: 60px;">THE SERENETY BAY HOTEL</h4>

        <section id="room1">
            <h1 style="text-align: center">Rooms Available</h1>
            <div class="container-rooms-suits">
                <?php foreach ($availableRooms as $room): ?>
                    <div class="room-card">
                        <?php if ($room['image_data']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($room['image_data']) ?>" 
                                 alt="<?= htmlspecialchars($room['type']) ?>" 
                                 class="room-image">
                        <?php else: ?>
                            <img src="assets/multimedia/pictures/default-room.jpg" 
                                 alt="No image" 
                                 class="room-image">
                        <?php endif; ?>

                        <div class="overlay-div"></div>

                        <div class="room-main-info">
                            <h2><?= htmlspecialchars($room['type']) ?></h2>
                            <p><?= htmlspecialchars($room['size']) ?> / <?= $room['beds'] ?> beds / <?= $room['baths'] ?> bathroom</p>
                            <span class="room-price">From $<?= $room['price'] ?>/night</span>
                        </div>

                        <div class="room-overlay">
                            <div class="room-hover-info">
                                <h2><?= htmlspecialchars($room['type']) ?></h2>
                                <p><?= htmlspecialchars($room['description']) ?></p>
                                <a href="bookingRoomsPage.php?room_id=<?= $room['id'] ?>" class="book-btn">BOOK NOW</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        /**
         * Redirige a la página de login si el usuario no está logueado
         */
        document.addEventListener("DOMContentLoaded", function () {
            const btnBook = document.querySelectorAll('.book-btn');

            function redirigePagina() {
                const isLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';

                btnBook.forEach(button => {
                    button.onclick = function (e) {
                        if (!isLoggedIn) {
                            e.preventDefault(); // Prevenir navegación automática
                            alert('You must log in first!');
                            sessionStorage.setItem('redirectAfterLogin', '/hotel_reservaciones/bookingRoomsPage.php');
                            window.location.href = "user/login.php";
                        }
                    };
                });
            }

            redirigePagina();
        });
    </script>

    <script src="assets/js/rooms.js"></script>
</body>
</html>
