<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">       
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            
            .img-encabezado{background-image: url(assets/multimedia/pictures/rooms/hotel-rooms-2.jpg);}

            .container-contenido{
                display: flex; 
                flex-direction: column; 
                align-content: center; 
                justify-content: center;
                margin: 100px 10%;
                gap: 25px;
            }

            .container-contenido h2{font-family: serif;}
            .room-card{ display: flex; margin-top: 25px;}

            .img-room{ width: 20%; height: auto; }
            .info-room{
                display: flex; flex-direction: column;
                background-color: #f8f5f0;
                width: 70%;
                padding: 20px 5%;
            }
            .details-room{ font-style: italic; display: flex; }
            .details-room p:last-child{margin-left: auto;}
            .book-btn {
                background-color: #dba765; 
                color:#fff; 
                align-self: flex-end; 
                cursor: pointer; 
                transition: background ease 0.3s;
            }
            .book-btn:hover{ background-color: #000;}

            @media screen and (min-width: 0px) and (max-width: 1024px){
                .img-room{ width: 80%; height: auto; }
                .details-room{flex-direction: column;}
                .room-card{ flex-direction: column; align-items: center;}
                .details-room p:last-child{margin-left: 0;}
            }
        </style>

        <title>SEARCH RESULTS</title>
    </head>
    <body>
        <?php include 'header.php'; ?>

        <div class="encabezado">
            <div class="img-encabezado"></div>
            <div class="overlay"></div>
            <div class="titulo-encab"><h1 style="font-weight: bold;">Search Results</h1></div>
        </div>

        <div class="container-contenido">
            <h4 style="text-align: center;">THE SERENETY BAY HOTEL</h4>
            <div id="room-results"></div>
        </div>

        <?php include 'footer.php'; ?>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const data = JSON.parse(localStorage.getItem('availableRooms'));

                const rooms = data[0];
                const input = data[1];

                if (!data || data.length === 0) {
                    document.getElementById('room-results').innerHTML = '<p>No rooms available for those dates.</p>';
                    return;
                }

                let html = '';
                rooms.forEach((room, index) => {
                    html += `
                        <div class="room-card">
                            ${room.image_data ? `
                                <img class="img-room" src="data:image/jpeg;base64,${room.image_data}" 
                                    alt="${room.type}">
                            ` : ''}
                            <div class="info-room">
                                <h2>${room.type} room</h2>
                                <div class="details-room">
                                    <p> ${room.size} m² / ${room.beds} beds / ${room.baths} baths </p>
                                    <p><strong>Price:</strong> $ ${room.price}</p>
                                </div>
                                <p>${room.description}</p>
                                <p><strong>Capacity:</strong> ${room.capacity}</p>
                                <p><strong>Room Number:</strong> ${room.floor} - ${room.number}</p>
                                <button class="book-btn" data-index="${index}">Book Now</button>
                            </div>
                        </div>
                    `;
                });

                document.getElementById('room-results').innerHTML = html;

                const btnBook = document.querySelectorAll('.book-btn');

                if (sessionStorage.getItem('isLoggedIn') === 'true') {
                    btnBook.forEach(button => {
                        button.onclick = () => {
                            const roomIndex = button.getAttribute('data-index');

                            const selectedRoom = {
                                ...rooms[roomIndex],
                                checkIn: input[0],
                                checkOut: input[1],
                                adults: input[2],
                                children: input[3],
                                rooms_num: 1
                            };
                            localStorage.setItem('selectedRoom', JSON.stringify(selectedRoom));
                            window.location.href = "booking.php";
                        };
                    });
                } else {
                    btnBook.forEach(button => {
                        button.onclick = () => {
                            const roomIndex = button.getAttribute('data-index');
                            if (!rooms[roomIndex] || !input || input.length < 5) {
                                alert("Error reading room or input data.");
                                return;
                            }
                            const selectedRoom = {
                                ...rooms[roomIndex],
                                checkIn: input[0],
                                checkOut: input[1],
                                adults: input[2],
                                children: input[3],
                                rooms_num: 1
                            };
                            alert('You must log in first!');
                            sessionStorage.setItem('redirectAfterLogin', '../booking.php');
                            localStorage.setItem('selectedRoom', JSON.stringify(selectedRoom));
                            window.location.href = "user/login.php";
                        };
                    });
                }
            });
        </script>

    </body>
</html>