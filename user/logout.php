<?php
session_start();

// Elimina todos los datos de la sesión
$_SESSION = [];

// Elimina la cookie de sesión si existe
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruye la sesión
session_unset();
session_destroy();

// Redirige al usuario a la página principal
header("Location: /hotel_reservaciones/index.php");
exit;
?>
