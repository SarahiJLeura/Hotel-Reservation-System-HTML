/**TIPOS DE HABITACIONES EN SELECT */
types = ['Single', 'Double', 'Superior', 'Deluxe', 'Other'];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("type");

  types.forEach(type => {
    const option = document.createElement("option");
    option.value = type.toLowerCase().replace(/\s+/g, '-');
    option.textContent = type;
    select.appendChild(option);
  });
});

/** POSIBLES STATUS DE LA HABITACION   */
statusRooms = ['available', 'occupied', 'reserved', 'out_of_order', 'no_show', 'check_in', 'check_out'];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("status");

  statusRooms.forEach(status => {
    const option = document.createElement("option");
    option.value = status.toLowerCase().replace(/\s+/g, '-');
    option.textContent = status;
    select.appendChild(option);
  });
});

/** POSIBLES PISOS DEL HOTEL PARA LAS HABITACIONES   */
floors = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J",
  "K", "L", "M", "N", "O", "P", "Q", "R", "S",
  "T", "U", "V", "W", "X", "Y", "Z"
];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("floor");

  floors.forEach(floor => {
    const option = document.createElement("option");
    option.value = floor.toLowerCase().replace(/\s+/g, '-');
    option.textContent = floor;
    select.appendChild(option);
  });
});