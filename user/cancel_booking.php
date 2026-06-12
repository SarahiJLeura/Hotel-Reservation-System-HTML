<?php

require_once '../includes/config.php';
require_once '../includes/correo.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /hotel_reservaciones/index.php');
        exit;
    }

    $userId = $_SESSION['user_id'];
    $bookingId = intval($_POST['booking_id']);

    $db = new CAD();

    // Verifica que la reserva pertenece al usuario
    $booking = $db->getBookingByIdAndUser($bookingId, $userId);
    if (!$booking) {
        die("Invalid booking or not authorized.");
    }

    // Elimina la reserva
    if ($db->deleteBooking($bookingId)) {

        $message = "Info Reservation delete:\n" .
           "We hope to see you soon!!!";
        $asunto="Successful delete reservation";
        $correo = new Correo($_SESSION["email"], $asunto, $message);
        $correo->sendCorreo();

        $db->saveMessage("ADMIN HOTEL", $_SESSION["email"], $asunto, $message);

        header("Location: history.php?success=1");
    } else {
        header("Location: history.php?error=1");
    }
    exit;
}
