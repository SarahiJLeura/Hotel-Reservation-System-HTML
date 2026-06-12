<?php
require_once '../includes/config.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}
$con = new CAD();
$id_user = $_SESSION['user_id'];

try {
    $user = $con->showDatosUser($id_user);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="/hotel_reservaciones/assets/css/profile.css" rel="stylesheet" type="text/css" />

        <title>PROFILE</title>
    </head>
    <body>
        <div class="logo">SERENETY BAY</div>
        <h1>Profile</h1>
        
        <form class="container" method="POST" enctype="multipart/form-data" id="form-profile">
            <div class="col-izq">
                <?php if (!empty($user['photo'])): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($user['photo']) ?>" alt="Profile Picture" style="width: 90%; aspect-ratio: 1 / 1; border-radius: 50%; object-fit: cover;">
                <?php else: ?>
                    <img src="../assets/multimedia/pictures/icons/profile_2.png" alt="Default Profile Picture" style="width: 90%;">
                <?php endif; ?>
                <label for="avatar" style="font-style: italic; font-weight: bold;">Choose a profile picture:</label>
                <input type="file" id="avatar" name="avatar" accept="image/png, image/jpeg" />
            </div>
    
            <div class="col-cent">
                <label>
                    Name
                    <button class="edit-icon" type="button"><img src="../assets/multimedia/pictures/icons/edit.svg"></button>
                    <input type="text" name="name" class="editable-input" value="<?= htmlspecialchars($user['name']) ?>" disabled required>
                </label>
    
                <label>
                    Datebirth
                    <button class="edit-icon" type="button"><img src="../assets/multimedia/pictures/icons/edit.svg"></button>
                    <input type="date" name="birthdate" class="editable-input" id="datebirth" value="<?= htmlspecialchars($user['birthdate']) ?>" disabled required>
                </label>
    
                <label>
                    Phone number
                    <button class="edit-icon" type="button"><img src="../assets/multimedia/pictures/icons/edit.svg"></button>
                    <input type="text" name="phone" class="editable-input" value="<?= htmlspecialchars($user['phone']) ?>" disabled required>
                </label>
            </div>
    
            <div class="buttons">
                <button type="button" onclick="redirigePag('../user/changePass.php')">RESET PASSWORD</button>
                <input type="submit" name="submit" id="submit-btn" value="SAVE CHANGES">
                <button id="btn-exit" type="button" onclick="redirigePag('/hotel_reservaciones/index.php')">EXIT</button>
            </div>
        </form>

        <script src="../assets/js/profile.js"></script>
        <script>
            function redirigePag(address){
                window.location.href = address;
            }

            function showMessage(){
                alert('Guardado correctamente');
            }

            document.addEventListener("DOMContentLoaded", function () {
                const editButtons = document.querySelectorAll(".edit-icon");

                editButtons.forEach(button => {
                    button.addEventListener("click", function () {
                        const input = this.nextElementSibling; // Selecciona el input correspondiente
                        input.disabled = !input.disabled; // Alterna entre habilitado y deshabilitado
                        if (!input.disabled) {
                            input.focus();
                        }
                    });
                });
            });
        </script>
    </body>
</html>