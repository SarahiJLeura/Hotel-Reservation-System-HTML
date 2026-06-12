<?php
require_once '../includes/config.php';

$db = new CAD();
session_start();

$email_user = $_SESSION['email'];
if ($_SESSION["role"] == 'admin') $email_user = "ADMIN HOTEL";

$sends = $db->getMessagesSended($email_user);
$receives = $db->getMessagesReceived($email_user);
$star_messages = $db->getMessagesStar($email_user);
$trash_messages = $db->getMessagesTrash($email_user);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INBOX</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        .logo {
            color: #dba765;
            font-family: serif;
            font-weight: normal;
            font-size: 25px;
            padding: 40px;
        }

        h1 {
            font-size: 30px;
            padding: 0 80px;
            font-family: serif;
            font-weight: normal;
        }

        .background-menu {
            background-color: #d9d9d9;
            position: relative;
        }

        .hamburger {
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 1001;
        }

        .menu {
            position: fixed;
            top: 25%;
            left: -250px;
            width: 250px;
            height: 75%;
            background-color: #d9d9d9;
            display: flex;
            flex-direction: column;
            padding-top: 60px;
            transition: left 0.3s ease;
            z-index: 1000;
        }

        .menu.open {
            left: 0;
        }

        .menu a {
            padding: 15px 20px;
            text-decoration: none;
            color: black;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #444;
        }

        .menu img {
            width: 20px;
            height: 20px;
        }

        .index {
            display: flex;
            justify-content: space-between;
        }

        .container-messages {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #f8f5f0;
        }

        .container-messages img {
            cursor: pointer;
        }

        .message {
            width: 80%;
            padding: 15px 10%;
            display: flex;
        }

        .message p:last-child {
            margin-left: auto;
        }

        button {
            padding: 10px;
            width: 20%;
            border: none;
            color: #fff;
            cursor: pointer;
            transition: background ease 0.3s;
            background-color: #dba765;
            margin-left: 65%;
            margin-bottom: 50px;
            font-family: serif;
        }

        button:hover {
            background-color: #000;
        }

        .container-contenido {
            margin: 80px 15%;
            width: 70%;
        }

        .star-icon {
            width: 20px;
            height: 20px;
        }

        @media screen and (min-width: 1024px) {
            .hamburger {
                display: none;
            }

            .menu {
                position: static;
                width: 80%;
                height: auto;
                flex-direction: row;
                background-color: #d9d9d9;
                padding: 0;
                display: flex !important;
            }

            .menu a {
                border: none;
                color: black;
            }
        }
    </style>
</head>
<body>

    <div class="logo">SERENETY BAY</div>
    <h1>Inbox</h1>

    <header class="background-menu">
        <div class="hamburger" onclick="toggleMenu()">
            <img src="/hotel_reservaciones/assets/multimedia/pictures/icons/menu_30dp_black.svg" alt="Menú">
        </div>

        <nav class="menu" id="menu">
            <a href="#" data-section="inbox" class="index">
                Inbox
                <img src="../assets/multimedia/pictures/icons/mark_email_unread.svg" alt="Inbox">
            </a>
            <a href="#" data-section="sent" class="index">
                Sent
                <img src="../assets/multimedia/pictures/icons/send.svg" alt="Sent">
            </a>
            <a href="#" data-section="starred" class="index">
                Starred
                <img src="../assets/multimedia/pictures/icons/star.svg" alt="Starred">
            </a>
            <a href="#" data-section="trash" class="index">
                Trash
                <img src="../assets/multimedia/pictures/icons/delete.svg" alt="Trash">
            </a>
        </nav>
    </header>

    <div class="container-contenido">

        <section id="inbox" class="section">
            <h1>Received</h1>
            <div class="container-messages">
                <?php if (empty($receives)): ?>
                    <p>There aren't messages received</p>
                <?php endif; ?>
                <?php foreach ($receives as $re): ?>
                    <div class="message"
                        data-sender="<?= htmlspecialchars($re['sender']) ?>"
                        data-date="<?= htmlspecialchars($re['sended_date']) ?>"
                        data-asunto="<?= htmlspecialchars($re['asunto']) ?>"
                        data-message="<?= htmlspecialchars($re['message']) ?>"
                        onclick="openMessageModalFromElement(this)">
                        <img src="../assets/multimedia/pictures/icons/delete.svg" class="action-icon" data-id="<?= $re['id'] ?>" data-action="trash" alt="Trash">
                        <img src="../assets/multimedia/pictures/icons/<?= $re["type"] === "starred" ? 'star_black.png' : 'star.svg' ?>" 
                             class="action-icon star-icon" 
                             data-id="<?= $re['id'] ?>" 
                             data-action="<?= $re["type"] === "starred" ? 'unstar' : 'star' ?>" 
                             alt="Star">
                        <?php if ($re["status"] === "unread"): ?>
                            <strong>
                                <p><?= htmlspecialchars($re['sender']) ?></p>
                                <p><?= htmlspecialchars($re['sended_date']) ?></p>
                            </strong>
                        <?php else: ?>
                            <p><?= htmlspecialchars($re['sender']) ?></p>
                            <p><?= htmlspecialchars($re['sended_date']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="sent" class="section">
            <h1>Sent</h1>
            <div class="container-messages">
                <?php if (empty($sends)): ?>
                    <p>There aren't messages sent</p>
                <?php endif; ?>
                <?php foreach ($sends as $se): ?>
                    <div class="message">
                        <img src="../assets/multimedia/pictures/icons/delete.svg" class="action-icon" data-id="<?= $se['id'] ?>" data-action="trash" alt="Trash">
                        <img src="../assets/multimedia/pictures/icons/<?= $se["type"] === "starred" ? 'star_black.png' : 'star.svg' ?>" 
                             class="action-icon star-icon" 
                             data-id="<?= $se['id'] ?>" 
                             data-action="<?= $se["type"] === "starred" ? 'unstar' : 'star' ?>" 
                             alt="Star">
                        <p><?= htmlspecialchars($se['sender']) ?></p>
                        <p><?= htmlspecialchars($se['sended_date']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="starred" class="section">
            <h1>Starred</h1>
            <div class="container-messages">
                <?php if (empty($star_messages)): ?>
                    <p>There aren't messages starred</p>
                <?php endif; ?>
                <?php foreach ($star_messages as $st): ?>
                    <div class="message">
                        <img src="../assets/multimedia/pictures/icons/delete.svg" class="action-icon" data-id="<?= $st['id'] ?>" data-action="trash" alt="Trash">
                        <img src="../assets/multimedia/pictures/icons/<?= $st["type"] === "starred" ? 'star_black.png' : 'star.svg' ?>" 
                             class="action-icon star-icon" 
                             data-id="<?= $st['id'] ?>" 
                             data-action="<?= $st["type"] === "starred" ? 'unstar' : 'star' ?>" 
                             alt="Star">
                        <?php if ($st["status"] === "unread" && $st["sender"] !== "ADMIN HOTEL"): ?>
                            <strong>
                                <p><?= htmlspecialchars($st['sender']) ?></p>
                                <p><?= htmlspecialchars($st['sended_date']) ?></p>
                            </strong>
                        <?php else: ?>
                            <p><?= htmlspecialchars($st['sender']) ?></p>
                            <p><?= htmlspecialchars($st['sended_date']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="trash" class="section">
            <h1>Trash</h1>
            <div class="container-messages">
                <?php if (empty($trash_messages)): ?>
                    <p style="font-size:16px; font-family: sans-serif;">There is nothing in the trash</p>
                <?php endif; ?>
                <?php foreach ($trash_messages as $tr): ?>
                    <div class="message">
                        <img src="../assets/multimedia/pictures/icons/delete.svg" class="action-icon" data-id="<?= $tr['id'] ?>" data-action="delete" alt="Delete">
                        <?php if ($tr["status"] === "unread"): ?>
                            <strong>
                                <p><?= htmlspecialchars($tr['sender']) ?></p>
                                <p><?= htmlspecialchars($tr['sended_date']) ?></p>
                            </strong>
                        <?php else: ?>
                            <p><?= htmlspecialchars($tr['sender']) ?></p>
                            <p><?= htmlspecialchars($tr['sended_date']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div id="messageModal" style="display:none; position:fixed; top:10%; left:50%; transform:translateX(-50%); background:#fff; padding:20px; border:1px solid #ccc; z-index:9999; width:50%;">
        <h3>Message Details</h3>
        <p><strong>From:</strong> <span id="modalSender"></span></p>
        <p><strong>Date:</strong> <span id="modalDate"></span></p>
        <p><strong>Header:</strong> <span id="modalAsunto"></span></p>
        <p><strong>Message:</strong></p>
        <p id="modalContent"></p>
        <textarea id="replyContent" placeholder="Write your reply..." style="width:100%; height:100px;"></textarea>
        <br><br>
        <button onclick="sendReply()">Send Reply</button>
        <button onclick="closeModal()">Close</button>
        <input type="hidden" id="replyToEmail">
    </div>

    <button onclick="redirigePag('../index.php')">EXIT</button>

    <script>
        function toggleMenu() {
            const menu = document.getElementById("menu");
            menu.classList.toggle("open");
        }

        document.querySelectorAll('.menu a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const sectionId = this.getAttribute('data-section');
                document.querySelectorAll('.section').forEach(sec => {
                    sec.style.display = 'none';
                });
                document.getElementById(sectionId).style.display = 'block';
                document.getElementById("menu").classList.remove("open");
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.section').forEach(sec => {
                sec.style.display = 'none';
            });
            document.getElementById('inbox').style.display = 'block';
        });

        function redirigePag(ruta) {
            window.location.href = ruta;
        }
    </script>
    <script>
    function openMessageModal(sender, date, asunto, content) {
        document.getElementById('modalSender').innerText = sender;
        document.getElementById('modalDate').innerText = date;
        document.getElementById('modalContent').innerText = content;
        document.getElementById('modalAsunto').innerText = asunto;
        document.getElementById('replyToEmail').value = sender;
        document.getElementById('messageModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('messageModal').style.display = 'none';
    }

    function sendReply() {
        const replyContent = document.getElementById('replyContent').value;
        const receiverMail = document.getElementById('modalSender').innerText;


        if (!replyContent.trim()) {
            alert("Reply cannot be empty.");
            return;
        }

        fetch('sendMessage.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                message: replyContent,
                asunto: "Reply message",
                receiver: receiverMail
            })
        })
        .then(response => response.json())
        .then(data => {
            alert("Message sent successfully!");
            closeModal();
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Failed to send message.");
        });
    }
    </script>

    <script>
        function openMessageModalFromElement(el) {
            const sender = el.dataset.sender;
            const date = el.dataset.date;
            const asunto = el.dataset.asunto;
            const message = el.dataset.message;

            openMessageModal(sender, date, asunto, message);
        }
    </script>


    <script src="/hotel_reservaciones/assets/js/inbox.js"></script>
</body>
</html>
