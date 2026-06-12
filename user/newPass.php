<?php

require_once '../includes/config.php';

session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_SESSION['user_id'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirm-pass'];

    if ($pass !== $confirm) {
        $error = 'The passwords do not match';
    } else {
        $db = new CAD();
        $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
        $isCorrect = $db->updatePassword($id_user, $hashedPassword);

        if ($isCorrect) {
            header("Location: profile.php");
            exit;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link href="../assets/css/login.css" rel="stylesheet" type="text/css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>LOGIN</title>
    </head>
    <body>
        <div class="fondo"></div>
        <div class="overlay"></div>

        <form id="container-blank2" method="POST" action="newPass.php">
            <div class="content" id="content1">
                <h1>Reset your Password</h1>
                <label>New Password</label>
                <input name="password" id="pass" type="password" required minlength="8">
                <label>Confirm Password</label>
                <input name="confirm-pass" id="confirm" type="password" required minlength="8">

                <?php if (!empty($error)): ?>
                    <p style="color: red; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
            </div>

            <div class="buttons">
                <button class="btn-gral" id="back-btn" type="button" onclick="redirigePag('/hotel_reservaciones/user/profile.php')">CANCEL</button>
                <input type="submit" value="CONTINUE" class="btn-gral">
            </div>
        </form>

        <script >
            function redirigePag(address){
                const answer = confirm(`Are you sure to exit?`);
                if (answer) window.location.href = address;
            }
        </script>
    </body>
</html>