<?php
include '../config/database.php';
include '../includes/header.php';

$sql = "SELECT titulo, fecha_adquisicion 
        FROM libros 
        ORDER BY fecha_adquisicion DESC 
        LIMIT 10";

$result = $conn->query($sql);
?>

<div class="container mt-4">
    <h3>Los 10 libros más recientes</h3>

    <ul class="list-group mt-3">
        <?php while($libro = $result->fetch_assoc()): ?>
            <li class="list-group-item">
                <?= htmlspecialchars($libro['titulo']) ?> 
                <span class="text-muted">(<?= $libro['fecha_adquisicion'] ?>)</span>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="../index.php" class="btn btn-secondary mt-3">Volver al Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>
