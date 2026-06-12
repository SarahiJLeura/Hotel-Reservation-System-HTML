<?php
require_once '../includes/config.php';

$db = new CAD();
session_start();

$id_user = $_SESSION['user_id'];

$bookingsMonth = $db->getUserBookingsLastMonth($id_user);
$bookingsWeek = $db->getUserBookingsLastWeek($id_user);
$bookingsDay = $db->getUserBookingsLastDay($id_user);

$today = new DateTime();
$today->setTime(0,0,0);
$twoDaysLater = (clone $today)->modify('+2 days');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body {margin: 0 auto; font-family: sans-serif, Arial, serif; height: 100vh;}

        .container-contenido{
            width: 80%;
            margin: 80px 10%;
            display: flex;
        }
        .h2{font-family: sans-serif; }
        .logo{
            color: #dba765; 
            font-family: serif; 
            font-weight: normal; 
            font-size: 25px;
            padding: 40px;
        }
        h1{font-size: 25px; padding: 0px 80px; font-family: serif; font-size: 30px; font-weight: normal;}

        .calendar img{
            width: 40px;
            cursor: pointer;
        }

        .nav-links li {
            position: relative;
            cursor: pointer;
            border-bottom: 1px solid #908e8b;
        }

        .nav-links.active{
            display: flex;
        }

        .nav-links {
            list-style: none;
            display: none;
            flex-direction: column;
            background: #d9d9d9;
            position: absolute;
            top: 247px;
            left: 18%;
            width: 200px;
            padding: 15px;
            gap: 15px;
        }
        .nav-links.active{
            display: flex;
        }
        .calendar{
            padding-top: 15px;
            padding-left: 3%;
            padding-right: 3%;
            background-color: #d9d9d9;
            display: flex;
            justify-content: center;
            align-items: start;
        }
        .exit-btn{
            padding: 15px 7%;
            font-family: serif;
            background-color: #dba765;
            border: none;
            color: #fff;
            cursor: pointer;
            margin-left: 80%;
            transition: background ease 0.3s;
            margin-bottom: 30px;
            font-family: serif;
        }
        .exit-btn:hover{ background-color: #000;}
        .calendar img:hover{filter: brightness(0) invert(1);}
        .booking-card{border-bottom: 1px solid #000;}

        .calendar-container {
            width: 100%;
            background: #f8f5f0;
            padding: 5%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin: 20px auto;
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            color: #908e8b;
            font-size: 18px;
        }
        .calendar-btn {
            background: #dba765;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            color: white;
            border-radius: 5px;
        }
        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            font-weight: bold;
            color: #908e8b;
            margin-top: 10px;
        }
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-top: 10px;
        }
        .calendar-day {
            background: #d9d9d9;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .calendar-day:hover {
            background: #dba765;
            color: white;
        }
        section {
            display: none;
            background-color: #f8f5f0;
            padding: 5%;
            width: 80%;
        }
        .card-btn{padding: 8px; background-color: #dba765; color: #fff; cursor: pointer;}
        .card-btn:hover{background-color: #000;}
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOKING HISTORY</title>
</head>
<body>
    <div class="logo">SERENETY BAY</div>
    <h1>Booking History</h1>

    <div class="container-contenido">
        <nav class="menu-history">
            <ul class="nav-links" id="nav-links">
                <li onclick="redirigePag('#month')">MONTH VIEW</li>
                <li onclick="redirigePag('#week')">WEEK VIEW</li>
                <li onclick="redirigePag('#day')">DAY VIEW</li>
            </ul>
        </nav>

        <div class="calendar" id="img-btn-calendar" onclick="toggleMenu()">
            <img src="/hotel_reservaciones/assets/multimedia/pictures/icons/calendar_month.svg" alt="Hamburger Menu">
        </div>

        <section id="month">
            <h2>Bookings This Month</h2>
            <?php if (empty($bookingsMonth)): ?>
                <p>No bookings made this month.</p>
            <?php else: ?>
                <?php foreach ($bookingsMonth as $booking): ?>
                    <div class="booking-card">
                        <p><strong>Room:</strong> <?= $booking['room_type'] ?></p>
                        <p><strong>Price:</strong> $<?= $booking['price'] ?></p>
                        <p><strong>Floor:</strong> <?= $booking['floor'] ?> <strong>Number:</strong> <?= $booking['number'] ?></p>
                        <p><strong>Check-in:</strong> <?= htmlspecialchars($booking['check_in']) ?></p>
                        <p><strong>Check-out:</strong> <?= htmlspecialchars($booking['check_out']) ?></p>
                        <p><strong>Adults:</strong> <?= $booking['adults'] ?></p>
                        <p><strong>Children:</strong> <?= $booking['children'] ?></p>
                        <p><strong>Rooms:</strong> <?= $booking['rooms'] ?></p>
                        <p><strong>Booked at:</strong> <?= $booking['booked_at'] ?></p>
                        <?php
                        $checkInDate = new DateTime($booking['check_in']);
                        if ($checkInDate >= $twoDaysLater):
                        ?>
                            <button class="card-btn" onclick="editarReserva(<?= $booking['id'] ?>)">edit reservation</button>
                            <form method="POST" action="cancel_booking.php" onsubmit="return confirm('Are you sure you want to cancel this reservation?');" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>" value="cancel reservation">
                                <button type="submit" class="card-btn">cancel reservation</button>
                            </form>
                        <?php
                        endif;
                        ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section id="week">
            <h2>Bookings This Week</h2>
            <?php if (empty($bookingsWeek)): ?>
                <p>No bookings made this week.</p>
            <?php else: ?>
                <?php foreach ($bookingsWeek as $booking): ?>
                    <div class="booking-card">
                        <p><strong>Room:</strong> <?= $booking['room_type'] ?></p>
                        <p><strong>Price:</strong> $<?= $booking['price'] ?></p>
                        <p><strong>Floor:</strong> <?= $booking['floor'] ?> <strong>Number:</strong> <?= $booking['number'] ?></p>
                        <p><strong>Check-in:</strong> <?= htmlspecialchars($booking['check_in']) ?></p>
                        <p><strong>Check-out:</strong> <?= htmlspecialchars($booking['check_out']) ?></p>
                        <p><strong>Adults:</strong> <?= $booking['adults'] ?></p>
                        <p><strong>Children:</strong> <?= $booking['children'] ?></p>
                        <p><strong>Rooms:</strong> <?= $booking['rooms'] ?></p>
                        <p><strong>Booked at:</strong> <?= $booking['booked_at'] ?></p>
                        <?php
                        $checkInDate = new DateTime($booking['check_in']);
                        if ($checkInDate >= $twoDaysLater):
                        ?>
                            <button class="card-btn" onclick="editarReserva(<?= $booking['id'] ?>)">edit reservation</button>
                            <form method="POST" action="cancel_booking.php" onsubmit="return confirm('Are you sure you want to cancel this reservation?');" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                <button type="submit" class="card-btn">cancel reservation</button>
                            </form>
                        <?php
                        endif;
                        ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section id="day">
            <h2>Bookings Today</h2>
            <?php if (empty($bookingsDay)): ?>
                <p>No bookings made today.</p>
            <?php else: ?>
                <?php foreach ($bookingsDay as $booking): ?>
                    <div class="booking-card">
                        <p><strong>Room:</strong> <?= $booking['room_type'] ?></p>
                        <p><strong>Price:</strong> $<?= $booking['price'] ?></p>
                        <p><strong>Floor:</strong> <?= $booking['floor'] ?> <strong>Number:</strong> <?= $booking['number'] ?></p>
                        <p><strong>Check-in:</strong> <?= htmlspecialchars($booking['check_in']) ?></p>
                        <p><strong>Check-out:</strong> <?= htmlspecialchars($booking['check_out']) ?></p>
                        <p><strong>Adults:</strong> <?= $booking['adults'] ?></p>
                        <p><strong>Children:</strong> <?= $booking['children'] ?></p>
                        <p><strong>Rooms:</strong> <?= $booking['rooms'] ?></p>
                        <p><strong>Booked at:</strong> <?= $booking['booked_at'] ?></p>
                        <?php
                        $checkInDate = new DateTime($booking['check_in']);
                        if ($checkInDate >= $twoDaysLater):
                        ?>
                            <button class="card-btn" onclick="editarReserva(<?= $booking['id'] ?>)">edit reservation</button>
                            <form method="POST" action="cancel_booking.php" onsubmit="return confirm('Are you sure you want to cancel this reservation?');" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                <button type="submit" class="card-btn">cancel reservation</button>
                            </form>
                        <?php
                        endif;
                        ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>

    <a href="/hotel_reservaciones/index.php"><button class="exit-btn">EXIT</button></a>

    <script>
        function redirigePag(idSection) {
            document.querySelectorAll('section').forEach(sec => {
                sec.style.display = 'none';
            });

            const target = document.querySelector(idSection);
            if (target) {
                target.style.display = 'block';
            }

            document.getElementById('nav-links').classList.remove('active');
        }

        function toggleMenu() {
            document.getElementById('nav-links').classList.toggle('active');
        }

        document.addEventListener('DOMContentLoaded', () => {
            redirigePag('#month');
        });

        function editarReserva(idBooking) {
            // Aquí puedes ir a la página de edición y pasar el ID como parámetro GET
            window.location.href = `/hotel_reservaciones/user/edit_booking.php?id=${idBooking}`;
        }
    </script>
</body>
</html>