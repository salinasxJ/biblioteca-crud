<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID inválido.";
    include '../includes/footer.php';
    exit;
}

$id = intval($_GET['id']);

// CONSULTA CON PDO
$sql = "SELECT l.*, 
        CONCAT(a.nombre, ' ', a.apellido) AS autor, 
        c.nombre AS categoria
        FROM libros l
        LEFT JOIN autores a ON l.autor_id = a.id
        LEFT JOIN categorias c ON l.categoria_id = c.id
        WHERE l.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$libro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$libro) {
    echo "Libro no encontrado.";
    include '../includes/footer.php';
    exit;
}

// Imagen del libro
$imagen = (!empty($libro['portada_url']))
            ? $libro['portada_url']
            : BASE_URL . '/assets/images/default-book.png';
?>

<div class="container mt-4">
    <h3><?= htmlspecialchars($libro['titulo']) ?></h3>
    <div class="row">
        <div class="col-md-4">
            <img src="<?= $imagen ?>" class="img-fluid rounded">
        </div>

        <div class="col-md-8">
            <p><strong>Autor:</strong> <?= htmlspecialchars($libro['autor']) ?></p>
            <p><strong>Categoría:</strong> <?= htmlspecialchars($libro['categoria']) ?></p>
            <p><strong>ISBN:</strong> <?= htmlspecialchars($libro['isbn']) ?></p>
            <p><strong>Estado:</strong> <?= htmlspecialchars($libro['estado']) ?></p>
            <p><strong>Stock:</strong> <?= htmlspecialchars($libro['stock']) ?></p>
            <p><strong>Precio:</strong> $<?= number_format($libro['precio'], 2) ?></p>
            <p><strong>Descripción:</strong><br><?= nl2br(htmlspecialchars($libro['descripcion'])) ?></p>
        </div>
    </div>

    <a href="index.php" class="btn btn-secondary mt-3">Volver</a>
</div>

<?php include '../includes/footer.php'; ?>
