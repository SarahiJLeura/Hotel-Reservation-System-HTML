<?php
require_once 'includes/config.php';
$db = new CAD();

session_start();

$roomId = $_GET['room_id'] ?? null;

if (!$roomId) {
    header("Location: rooms.php");
    exit;
}

$room = $db->getRoomById($roomId);

if (!$room) {
    die("Room not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/hotel_reservaciones/assets/css/booking.css" rel="stylesheet" type="text/css" />
    <style>
        #next-btn{background-color: #dba765;}
        #cancel-btn{
            background-color: #d9d9d9;
        }
        #next-btn:hover, #cancel-btn:hover{background-color: #000;}
    </style>
    <title>HOTEL RESERVATION</title>
</head>
<body>
    <div class="logo">SERENETY BAY</div>

    <form class="container-contenido">
        <div class="booking-form">
            <label>Check In
                <input type="date" id="check-in" required>
            </label>

            <label>Check Out
                <input type="date" id="check-out" required>
            </label>

            <label>Adult
                <select id="adults" required>
                    <?php for ($i = 1; $i <= 7; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === 1 ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </label>

            <label>Children
                <select id="children">
                    <?php for ($i = 0; $i <= 7; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === 0 ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </label>

            <label id="label-rooms">Rooms
                <select id="rooms" required>
                    <?php for ($i = 1; $i <= 7; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === 1 ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </label>
        </div>

        <div class="container-total-to-pay">
            <p><b>Room:</b> <?= htmlspecialchars($room['type']) ?></p>
            <p><b>Num Rooms:</b> 1</p>
            <p><b>Price:</b> $<?= $room['price'] ?> per night</p>

            <div class="buttons">
                <input type="hidden" id="room-id" value="<?= $room['id'] ?>">
                <button class="btn-gral" type="button" id="cancel-btn" onclick="redirigePagina('index.php')">CANCEL</button>
                <button class="btn-gral" type="button" id="next-btn">NEXT</button>
            </div>
        </div>
    </form>

    <script>
    function redirigePagina(address) {
        if (confirm("Are you sure you want to exit? The information will not be saved.")) {
            window.location.href = address;
        }
    }

    function formatDateToInput(date) {
        return date.toISOString().split('T')[0];
    }

    const checkIn = document.getElementById('check-in');
    const checkOut = document.getElementById('check-out');

    // Establecer fecha mínima hoy
    const today = new Date();
    checkIn.min = formatDateToInput(today);

    // Actualizar min de check-out cuando cambia check-in
    checkIn.addEventListener('change', () => {
        const selectedDate = new Date(checkIn.value);
        if (!isNaN(selectedDate)) {
            const nextDay = new Date(selectedDate);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOut.min = formatDateToInput(nextDay);
        }
    });

    document.getElementById('next-btn').addEventListener('click', function () {
        const checkInVal = checkIn.value;
        const checkOutVal = checkOut.value;
        const adults = document.getElementById('adults').value;
        const children = document.getElementById('children').value;
        const rooms = document.getElementById('rooms').value;
        const roomId = document.getElementById('room-id').value;

        // Validaciones básicas
        if (!checkInVal || !checkOutVal || !adults || !rooms) {
            alert("Please complete all required fields.");
            return;
        }

        const checkInDate = new Date(checkInVal);
        const checkOutDate = new Date(checkOutVal);

        if (checkInDate < today) {
            alert("Check-in date cannot be earlier than today.");
            return;
        }

        if (checkOutDate <= checkInDate) {
            alert("Check-out date must be after check-in date.");
            return;
        }

        const selectedRoom = {
            checkIn: checkInVal,
            checkOut: checkOutVal,
            adults,
            children,
            rooms_num: rooms,
            floor: <?= json_encode($room['floor']) ?>,
            number: <?= json_encode($room['number']) ?>,
            id: roomId,
            type: "<?= addslashes($room['type']) ?>",
            price: <?= $room['price'] ?>
        };

        localStorage.setItem("selectedRoom", JSON.stringify(selectedRoom));
        sessionStorage.setItem("totalRoom", `${selectedRoom.price * rooms}`);

        window.location.href = "paymentMethod2.php";
    });
    </script>
</body>
</html>
