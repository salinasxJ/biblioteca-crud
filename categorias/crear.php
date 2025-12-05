<?php
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Nueva Categoría</h2>

<form action="procesar.php" method="post">
    <input type="hidden" name="action" value="create">

    <div class="mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <button class="btn btn-primary">Guardar</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
