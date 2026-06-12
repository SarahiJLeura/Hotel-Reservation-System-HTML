<?php
require_once 'config.php';
require_once "correo.php";

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

session_start();
$id_user = $_SESSION["user_id"];

$id_room = (int)$data['id'];
$checkIn = $data['checkIn'];
$checkOut = $data['checkOut'];
$adults = (int)$data['adults'];
$children = (int)$data['children'];
$rooms = (int)$data['rooms_num'];

try{
    $db = new CAD();
    $success = $db->bookRoom($id_user, $id_room, $checkIn,$checkOut, $adults, $children, $rooms);
    if ($success) {
        $message = "Info Reservation:\n" .
           "Room: " . $data['floor'] . " - " . $data['number'] . "\n" .
           "Check in: " . $checkIn . "  Check out: " . $checkOut;
        $asunto="Successful reservation";
        $correo = new Correo($_SESSION["email"], $asunto, $message);
        $correo->sendCorreo();

        $db->saveMessage("ADMIN HOTEL", $_SESSION["email"], $asunto, $message);
        
        echo "success";
    }else echo "Somethig There's wrong";
}catch(Exception $e){
    echo $e->getMessage();
}


?>