<?php
require_once 'config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? $_POST['name'] : null;
    $birth = isset($_POST['birthdate']) ? $_POST['birthdate'] : null;
    $phone = isset($_POST['phone']) ? $_POST['phone'] : null;

    $con = new CAD();

    try{
        $imageData = NULL;

        $id_user = $_SESSION['user_id'];

        $currentUser = $con->showDatosUser($id_user);
        
        if ($name === null || $name === '') $name = $currentUser['name'];
        if ($birth === null || $birth === '') $birth = $currentUser['birthdate'];
        if ($phone === null || $phone === '') $phone = $currentUser['phone'];

        //subir imagen
        if (!empty($_FILES['avatar']['name'])){
            //trabajar la foto
            $check = getimagesize($_FILES['avatar']['tmp_name']);
            if ($check === false) {
                throw new Exception("El archivo " . $_FILES['avatar']['tmp_name'] . " no es una imagen válida");
            }
            $pic = $_FILES['avatar']['tmp_name'];
            $imageData = file_get_contents($pic);
            
            $newData=$con->updateUsuario($id_user, $name,$birth,$phone,$imageData);

        }
        $newData=$con->updateUsuario($id_user, $name,$birth,$phone);

        echo "success";

    }catch (Exception $e) {
        // Manejar errores
        die("Error: " . $e->getMessage());
    }

}

?>