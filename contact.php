<?php
require_once 'includes/config.php';

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $is_loggin = count($_SESSION);
    if($is_loggin === 0){
        $sender = $_POST["email"];
        $name = $_POST['name'];
    }else{
        $sender = $_SESSION["email"];
        $name = $_SESSION["user_name"];
    }

    $receiver="ADMIN HOTEL";
    $asunto = "{$name}: Doubts about the hotel";
    $message = $_POST["dudas"];
    $db = new CAD();
    $db->saveMessage($sender, $receiver, $asunto, $message);

}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <style>
            h2{font-family: serif; font-weight:normal;}
            .container-contenido p{color: #555; font-size: 15px;}

            .img-encabezado{ background-image: url(assets/multimedia/pictures/rooms/hotel-rooms-3.jpg);}

            .container-contenido{
                display: flex;
                margin: 100px 10%;
            }

            .container-contenido div{
                display: flex; 
                flex-direction: column; 
                padding: 0 3% 20px;
            }
            .container-izq{ width: 49%; }
            .container-izq div{border-bottom: 1px solid #908e8b;}
            .container-der{ 
                width: 39%;
                background-color: #f8f5f0;
            }

            .container-input{ display: flex; flex-direction: column; gap: 15px;}
            .input-data{
                background-color: #f8f5f0;
                border: 1px solid #d9d9d9;
                padding: 15px;
            }

            #dudas{ height: 120px; background-color: #fff;}
            #btn-send{ 
                padding: 15px; 
                background-color: #dba765;
                color: #fff;
                border: none;
                transition: background ease 0.3s;
                cursor: pointer;
            }
            #btn-send:hover{background-color: #000;}

            @media screen and (min-width: 0px) and (max-width: 1024px) {
                .container-contenido{flex-direction: column; margin: 70px 2%; justify-content: center; align-items: center;}
                .container-izq { width: 95%;}
                .container-der {width: 90%;}
            }
        </style>

        <title>CONTACT PAGE</title>
    </head>
    <body>
        <?php include 'header.php'; ?>

        <div class="encabezado">
            <div class="img-encabezado"></div>
            <div class="overlay"></div>
            <div class="titulo-encab"><h1 style="font-weight: bold;">Contact</h1></div>
        </div>

        <div class="container-contenido">
            <div class="container-izq">
                <div class="email-contact">
                    <h2>Feel free to write on example@gmail.com</h2>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.</p>
                </div>
                <div class="phone-contact">
                    <h2>Call us +31 555 777 83</h2>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.</p>
                </div>
                <div class="address-contact">
                    <h2>Visit us on Via Venti Settembre, Canada</h2>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.</p>
                </div>
            </div>
            <form class="container-der" action="contact.php" method="post">
                <h2>Get In Touch</h2>
                <p>Maecenas consectetur, diam nec posuere aliquam, libero sapien aliquet lacus, 
                    tempus cursus odio dolor ac magna. Nam condimentum nulla et tortor ultrices tempor. 
                    Duis ac nisi mattis, vehicula augue id aliquet.
                </p>
                <div class="container-input">
                    <?php $cantidad = count($_SESSION); ?>
                    <?php $rol = isset($_SESSION['role']) ? $_SESSION['role'] : ""; ?>
                    <?php if ($rol === "admin"): ?>
                        <input class="input-data" name="name" id="name" type="text" placeholder="Your name" disabled>
                        <input class="input-data" name="email" id="email" type="text" placeholder="Your Email" disabled>
                        <input class="input-data" name="dudas" id="dudas" type="dudas" disabled>
                    <?php elseif ($rol === "client"): ?>
                        <input class="input-data" name="dudas" id="dudas" type="text" required>
                        <button id="btn-send" type="submit">Send Message</button>
                    <?php else: ?>
                        <input class="input-data" name="name" id="name" type="text" placeholder="Your name" required>
                        <input class="input-data" name="email" id="email" type="text" placeholder="Your Email" required>
                        <input class="input-data" name="dudas" id="dudas" type="dudas" required>
                        <button id="btn-send" type="submit">Send Message</button>
                    <?php endif; ?>
                </div>
            </form>
            
        </div>

        <?php include 'footer.php'; ?>

        <script>
            function showMessage(){
                alert("Mensaje enviado con éxito");
                document.getElementById("name").value = "";
                document.getElementById("email").value = "";
                document.getElementById("dudas").value = "";
            }
        </script>

    </body>
</html>