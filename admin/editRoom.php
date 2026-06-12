<?php

require_once '../includes/config.php';

$db = new CAD();
session_start();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid ID.";
    exit;
}
$id = (int) $_GET["id"];
$_SESSION['current_room'] = $id;

$room = $db->getRoom($id);
$room_images = $db->getRoomImages($id);

if (!$room) {
    echo "Room not found.";
    exit;
}

?>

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
        <form class="grid" id="form-add" action="updateRoom.php" method="POST" enctype="multipart/form-data">
            <div>
                <label>Type *</label>
                <select id="type" name="type" required>
                    <option value="<?= $room['type'] ?>">-- Select the type --</option>
                </select>
            </div>
            <div>
                <label>Price per day *</label>
                <input type="number" min="0" name="price" step="0.01" value="<?= $room['price'] ?>" required >
            </div>
            <div>
                <label>Size (m^2)</label>
                <input type="number" name="size" min="0" step="0.01" value="<?= $room['size'] ?>" required>
            </div>
            <div>
                <label>Capacity *</label>
                <input type="number" name="capacity" min="1" value="1" value="<?= $room['capacity'] ?>" required>
            </div>
            <div>
                <label>Beds *</label>
                <input type="number" name="beds" min="1" value="1" value="<?= $room['beds'] ?>" required>
            </div>
            <div>
                <label>Status *</label>
                <select id="status" name="status" value="<?= $room['status'] ?>" required>
                    <option value="">-- Select the status --</option>
                </select>
            </div>
            <div>
                <label>Bathrooms *</label>
                <input type="number" name="baths" min="1" value="<?= $room['baths'] ?>" required>
            </div>
            <div>
                <label>Floor *</label>
                <select id="floor" name="floor" value="<?= $room['floor'] ?>" required>
                    <option value="">-- Select the floor --</option>
                </select>
            </div>
            <div>
                <label>Number *</label>
                <input type="number" name="number" value="<?= $room['number'] ?>" required>
            </div>
            <div style="grid-column: span 2;">
                <label>Description *</label>
                <textarea rows="3" name="description" required><?= htmlspecialchars($room['description']) ?></textarea>
            </div>
            <div class="photo-box">
                <label>Photos (5 max) *</label>
                <?php if (empty($room_images)): ?>
                    <div>+</div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                <?php else: ?>
                    <?php foreach ($room_images as $img): ?>
                        <?php $base64 = base64_encode($img['image_data']); ?>
                        <div>
                            <img src="data:image/jpeg;base64,<?= $base64 ?>" alt="Image room" width="60px" height="60px">
                        </div>
                    <?php endforeach; ?>
                    <?php for ($i=count($room_images); $i<5; $i++): ?>
                        <div></div>
                    <?php endfor; ?>
                <?php endif; ?>
                <input type="file" name="room_images[]" multiple accept="image/*">
                <small>Selecciona entre 1 y 5 imágenes</small>
            </div>
            <div class="buttons">
                <button class="done" id="done-btn" type="submit">DONE</button>
                <button class="cancel" id="cancel-btn" type="button" onclick="redirige('rooms.php')">CANCEL</button>
            </div>
        </form>
    </div>
    
    <script>
        const currentType = "<?= strtolower($room['type']) ?>";
        const currentStatus = "<?= strtolower($room['status']) ?>";
        const currentFloor = "<?= strtolower($room['floor']) ?>";

        function redirige(address){
            var answer = confirm('Are you sure to exit');
            if (answer) window.location.href = address;
        }


    </script>
    <script src="/hotel_reservaciones/assets/js/editRoom.js"></script>

</body>
</html>
