<?php
require_once '../includes/config.php';
require_once '../includes/correo.php';
session_start();

$db = new CAD();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de reserva no especificado.");
}

$id_booking = intval($_GET['id']);
$id_user = $_SESSION['user_id'] ?? null;
if (!$id_user) {
    die("No autorizado.");
}

// Consultar la reserva para este usuario y ID
$booking = $db->getBookingByIdAndUser($id_booking, $id_user);

if (!$booking) {
    die("Reserva no encontrada o no tienes permiso para editarla.");
}

$today = new DateTime();
$today->setTime(0,0,0);
$twoDaysLater = (clone $today)->modify('+2 days');
$checkInDate = new DateTime($booking['check_in']);

if ($checkInDate < $twoDaysLater) {
    die("Esta reserva no puede ser editada porque el check-in es muy próximo.");
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger datos
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $adults = intval($_POST['adults'] ?? 1);
    $children = intval($_POST['children'] ?? 0);
    $rooms = intval($_POST['rooms'] ?? 1);

    // Validaciones básicas
    $checkInDateNew = DateTime::createFromFormat('Y-m-d', $check_in);
    $checkOutDateNew = DateTime::createFromFormat('Y-m-d', $check_out);

    if (!$checkInDateNew || !$checkOutDateNew) {
        $errors[] = "Formato de fecha inválido.";
    } else {
        if ($checkInDateNew < $twoDaysLater) {
            $errors[] = "El check-in debe ser al menos dos días después de hoy.";
        }
        if ($checkOutDateNew <= $checkInDateNew) {
            $errors[] = "El check-out debe ser después del check-in.";
        }
    }

    // Comprobar disponibilidad (sin contar esta reserva)
    if (empty($errors)) {
        if (!$db->isRoomAvailableForEdit($booking['id_room'], $check_in, $check_out, $id_booking)) {
            $errors[] = "No hay disponibilidad en las fechas seleccionadas.";
        }
    }

    if (empty($errors)) {
        // Actualizar la reserva
        $updated = $db->updateBooking($id_booking, $check_in, $check_out, $adults, $children, $rooms);
        if ($updated) {
            $success = true;
            // Recargar datos para reflejar cambios
            $message = "Info Reservation Edit:\n" .
            "Check in: " . $check_in . "  Check out: " . $check_out;
            $asunto="Successful edit reservation";
            $correo = new Correo($_SESSION["email"], $asunto, $message);
            $correo->sendCorreo();

            $db->saveMessage("ADMIN HOTEL", $_SESSION["email"], $asunto, $message);

            $booking = $db->getBookingByIdAndUser($id_booking, $id_user);
        } else {
            $errors[] = "Error al actualizar la reserva.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="/hotel_reservaciones/assets/css/booking.css" rel="stylesheet" />
    <title>EDIT BOOKING</title>
</head>
<body>
    <div class="logo">SERENETY BAY</div>

    <?php if ($success): ?>
        <p style="color:green;">Reserva actualizada correctamente.</p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div style="color:red;">
            <ul>
                <?php foreach($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="container-contenido" method="POST" action="">
        <div class="booking-form">
            <label>Check In
                <input type="date" id="check-in" name="check_in" required
                    value="<?= htmlspecialchars($booking['check_in']) ?>"
                    min="<?= $twoDaysLater->format('Y-m-d') ?>">
            </label>

            <label>Check Out
                <input type="date" id="check-out" name="check_out" required
                    value="<?= htmlspecialchars($booking['check_out']) ?>"
                    min="<?= (new DateTime($booking['check_in']))->modify('+1 day')->format('Y-m-d') ?>">
            </label>

            <label>Adults
                <select id="adults" name="adults" required>
                    <?php for($i=1; $i<=7; $i++): ?>
                        <option value="<?= $i ?>" <?= $booking['adults'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </label>

            <label>Children
                <select id="children" name="children">
                    <?php for($i=0; $i<=7; $i++): ?>
                        <option value="<?= $i ?>" <?= $booking['children'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </label>

            <label id="label-rooms">Rooms
                <select id="rooms" name="rooms" required>
                    <?php for($i=1; $i<=7; $i++): ?>
                        <option value="<?= $i ?>" <?= $booking['rooms'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </label>
        </div>

        <div class="container-total-to-pay">
            <p><b>Room:</b> <?= htmlspecialchars($booking['room_type']) ?></p>
            <p><b>Num Rooms:</b> <?= htmlspecialchars($booking['rooms']) ?></p>
            <p><?= (new DateTime($booking['check_in']))->format('j M y') ?> - <?= (new DateTime($booking['check_out']))->format('j M y') ?></p>
            <p><b>Days:</b> <?= (new DateTime($booking['check_out']))->diff(new DateTime($booking['check_in']))->days ?></p>
            <p><b>TOTAL: $<?= htmlspecialchars($booking['price']) ?></b></p>
            <div class="buttons">
                <button type="button" class="btn-gral" id="cancel" onclick="redirigePagina('/hotel_reservaciones/user/history.php'); return false;">CANCEL</button>
                <input class="btn-gral" id="continue" type="submit" value="SAVE CHANGES">
            </div>
        </div>
    </form>

<script>
function redirigePagina(address){
    var answer = confirm("Are you sure you want to exit? The information will not be saved.");
    if (answer) window.location.href = address;
}

const checkIn = document.getElementById('check-in');
const checkOut = document.getElementById('check-out');

function formatDateToInput(date) {
    return date.toISOString().split('T')[0];
}

// Establece fecha mínima para check-in (hoy + 2)
const today = new Date();
today.setHours(0,0,0,0);
const twoDaysLater = new Date(today);
twoDaysLater.setDate(twoDaysLater.getDate() + 2);
checkIn.min = twoDaysLater.toISOString().split('T')[0];

// Cuando cambia el check-in, actualiza la fecha mínima de check-out
checkIn.addEventListener('change', () => {
    const selectedCheckIn = new Date(checkIn.value);
    if (isNaN(selectedCheckIn)) return;

    const nextDay = new Date(selectedCheckIn);
    nextDay.setDate(nextDay.getDate() + 1);
    checkOut.min = nextDay.toISOString().split('T')[0];

    if (new Date(checkOut.value) <= selectedCheckIn) {
        checkOut.value = '';
    }
});
</script>
</body>
</html>
