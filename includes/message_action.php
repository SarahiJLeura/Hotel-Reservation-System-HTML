<?php
require_once '../includes/config.php';

$db = new CAD();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $action = $_POST['action'] ?? null;

    if (!$id || !$action) {
        http_response_code(400);
        echo 'Missing data';
        exit;
    }

    switch ($action) {
        case 'trash':
            $db->updateMessageType($id, 'trash');
            break;
        case 'delete':
            $db->deleteMessage($id); // Esta debe eliminar realmente el mensaje
            break;
        case 'star':
            $db->updateMessageType($id, 'starred');
            break;
        case 'unstar':
            $db->updateMessageType($id, 'inbox');
            break;
        default:
            http_response_code(400);
            echo 'Invalid action';
            exit;
    }

    echo 'success';
}
?>
