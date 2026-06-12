<?php
require_once '../includes/config.php';
require_once '../includes/correo.php';

$cad = new CAD();
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$rol = $_SESSION["role"];
if($rol === "admin"){
    $sender = "ADMIN HOTEL";
    $receiver = $data['receiver'];
}else{
    $receiver = "ADMIN HOTEL";
    $sender = $data['receiver'];
}

$message = $data['message'] ?? '';
$asunto = $data['asunto'] ?? '';

try {
    if($cad->userExists($data['receiver']) || $data['receiver'] === "ADMIN HOTEL") {
        $success = $cad->saveMessage($sender, $receiver, $asunto, $message);
        if(!$success) throw new Exception('Failed to save message');
    } else {
        $correo = new Correo($data['receiver'], $asunto, $message);
        if(!$correo->sendCorreo()) throw new Exception('Failed to send email');
    }
    echo json_encode(['status' => 'success']);
} catch(Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

?>
