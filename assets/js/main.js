/**
 * CAMBIAR DE MENU DE OPCIONES CUANDO SE HA HECHO LOGIN EN LA PAGINA
 */

document.addEventListener("DOMContentLoaded", function () {
    const loginContainer = document.getElementById("login-container");
    const navLinks = document.getElementById("nav-links");

    const isLoggedIn = sessionStorage.getItem("isLoggedIn");
    const role = sessionStorage.getItem("role"); // 'admin' o 'normal'

    if (isLoggedIn && role) {
        // Mostrar contenido de sesión según rol
        let menuHTML = `
            <div class="dropdown" onclick="toggleDropdown(event, this)">
                <img src="/hotel_reservaciones/assets/multimedia/pictures/icons/profile.png" alt="Profile" class="profile-pic">
                <ul class="dropdown-content">
                    <li><a href="/hotel_reservaciones/user/profile.php">Profile</a></li>
                    <li><a href="/hotel_reservaciones/user/inbox.php">Inbox</a></li>
                    <li><a href="/hotel_reservaciones/user/history.php">History booking</a></li>`;

        // Agregar opción admin si es rol admin
        if (role === "admin") {
            menuHTML += `<li><a href="/hotel_reservaciones/admin/reportes.php">Reports</a></li>`;
        }

        menuHTML += `
                    <li><a href="#" onclick="logout()">Log out</a></li>
                </ul>
            </div>
            <style>
                #login-container { background-color: #fff; border-radius: 30px;}
                @media screen and (min-width: 1025px){
                    .dropdown-content li a{font-family: sans-serif;}
                }
            </style>
        `;

        loginContainer.innerHTML = menuHTML;

        // Reemplazar el item de Rooms & Suits según rol
        const roomsHTML = (role === "admin") ?
            `
            <li class="dropdown" onclick="toggleDropdown(event, this)">
                <a href="/hotel_reservaciones/admin/rooms.php" class="dropbtn" id="img-btn-rooms">
                    ROOMS & SUITS
                </a>
            </li>
            `
            :
            `
            <li class="dropdown" onclick="toggleDropdown(event, this)">
                <a class="dropbtn" id="img-btn-rooms">
                    <div>ROOMS & SUITS</div>
                    <div class="icon drop-rooms"></div> 
                </a>
                <ul class="dropdown-content">
                    <li><a href="/hotel_reservaciones/rooms.php#room1">Rooms 01</a></li>
                    <li><a href="/hotel_reservaciones/rooms.php#room2">Rooms 02</a></li>
                    <li><a href="/hotel_reservaciones/rooms.php#single">Single Room</a></li>
                </ul>
            </li>
            `;

        // Reemplazar el menú actual (Rooms & Suits)
        const roomsLi = document.querySelector("#nav-links li:nth-child(3)");
        if (roomsLi) {
            roomsLi.outerHTML = roomsHTML;
        }

    } else {
        // Usuario no logueado
        loginContainer.innerHTML = `
            <a href="/hotel_reservaciones/user/login.php">
                <div class="dropbtn" id="img-btn-login">
                    <div>LOGIN</div>
                </div>
            </a>
        `;
    }
});

// Función para cerrar sesión
function logout() {
    sessionStorage.clear();
    window.location.href = "/hotel_reservaciones/user/logout.php";
}