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

        <div id="container-blank2">
            <div class="content" id="content1">
                <h1>Reset your Password</h1>
                <p>Enter the email you use to log in.<br>
                    Yo will receive instructions for reseting your password.
                </p>
                <label>E-mail</label>
                <input class="input-email" name="email" id="email" type="text" placeholder="Ex: sarahiJim@gmail.com" required>
            </div>

            <div class="content" id="content2">
                <h1>Reset your Password</h1>
                <p>Check your email inbox</p>
            </div>

            <div class="buttons">
                <button class="btn-gral" id="back-btn">BACK</button>
                <button class="btn-gral" id="send-btn" type="submit">SEND</button>
            </div>
        </div>

        <script src="../assets/js/forgotPass.js"></script>
    </body>
</html>