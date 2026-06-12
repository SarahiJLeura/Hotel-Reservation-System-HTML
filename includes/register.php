<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $birthdate = $_POST['birthdate'];
    $country = $_POST['country'];
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];

    if ($password !== $confirmPassword) {
        echo "Passwords do not match";
        exit;
    }

    $db = new CAD();

    if ($db->userExists($email)) {
        echo "Email already exists";
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    if ($db->agregaUsuario($name, $email, $birthdate, $country, $phone, $hashedPassword)) {
        echo "success";
    } else {
        $error = $db->getLastError();
        echo "DB Error: " . implode(", ", $error);
    }
} else {
    echo "Invalid request method";
}
