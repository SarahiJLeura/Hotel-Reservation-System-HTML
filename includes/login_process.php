<?php

require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $db = new CAD();
    $conn = $db->con->conectar();

    // Buscar usuario por email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $hashedPassword = $user['password'];

        if (password_verify($password, $hashedPassword)) {
            // Login correcto
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['birthdate'] = $user['birthdate'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['role'] = $user['rol'];
            
            echo json_encode([
                "status" => "success",
                "role" => $user['rol'], 
                "id_user" => $user['id']
            ]);
            exit;
        } else {
            echo "Incorrect password";
        }
    } else {
        echo "Email not found";
    }
} else {
    echo "Invalid request method";
}
?>