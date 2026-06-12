<?php
require_once '../includes/database.php';
require_once '../includes/config.php';

$conexion = new Conexion();
$pdo = $conexion->conectar();

$cad = new CAD();

$resultados = [];
$busqueda = '';

if (isset($_GET['query'])) {
    $busqueda = trim($_GET['query']);
    if (strlen($busqueda) > 0) {
        $sql = "SELECT * FROM rooms WHERE type LIKE :busqueda";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':busqueda' => "%$busqueda%"]);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link href="/hotel_reservaciones/assets/css/headerAndFooter.css" rel="stylesheet" type="text/css" />
    <link href="/hotel_reservaciones/assets/css/roomsAdmin.css" rel="stylesheet" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
</head>
<body>

<?php include '../header.php'; ?>

<div class="encabezado">
    <div class="img-encabezado"></div>
    <div class="overlay"></div>
    <div class="titulo-encab"><h1>Search Results</h1></div>
</div>

<div class="container">
    <h3>Serenety Bay Hotel</h3>

    <?php if ($busqueda): ?>
        <h2>Results for "<?= htmlspecialchars($busqueda) ?>":</h2>

        <?php if (count($resultados) > 0): ?>
            <div class="all-rooms">
                <?php foreach ($resultados as $h): ?>
                    <div class="card">
                        <?php 
                        $images = $cad->getRoomImages((int)$h['id']);
                        $base64 = $images ? base64_encode($images[0]['image_data']) : '';
                        ?>
                        <div class="img-room">
                            <?php if ($base64): ?>
                                <img src="data:image/jpeg;base64,<?= $base64 ?>" alt="Room Image" style="width:180px; height:180px;">
                            <?php else: ?>
                                <img src="/hotel_reservaciones/assets/multimedia/pictures/no_image.jpg" alt="No Image" style="width:180px; height:180px;">
                            <?php endif; ?>
                        </div>
                        <div class="data-room">
                            <h2><?= htmlspecialchars($h['type']) ?> Room</h2>
                            <div class="meta"><?= $h['size'] ?> m² / <?= $h['beds'] ?> beds / <?= $h['baths'] ?> bathroom<?= $h['baths'] > 1 ? 's' : '' ?></div>
                            <div class="description"><?= nl2br(htmlspecialchars($h['description'])) ?></div>
                            <div class="price">$<?= number_format($h['price'], 2) ?></div>
                            <div class="ubication"><strong><?= htmlspecialchars($h['floor']) ?> - <?= number_format($h['number']) ?></strong></div>
                            <div class="actions">
                                <a href="editRoom.php?id=<?= $h['id'] ?>">Edit ✎</a>
                                <a href="removeRoom.php?id=<?= $h['id'] ?>" onclick="return confirm('Are you sure to remove this room?')">
                                    <img src="/hotel_reservaciones/assets/multimedia/pictures/icons/delete.svg" width="20px" style="border: 4px solid #777; border-radius: 50%;">
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No rooms found for "<strong><?= htmlspecialchars($busqueda) ?></strong>".</p>
        <?php endif; ?>

    <?php else: ?>
        <p>Please enter a valid search term.</p>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
</body>
</html>
