<?php
require_once '../includes/database.php';
require_once '../includes/config.php';

$conexion = new Conexion();
$db = $conexion->conectar();

$por_pagina = 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $por_pagina;

$sql = "SELECT * FROM rooms LIMIT :inicio, :por_pagina";
$stmt = $db->prepare($sql);
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->bindValue(':por_pagina', $por_pagina, PDO::PARAM_INT);
$stmt->execute();
$habitaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total habitaciones para paginación
$total_sql = "SELECT COUNT(*) AS total FROM rooms";
$total_stmt = $db->prepare($total_sql);
$total_stmt->execute();
$total_resultado = $total_stmt->fetch(PDO::FETCH_ASSOC);
$total_paginas = ceil($total_resultado['total'] / $por_pagina);

$cad = new CAD();
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link href="/hotel_reservaciones/assets/css/headerAndFooter.css" rel="stylesheet" type="text/css" />
    <link href="/hotel_reservaciones/assets/css/roomsAdmin.css" rel="stylesheet" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROOMS ADMIN</title>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="encabezado">
        <div class="img-encabezado"></div>
        <div class="overlay"></div>
        <div class="titulo-encab"><h1 style="font-weight: bold;">Rooms</h1></div>
    </div>

    <div class="container">
        <h3>Serenety Bay Hotel</h3>
        <button id="add-btn" class="btn-room">ADD NEW ROOM</button>
        <h1>Rooms & Suits</h1>

        <form action="buscar_rooms.php" method="GET">
            <input type="text" name="query" placeholder="Buscar habitación..." id="input-room" required>
            <button type="submit" class="btn-room">Search</button>
        </form>

        <!-- MOSTRAR HABITACIONES AQUÍ -->
        <div class="all-rooms">
            <?php foreach ($habitaciones as $h): ?>
                <div class="card">
                    <?php $images = $cad->getRoomImages((int)$h['id']); ?>
                    <?php $base64 = base64_encode($images[0]['image_data']);  ?>
                    <div class="img-room">
                        <img src="data:image/jpeg;base64,<?= $base64 ?>" alt="Image room" style="width:180px; height:180px;">
                    </div>
                    <div class="data-room">
                        <h2><?= htmlspecialchars($h['type']) ?> Room</h2>
                        <div class="meta"><?= $h['size'] ?> m² / <?= $h['beds'] ?> beds / <?= $h['baths'] ?> bathroom<?= $h['baths'] > 1 ? 's' : '' ?></div>
                        <div class="description"><?= nl2br(htmlspecialchars($h['description'])) ?></div>
                        <div class="price">$<?= number_format($h['price'], 2) ?></div>
                        <div class="ubication"><strong><?= htmlspecialchars($h['floor']) ?> - <?= number_format($h['number']) ?></strong></div>
                        <div class="actions">
                            <a href="editRoom.php?id=<?= $h['id'] ?>">Edit ✎</a>
                            <a href="removeRoom.php?id=<?= $h['id'] ?>" onclick="return confirm('¿Are you sure to remove this room?')">
                                <img src="/hotel_reservaciones/assets/multimedia/pictures/icons/delete.svg" width="20px" style="border: 4px solid #777; border-radius: 50%;">
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Paginación -->
        <div style="text-align:center; margin-top:20px;">
            <?php if ($pagina > 1): ?>
                <a href="?pagina=<?= $pagina - 1 ?>">&laquo; Anterior</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <a href="?pagina=<?= $i ?>" style="margin: 0 5px; <?= $i === $pagina ? 'font-weight: bold;' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($pagina < $total_paginas): ?>
                <a href="?pagina=<?= $pagina + 1 ?>">Siguiente &raquo;</a>
            <?php endif; ?>
        </div>

    </div>

    <?php include '../footer.php'; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const addbtn = document.getElementById("add-btn");

            addbtn.onclick = () => {
                window.location.href = "addRooms.php"
            };
        });
    </script>
</body>
</html>
