
/**
 * APLICAR TRANSICIONES A LOS DIVS --> ROOMS & SUITS
**/
document.addEventListener("DOMContentLoaded", function () {
    const roomCards = document.querySelectorAll(".room-card");

    roomCards.forEach((card) => {
        const overlay = card.querySelector(".room-overlay");
        const mainInfo = card.querySelector(".room-main-info"); // Info principal que desaparece
        const hoverInfo = card.querySelector(".room-hover-info"); // Info que aparece al pasar el cursor

        card.addEventListener("mouseenter", () => {
            overlay.style.opacity = "1";
            overlay.style.transform = "translateY(0)";
            mainInfo.style.opacity = "0"; // Oculta la info principal
        });

        card.addEventListener("mouseleave", () => {
            overlay.style.opacity = "0";
            overlay.style.transform = "translateY(100%)";
            mainInfo.style.opacity = "1"; // Muestra de nuevo la info principal
        });
    });
});