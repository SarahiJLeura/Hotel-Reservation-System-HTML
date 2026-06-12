<?php
require_once '../includes/config.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

$year = isset($_GET['year']) ? (int)$_GET['year'] : null;
$month = isset($_GET['month']) ? (int)$_GET['month'] : null;

$db = new CAD();
$allBookings = $db->getAllBookings($year, $month);

// Encabezado para CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="reservations_report_'.$year.'_'.$month.'.csv"');

$output = fopen('php://output', 'w');

// Encabezados
fputcsv($output, [
    'User ID', 'User Email', 'Room Type', 'Floor', 'Room Number',
    'Price', 'Check-in', 'Check-out', 'Adults', 'Children', 'Rooms', 'Booked At'
]);

// Datos
foreach ($allBookings as $booking) {
    fputcsv($output, [
        $booking['id_user'],
        $booking['email'],
        $booking['type'],
        $booking['floor'],
        $booking['number'],
        $booking['price'],
        $booking['check_in'],
        $booking['check_out'],
        $booking['adults'],
        $booking['children'],
        $booking['rooms'],
        $booking['booked_at']
    ]);
}

fclose($output);
exit;
?>
