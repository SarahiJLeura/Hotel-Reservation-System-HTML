types = ['Single', 'Double', 'Superior', 'Deluxe', 'Other'];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("type");

  types.forEach(type => {
    const value = type.toLowerCase().replace(/\s+/g, '-');
    const option = document.createElement("option");
    option.value = value;
    option.textContent = type;
    if (value === currentType) {
      option.selected = true;
    }
    select.appendChild(option);
  });
});

statusRooms = ['available', 'occupied', 'reserved', 'out_of_order', 'no_show', 'check_in', 'check_out'];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("status");

  statusRooms.forEach(status => {
    const value = status.toLowerCase().replace(/\s+/g, '-');
    const option = document.createElement("option");
    option.value = value;
    option.textContent = status;
    if (value === currentStatus) {
      option.selected = true;
    }
    select.appendChild(option);
  });
});


floors = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J",
  "K", "L", "M", "N", "O", "P", "Q", "R", "S",
  "T", "U", "V", "W", "X", "Y", "Z"
];

window.addEventListener("DOMContentLoaded", () => {
  const select = document.getElementById("floor");

  floors.forEach(floor => {
    const value = floor.toLowerCase().replace(/\s+/g, '-');
    const option = document.createElement("option");
    option.value = value;
    option.textContent = floor;
    if (value === currentFloor) {
      option.selected = true;
    }
    select.appendChild(option);
  });
});
