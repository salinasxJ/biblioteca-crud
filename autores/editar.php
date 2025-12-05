<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['id'])) {
    die("Autor no especificado.");
}

$id = intval($_GET['id']);

// OBTENER AUTOR
$stmt = $pdo->prepare("SELECT * FROM autores WHERE id=? AND deleted_at IS NULL");
$stmt->execute([$id]);
$autor = $stmt->fetch();

if (!$autor) {
    die("Autor no encontrado.");
}
?>

<h2>Editar Autor</h2>

<form action="procesar.php" method="post" enctype="multipart/form-data" class="validate">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= $autor['id'] ?>">
    <input type="hidden" name="foto_actual" value="<?= $autor['foto_url'] ?>">

    <div class="mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($autor['nombre']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Apellido *</label>
        <input type="text" name="apellido" class="form-control" required value="<?= htmlspecialchars($autor['apellido']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Nacionalidad</label>
        <input type="text" name="nacionalidad" class="form-control" value="<?= htmlspecialchars($autor['nacionalidad']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $autor['fecha_nacimiento'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Biografía</label>
        <textarea name="biografia" class="form-control"><?= htmlspecialchars($autor['biografia']) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Foto actual</label><br>
        <?php if ($autor['foto_url']): ?>
            <img src="<?= $autor['foto_url'] ?>" width="150" class="mb-2">
        <?php else: ?>
            <p>No tiene foto</p>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Subir nueva foto</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>

    <button class="btn btn-primary">Actualizar</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
