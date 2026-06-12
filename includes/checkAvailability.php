<?php
require_once 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$checkIn = $data['checkIn'];
$checkOut = $data['checkOut'];
$adults = (int)$data['adults'];
$children = (int)$data['children'];
$roomsRequested = max((int)$data['rooms'], 1);

$arrayData = [$checkIn, $checkOut, $adults, $children, $roomsRequested];

$totalPeople = $adults + $children;
$minCapacityPerRoom = ceil($totalPeople / $roomsRequested);

$db = new CAD();
$checkRooms = $db->checkAvailability($minCapacityPerRoom, $checkIn, $checkOut, $roomsRequested);

$availableRooms = [$checkRooms, $arrayData];

echo json_encode($availableRooms);
?>