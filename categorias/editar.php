<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/categoria_functions.php';

if (!isset($_GET['id'])) {
    die("Categoría no especificada.");
}

$id = intval($_GET['id']);
$categoria = get_category($id);

if (!$categoria) {
    die("Categoría no encontrada.");
}
?>

<h2>Editar Categoría</h2>

<form action="procesar.php" method="post">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= $categoria['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" class="form-control" required 
               value="<?= htmlspecialchars($categoria['nombre']) ?>">
    </div>

    <button class="btn btn-primary">Actualizar</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
