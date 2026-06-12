<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="/hotel_reservaciones/assets/css/booking.css" rel="stylesheet" type="text/css" />

        <title>HOTEL RESERVATION</title>
    </head>
    <body>
        <div class="logo">SERENETY BAY</div>
        
        <form class="container-contenido">
            <div class="booking-form">
                <label>Check In
                    <input type="date" id="check-in" required>
                </label>
        
                <label>Check Out
                    <input type="date" id="check-out" required>
                </label>
        
                <label>Adult
                    <select id="adults">
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </label>
        
                <label>Children
                    <select id="children">
                        <option value="0" selected>0</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </label>
        
                <label id="label-rooms">Rooms
                    <select id="rooms" required>
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </label>
            </div>
    
            <div class="container-total-to-pay">
                <p><b>Room:</b> Room name</p>
                <p><b>Num Rooms:</b> 1</p>
                <p>30 march 25 - 1 april 25</p>
                <p><b>Days:</b> 2</p>
                <p><b>TOTAL: $200</b></p>
                <div class="buttons">
                    <button class="btn-gral" id="cancel" type="button" onclick="redirigePagina('/hotel_reservaciones/index.php', 1)">CANCEL</button>
                    <button  class="btn-gral" id="continue" type="button" onclick="redirigePagina('/hotel_reservaciones/paymentMethod.php', 2)">NEXT</button>
                </div>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectedRoom = JSON.parse(localStorage.getItem('selectedRoom'));

            if (!selectedRoom) return;

            // Rellenar y deshabilitar inputs
            document.getElementById('check-in').value = selectedRoom.checkIn;
            document.getElementById('check-out').value = selectedRoom.checkOut;
            document.getElementById('adults').value = selectedRoom.adults;
            document.getElementById('children').value = selectedRoom.children;
            document.getElementById('rooms').value = selectedRoom.rooms_num;

            ['check-in', 'check-out', 'adults', 'children', 'rooms'].forEach(id => {
                document.getElementById(id).disabled = true;
            });

            // Calcular días
            const date1 = new Date(selectedRoom.checkIn);
            const date2 = new Date(selectedRoom.checkOut);
            const diffTime = Math.abs(date2 - date1);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            const total = diffDays * selectedRoom.price * Number(selectedRoom.rooms_num);
            sessionStorage.setItem('totalRoom', total);

            // Mostrar resumen
            document.querySelector('.container-total-to-pay').innerHTML = `
                <p><b>Room:</b> ${selectedRoom.type} Room</p>
                <p><b>Num Rooms:</b> ${selectedRoom.rooms_num}</p>
                <p>${selectedRoom.checkIn} - ${selectedRoom.checkOut}</p>
                <p><b>Days:</b> ${diffDays}</p>
                <p><b>TOTAL: $${total}</b></p>
                <div class="buttons">
                    <button class="btn-gral" id="cancel" type="button" onclick="redirigePagina('/hotel_reservaciones/index.php', 1)">CANCEL</button>
                    <button  class="btn-gral" id="continue" type="button" onclick="redirigePagina('/hotel_reservaciones/paymentMethod.php', 2)">NEXT</button>
                </div>
            `;

        });

        function redirigePagina(address, xd){
                if (xd==1){
                    answer = confirm("Are you sure to exit?");
                    if(answer){
                        localStorage.removeItem("selectedRoom");
                        localStorage.removeItem("availableRooms");
                        window.location.href = address;
                    }
                }else{
                    window.location.href = address;
                }
            }
        </script>

    </body>
</html>