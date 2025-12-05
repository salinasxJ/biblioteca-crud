<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../functions/libro_functions.php';
$libros = get_books('',[],200);
?>
<h2>Registrar préstamo</h2>
<form action="procesar.php" method="post" class="validate">
  <input type="hidden" name="action" value="create">
  <div class="mb-3"><label class="form-label">Libro</label><select name="libro_id" class="form-select" required>
    <option value="">-- seleccionar --</option>
    <?php foreach($libros as $l): ?><option value="<?= $l['id'] ?>" <?= $l['stock']<=0 ? 'disabled':'' ?>><?= htmlspecialchars($l['titulo']) ?> (stock: <?= $l['stock'] ?>)</option><?php endforeach; ?>
  </select></div>
  <div class="mb-3"><label class="form-label">Nombre prestamista</label><input required name="nombre" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Email</label><input required type="email" name="email" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Fecha préstamo</label><input required type="date" name="fecha_prestamo" class="form-control" value="<?= date('Y-m-d') ?>"></div>
  <div class="mb-3"><label class="form-label">Fecha devolución esperada</label><input required type="date" name="fecha_devolucion_esperada" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Notas</label><textarea name="notas" class="form-control"></textarea></div>
  <button class="btn btn-success">Registrar</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
