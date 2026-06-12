<?php
require_once 'includes/config.php';
session_start();

$db = new CAD();

if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["card"])) {
    $number = $_POST["card"];
    $cardholder = $_POST["cardholder"];
    $expiry = $_POST["expiration"];
    $cvv = $_POST["cvv"];

    if (!preg_match('/^\d{13,19}$/', $number)) die("Invalid card number.");
    if (!preg_match('/^[0-9]{3}$/', $cvv)) die("Invalid CVV.");

    try {
        $success = $db->addCard($id_user, $number, $cardholder, $expiry, $cvv);
        if (!$success) die("Error adding card.");
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}

try {
    $cards_user = $db->getCards($id_user);
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PAYMENT METHOD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="assets/css/payment.css" rel="stylesheet">
</head>
<body>
    <div class="logo">SERENETY BAY</div>

    <form id="form-payment" method="POST">
        <div class="container">
            <div class="left-section">
                <h3>Choose payment method</h3>

                <label class="radio-label">
                    <input type="radio" name="payment" id="card-method"> Card
                    <img src="assets/multimedia/pictures/logos/card_method.png" alt="Card">
                </label>

                <label class="radio-label">
                    <input type="radio" name="payment" id="paypal-method"> PayPal
                    <img src="assets/multimedia/pictures/logos/paypal_method.png" alt="PayPal">
                </label>

                <h3>Cards</h3>
                <div class="cards-container" style="display: none;">
                    <?php foreach ($cards_user as $cu): ?>
                        <?php $lastDig = substr($cu['number'], -4); ?>
                        <label class="card-option">
                            <input type="radio" name="card">
                            <img src="assets/multimedia/pictures/logos/visa_color.png" alt="Visa" width="30px">
                            **** <?= htmlspecialchars($lastDig); ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button id="addCardButton" type="button" class="gray-button">ADD NEW CARD</button>
            </div>

            <div class="right-section">
                <!-- Filled by JS -->
            </div>
        </div>
    </form>

    <!-- Modal -->
    <div id="addCardOverlay" class="overlay" style="display: none;">
        <form class="modal" method="POST" action="paymentMethod2.php" id="cards-form">
            <h3>Add Card</h3>
            <input type="text" name="card" placeholder="Card number" pattern="\d{13,19}" minlength="13" required><br>
            <input type="text" name="cardholder" placeholder="Cardholder name" required><br>
            <input type="date" name="expiration" id="expiration" required><br>
            <input type="text" name="cvv" placeholder="CVV" pattern="\d{3}" required><br>
            <button type="button" id="closecancel" class="button">CANCEL</button>
            <button type="submit" class="button">ADD CARD</button>
        </form>
    </div>

    <!-- Booking success overlay -->
    <div id="bookingOverlay" class="overlay" style="display: none;">
        <div class="modal">
            <h3>Booked successfully</h3>
            <p>A confirmation email has been sent to you.</p>
            <button id="continueBookingButton" class="button" onclick="window.location.href='index.php'">CONTINUE BOOKING</button>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectedRoom = JSON.parse(localStorage.getItem('selectedRoom'));
        const total = sessionStorage.getItem('totalRoom');

        if (selectedRoom) {
            document.querySelector('.right-section').innerHTML = `
                <h3>Rooms: ${selectedRoom.rooms_num}</h3>
                <p>- ${selectedRoom.type} Room</p>
                <p>Dates: ${selectedRoom.checkIn} to ${selectedRoom.checkOut}</p>
                <h3>Total: <strong>$${total}</strong></h3>
                <div class="button-container">
                    <button class="gray-button" onclick="window.location.href='bookingRoomsPage.php?room_id=${selectedRoom.id}'">BACK</button>
                    <button id="continuePaymentButton" class="button" type="button">CONTINUE WITH PAYMENT</button>
                </div>
            `;
        }

        const cardRadio = document.getElementById("card-method");
        const paypalRadio = document.getElementById("paypal-method");
        const cardsContainer = document.querySelector(".cards-container");

        cardRadio.addEventListener("change", () => {
            if (cardRadio.checked) cardsContainer.style.display = "block";
        });

        paypalRadio.addEventListener("change", () => {
            if (paypalRadio.checked) cardsContainer.style.display = "none";
        });

        // CONTINUE WITH PAYMENT
        document.addEventListener("click", (e) => {
            if (e.target && e.target.id === "continuePaymentButton") {
                const paymentMethod = document.querySelector('input[name="payment"]:checked');
                if (!paymentMethod) return alert("Please select a payment method.");

                if (paymentMethod.id === "card-method") {
                    const selectedCard = document.querySelector('.cards-container input[name="card"]:checked');
                    if (!selectedCard) return alert("Please select a saved card.");
                }

                fetch("includes/booking_process.php", {
                    method: "POST",
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(selectedRoom)
                })
                .then(res => res.text())
                .then(result => {
                    if (result === "success") {
                        localStorage.removeItem("selectedRoom");
                        sessionStorage.removeItem("totalRoom");
                        document.getElementById("bookingOverlay").style.display = "flex";
                    } else {
                        alert("Error: " + result);
                    }
                }).catch(err => alert("Unexpected error: " + err));
            }
        });

        // Add new card modal
        document.getElementById("addCardButton").addEventListener("click", () => {
            document.getElementById("addCardOverlay").style.display = "flex";
            const today = new Date().toISOString().split('T')[0];
            document.getElementById("expiration").min = today;
        });

        // Close modal
        document.getElementById("closecancel").addEventListener("click", () => {
            document.getElementById("addCardOverlay").style.display = "none";
        });

        function redirigePag(address){
            localStorage.removeItem("selectedRoom");
            localStorage.removeItem("availableRooms");
            window.location.href = address;
        }
    });
    </script>
</body>
</html>
