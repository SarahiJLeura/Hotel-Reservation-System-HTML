<?php
require_once '../includes/config.php';


$db = new CAD();

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $success= $db->removeRoom($id);

    if ($success) {
        header("Location: rooms.php");
        exit;
    } else {
        die("Error to delete room.");
    }
} else {
    die( "ID not provided.");
}
?>
