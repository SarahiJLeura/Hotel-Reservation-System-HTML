<?php

require_once 'includes/config.php';

$db = new CAD();

session_start();
$id_user = $_SESSION["user_id"];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $number = $_POST["card"];
    $cardholder = $_POST["cardholder"];
    $expiry = $_POST["expiration"];
    $cvv = $_POST["cvv"];

    try{
        $succes = $db->addCard($id_user, $number, $cardholder, $expiry, $cvv);
        if(!$succes){
            die("There's something wrong");
        }
    }catch(Exception $e){
        echo $e->getMessage();
    }
}

try{
    $cards_user = $db->getCards($id_user);
}catch(Exception $e){
    echo $e->getMessage();
}


?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link href="assets/css/payment.css" rel="stylesheet" type="text/css" />
        <style>
            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                display: none;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            }

            .modal-content {
                background-color: white;
                padding: 20px;
                border-radius: 8px;
                width: 400px;
                max-width: 90%;
            }

            .modal-buttons {
                display: flex;
                justify-content: space-between;
                margin-top: 20px;
            }
        </style>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PAYMENT METHOD</title>
    </head>
    <body>
        <div class="logo">SERENETY BAY</div>
        <form id="form-payment" method="POST">
            <div class="container">
                <div class="left-section">
                    <h3>Choose payment method</h3>
                    <label class="radio-label">
                        <input type="radio" name="payment" id="card-method"> Card
                        <img src="assets/multimedia/pictures/logos/card_method.png" alt="Card" id="card">
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="payment"> PayPal
                        <img src="assets/multimedia/pictures/logos/paypal_method.png" alt="PayPal" id="paypal">
                    </label>
                    
                    <h3>Cards</h3>
                    <div class="cards-container" style="display: none;">
                        <?php foreach($cards_user as $cu):?>
                            <label class="card-option">
                                <input type="radio" name="card">
                                <?php $lastDig = substr($cu['number'], -4); ?>
                                <img src="assets/multimedia/pictures/logos/visa_color.png" alt="Visa" width="30px"> **** <?= htmlspecialchars($lastDig); ?>
                            </label>
                        <?php endforeach;?>
                    </div>
                    <button id="addCardButton" class="gray-button">ADD NEW CARD</button>
                </div>
                <div class="right-section"></div>
            </div>
            
            <div id="addCardOverlay" class="overlay" style="display: none;">
            <div class="modal-content">
                <h3>Add Card</h3>
                <form method="POST" action="paymentMethod.php" id="cards-form">
                    <input type="text" name="card" placeholder="Card number" pattern="\d{13,}" minlength="13" required><br>
                    <input type="text" name="cardholder" placeholder="Cardholder name" required><br>
                    <input type="date" name="expiration" id="expiration" required><br>
                    <input type="text" name="cvv" placeholder="CVV" pattern="[0-9]{3}" required><br>
                    <div class="modal-buttons">
                        <button type="button" id="closecancel" class="button">CANCEL</button>
                        <button type="submit" class="button">ADD CARD</button>
                    </div>
                </form>
            </div>
        </div>
        </form>
        
        <div id="bookingOverlay" class="overlay" style="display: none">
            <div class="modal">
                <h3>Booked successfully</h3>
                <p>We sent you a confirmation email of your reservation. You can cancel before one day of the agreed date.</p>
                <button id="continueBookingButton" class="button" onclick="redirigePag('index.php')">CONTINUE BOOKING</button>
            </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectedRoom = JSON.parse(localStorage.getItem('selectedRoom'));

            if (!selectedRoom) return;

            const total = sessionStorage.getItem('totalRoom');

            // Mostrar resumen
            document.querySelector('.right-section').innerHTML = `
                <h3>Rooms: ${selectedRoom.rooms_num}</h3>
                <p>- ${selectedRoom.type} Room</p>
                <h3>Total: <strong>${total}</strong></h3>
                <div class="button-container">
                    <button class="gray-button" onclick="redirigePag('booking.php', 2)">BACK</button>
                    <button id="continuePaymentButton" class="button" type="button">CONTINUE WITH PAYMENT</button>
                </div>
            `;

        });

        // Delegación para el botón generado dinámicamente
        document.addEventListener("click", function(e) {
            if (e.target && e.target.id === "continuePaymentButton") {

                // Validación de método de pago
                const selectedPaymentMethod = document.querySelector('input[name="payment"]:checked');
                if (!selectedPaymentMethod) {
                    alert("Please select a payment method.");
                    return;
                }

                if (selectedPaymentMethod.id === "card-method") {
                    const selectedCard = document.querySelector('.cards-container input[name="card"]:checked');
                    if (!selectedCard) {
                        alert("Please select one of your saved cards.");
                        return;
                    }
                }

                const form = document.getElementById("form-payment");
                const selectedRoom = JSON.parse(localStorage.getItem('selectedRoom'));

                fetch("includes/booking_process.php", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(selectedRoom)
                })
                .then(res => res.text()) // This is enough; .json() is not needed if you're expecting plain text.
                .then(result => {
                    if (result === "success") {
                        localStorage.removeItem("selectedRoom");
                        sessionStorage.removeItem("totalRoom");
                        document.getElementById("bookingOverlay").style.display= "flex";
                    } else {
                        alert("Error: " + result);
                    }
                })
                .catch(error => {
                    console.error("Fetch error:", error);
                    alert("An error occurred. Please try again.");
                });

            }
            if (e.target && e.target.id === "continueBookingButton") {
                document.getElementById("bookingOverlay").style.display = "none";
            }
        });

        // Mostrar tarjetas si se selecciona "Card"
        document.addEventListener('DOMContentLoaded', () => {
            const cardRadio = document.getElementById("card-method");
            const cardsContainer = document.querySelector(".cards-container");

            if (cardRadio.checked) {
                cardsContainer.style.display = "block";
            }

            cardRadio.addEventListener("change", function () {
                if (this.checked) {
                    cardsContainer.style.display = "block";
                }
            });

            const paypalRadio = document.querySelector('input[name="payment"]:not(#card-method)');
            paypalRadio.addEventListener("change", function () {
                if (this.checked) {
                    cardsContainer.style.display = "none";
                }
            });
        });

        // Mostrar modal
        document.getElementById("addCardButton").addEventListener("click", (e) => {
            e.preventDefault(); // Previene el comportamiento por defecto del botón
            document.getElementById("addCardOverlay").style.display = "flex";
            const today = new Date().toISOString().split('T')[0];
            document.getElementById("expiration").min = today;
        });

        // Ocultar modal
        document.getElementById("closecancel").addEventListener("click", () => {
            document.getElementById("addCardOverlay").style.display = "none";
        });

        function redirigePag(address, xd){
                if(xd===1 ){
                    localStorage.removeItem("selectedRoom");
                    localStorage.removeItem("availableRooms");
                }
                window.location.href = address;
            }
        </script>

    </body>
</html>
