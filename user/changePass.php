<?php

require_once '../includes/config.php';

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = $_SESSION['user_id'];
    $pass = $_POST['password'];

    $db = new CAD();
    $isCorrect = $db->verifyPassword($id_user, $pass);

    if ($isCorrect) {
        header("Location: newPass.php");
        exit;
    } else {
        $error = 'The password is incorrect. Please try again.';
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

    <form id="container-blank2" method="POST" action="changePass.php">
        <div class="content" id="content1">
            <h1>Change your Password</h1>
            <p>Enter your current password to continue<br></p>
            <label>Current Password</label>
            <input class="input-pass" name="password" id="pass" type="password" required>

            <?php if (!empty($error)): ?>
                <p style="color: red; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
        </div>

        <div class="buttons">
            <button class="btn-gral" id="back-btn" type="button" onclick="redirigePag('/hotel_reservaciones/user/profile.php', 'exit')">CANCEL</button>
            <input type="submit" value="NEXT" class="btn-gral">
        </div>
    </form>

    <script>
        function redirigePag(address, indication){
            const answer = confirm(`Are you sure to ${indication}?`);
            if (answer) window.location.href = address;
        }
    </script>
</body>
</html>
