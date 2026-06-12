<?php
require_once "../includes/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $price = $_POST['price'];
    $size = $_POST['size'] ?: null;
    $type = $_POST['type'];
    $status = $_POST['status'];
    $capacity = $_POST['capacity'];
    $beds = $_POST['beds'];
    $baths = $_POST['baths'];
    $floor = $_POST['floor'];
    $number = $_POST['number'];
    $description = $_POST['description'];

    session_start();
    $room_id = $_SESSION['current_room'];

    $db = new CAD(); 
    $con = (new Conexion())->conectar();

    $imageCount = count($_FILES['room_images']['name']);

    $countTable = $db->countRoomImages($room_id);

    if ($countTable + $imageCount > 5) {die("Ya tienes {$countTable} imágenes, solo te faltan " . (5 - $countTable));}

        try {
            // Preparar la consulta SQL
            $db->updateRoom($price, $size, $capacity, $beds, $baths, $floor, $number, $description, $status, $type, $room_id);
            $stmt = $con->prepare("INSERT INTO room_images (room_id, image_data, image_type) VALUES (:room_id, :image_data, :image_type)");
            
            // Procesar cada imagen
            for ($i = 0; $i < $imageCount; $i++) {
                // Validar que el archivo sea una imagen
                $check = getimagesize($_FILES['room_images']['tmp_name'][$i]);
                if ($check === false) {
                    throw new Exception("El archivo " . $_FILES['room_images']['name'][$i] . " no es una imagen válida");
                }
                
                // Obtener el tipo de imagen
                $imageType = $check['mime'];
                
                // Leer el contenido del archivo
                $pic = $_FILES['room_images']['tmp_name'][$i];
                $imageData = file_get_contents($pic);
                
                // Bind parameters y ejecutar
                $stmt->bindParam(':room_id', $room_id);
                $stmt->bindParam(':image_data', $imageData, PDO::PARAM_LOB);
                $stmt->bindParam(':image_type', $imageType);

                if (!$stmt->execute()) {
                    throw new Exception("Error al guardar la imagen " . $_FILES['room_images']['name'][$i]);
                }
            }
            
        } catch (Exception $e) {
            // Manejar errores
            die("Error: " . $e->getMessage());
        }

        header("rooms.php");
} else {
    echo "Invalid request method";
}

?>
