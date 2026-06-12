<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/hotel_reservaciones/assets/css/addRooms.css" rel="stylesheet" type="text/css" />
    <title>Add Room</title>
</head>
<body>
    <div class="logo">SERENETY BAY</div>
    <div class="container">
        <h1>Add Room</h1>
        <form class="grid" id="form-add" method="POST" enctype="multipart/form-data">
            <div>
                <label>Type *</label>
                <select id="type" name="type" required>
                    <option value="">-- Select the type --</option>
                </select>
            </div>
            <div>
                <label>Price per day *</label>
                <input type="number" min="0" name="price" step="0.01" required >
            </div>
            <div>
                <label>Size (m^2)</label>
                <input type="number" name="size" min="0" step="0.01" required >
            </div>
            <div>
                <label>Capacity *</label>
                <input type="number" name="capacity" min="1" value="1" required>
            </div>
            <div>
                <label>Beds *</label>
                <input type="number" name="beds" min="1" value="1" required>
            </div>
            <div>
                <label>Status *</label>
                <select id="status" name="status" required>
                    <option value="">-- Select the status --</option>
                </select>
            </div>
            <div>
                <label>Bathrooms *</label>
                <input type="number" name="baths" min="1" value="1" required>
            </div>
            <div>
                <label>Floor *</label>
                <select id="floor" name="floor" required>
                    <option value="">-- Select the floor --</option>
                </select>
            </div>
            <div>
                <label>Number *</label>
                <input type="number" name="number" placeholder="ex: 15" required>
            </div>
            <div style="grid-column: span 2;">
                <label>Description *</label>
                <textarea rows="3" name="description" required></textarea>
            </div>
            <div class="photo-box">
                <label>Photos*</label>
                <div>+</div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <input type="file" name="room_images[]" multiple accept="image/*" required>
                <small>Selecciona entre 1 y 5 imágenes</small>
            </div>
            <div class="buttons">
                <input class="done" id="done-btn" type="button" value="DONE"></input>
                <button class="cancel" id="cancel-btn">CANCEL</button>
            </div>
        </form>
    </div>

    <script src="/hotel_reservaciones/assets/js/addRoom.js"></script>
   <script>
    document.getElementById("cancel-btn").addEventListener("click", function () {
        if (confirm("Are you sure you want to cancel?")) {
            window.location.href = "/hotel_reservaciones/admin/rooms.php";
        }
    });

    document.getElementById("done-btn").addEventListener("click", function () {
        const form = document.getElementById("form-add");
        const formData = new FormData(form);

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        fetch("../includes/addRoom_process.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text()) // This is enough; `.json()` is not needed if you're expecting plain text.
        .then(result => {
            if (result === "success") {
                alert("Room added successfully!");
                window.location.href = "/hotel_reservaciones/admin/rooms.php";
            } else {
                alert("Error: " + result);
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            alert("An error occurred. Please try again.");
        });
    });
</script>

</body>
</html>
