// Obtener los contenidos y botones
const resetContents = document.querySelectorAll('.content'); // Cambio de "contents"
const backButton = document.getElementById('back-btn');
const sendButton = document.getElementById('send-btn');

let resetIndex = 0; // Cambio de "currentIndex"

// Función para mostrar solo el contenido actual
function showResetContent(index) {
    if (index < 0 || index >= resetContents.length) return; // Evita índices inválidos

    resetIndex = index; // Actualizar el índice actual

    resetContents.forEach((content, i) => {
        content.style.display = i === index ? 'block' : 'none';
    });

    // Configuración de botones según el contenido actual
    if (resetIndex === 0) {
        backButton.textContent = "BACK";
        sendButton.textContent = "SEND";

        backButton.onclick = () => window.location.href = "login.php";
        sendButton.onclick = () => showResetContent(resetIndex + 1); // Mostrar siguiente contenido
    } 
    else if (resetIndex === 1) {
        backButton.textContent = "HOME";
        sendButton.textContent = "LOG IN";

        backButton.onclick = () => window.location.href = "../index.php";
        sendButton.onclick = () => window.location.href = "login.php";
    }
}

showResetContent(resetIndex);